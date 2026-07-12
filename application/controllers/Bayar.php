<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Portal Pembayaran Tagihan (QRIS) — Penghuni & Pemilik.
 *
 * Alur (konsep login mengikuti portal owner / ownerdev):
 *   index()      → form: Nomor WhatsApp + Kode Unit
 *   login_act()  → verifikasi HP terhadap PEMILIK (bast.wa_surat/hp_surat)
 *                  atau PENGHUNI (bast_huni.hp) untuk unit tsb → kirim OTP (WA)
 *   otp()        → halaman input OTP
 *   login_otp()  → verifikasi OTP → session login
 *   tagihan()    → tampil tagihan unit + (placeholder) QRIS
 *
 * Catatan data: portal ini konek 2 DB — 'default' = cms (konten web),
 * 'database_kedua' = bms (operasional). Semua query billing/bast/pemilik
 * memakai koneksi bms ($this->bms).
 *
 * TODO (Fase 3–4, menunggu API BJB): generate QRIS + callback + rekonsiliasi.
 *   Pola siap pakai ada di bjbdev/ (Gateway::create_billing, Callback::dari_bjb).
 */
class Bayar extends CI_Controller
{
	/** @var CI_DB_query_builder Koneksi ke database bms (operasional) */
	private $bms;

	/** Hardening OTP */
	const OTP_MAX_PER_WINDOW   = 5;   // maks. permintaan OTP per nomor
	const OTP_WINDOW_MIN       = 15;  // dalam N menit terakhir
	const OTP_RESEND_MIN_SEC   = 60;  // jeda minimum antar-kirim (resend)
	const OTP_MAX_ATTEMPT      = 5;   // maks. percobaan input OTP salah

	/** QRIS: FALSE selama API BJB belum tersedia → generate QR simulasi lokal. */
	const QRIS_LIVE            = false;
	const QRIS_TTL_SEC         = 15 * 60; // masa berlaku QRIS (detik)

	public function __construct()
	{
		parent::__construct();
		$this->bms = $this->load->database('database_kedua', TRUE);
		$this->apl = new Apl();
		$this->pesan = new Pesan();
		$this->load->library('blast'); // → $this->blast (tidak di-autoload)
	}

	/** Landing + form login (HP + unit). */
	public function index()
	{
		if ($this->session->login === '1') {
			redirect(site_url('bayar/tagihan'));
			return;
		}
		$data['judul'] = 'Bayar Tagihan';
		// Hanya unit yang punya BAST (occupied/owned) — yang memang bisa ditagih.
		$data['units'] = $this->bms->select('db_unit.kode, db_unit.tower')
			->join('bast', 'bast.id_unit = db_unit.id_unit', 'inner')
			->where('db_unit.hapus', 0)
			->where('bast.hapus', 0)
			->group_by('db_unit.id_unit')
			->order_by('db_unit.tower')->order_by('db_unit.kode')
			->get('db_unit')->result();
		$data['page'] = 'bayar/login';
		$this->load->view('web', $data); // pakai layout portal (header + footer)
	}

	/** Verifikasi HP+unit → kirim OTP. */
	public function login_act()
	{
		$hp = $this->bersih_hp($this->input->post('hp'));
		$kode = trim((string) $this->input->post('unit'));

		if ($hp === '' || $kode === '') {
			$this->pesan->pesan_warning('Nomor WhatsApp dan Unit wajib diisi.');
			redirect(site_url('bayar'));
			return;
		}

		// Cari unit by kode → bast aktif
		$unit = $this->bms->where(array('kode' => $kode, 'hapus' => 0))
			->get('db_unit')->row();
		if (!$unit) {
			$this->pesan->pesan_warning('Unit "' . html_escape($kode) . '" tidak ditemukan.');
			redirect(site_url('bayar'));
			return;
		}

		$bast = $this->bms->where(array('id_unit' => $unit->id_unit, 'hapus' => 0))
			->order_by('id_bast', 'DESC')->limit(1)->get('bast')->row();
		if (!$bast) {
			$this->pesan->pesan_warning('Data kepemilikan (BAST) untuk unit ini belum tersedia.');
			redirect(site_url('bayar'));
			return;
		}

		// Cocokkan HP: PEMILIK (bast.wa_surat / hp_surat) atau PENGHUNI (bast_huni.hp aktif)
		$tipe = $this->cocokkan_hp($hp, $bast);
		if ($tipe === null) {
			$this->pesan->pesan_warning(
				'Nomor WhatsApp tidak terdaftar untuk unit ini. '
				. 'Hubungi Tenant Relation (WA: 0823-1212-2021) untuk pendaftaran/pengecekan nomor.'
			);
			redirect(site_url('bayar'));
			return;
		}

		// Rate-limit: cegah spam OTP (biaya WA + abuse) per nomor.
		if ($this->otp_terlalu_sering($hp)) {
			$this->pesan->pesan_warning(
				'Terlalu banyak permintaan OTP untuk nomor ini. Coba lagi dalam beberapa menit.'
			);
			redirect(site_url('bayar'));
			return;
		}

		// Buat OTP + sesi (reuse tabel bast_login seperti ownerdev)
		$uid = uniqid('', true);
		$otp = random_int(1000, 9999);
		$this->session->set_userdata('otp_attempt', 0);
		$this->bms->insert('bast_login', array(
			'hp'      => $hp,
			'id_bast' => $bast->id_bast,
			'expired' => date('Y-m-d H:i:s', strtotime('+5 minutes')),
			'status'  => 0,
			'otp'     => $otp,
			'uid'     => $uid,
		));

		$this->session->set_userdata(array(
			'id_bast'   => $bast->id_bast,
			'id_unit'   => $bast->id_unit,
			'id_pemilik' => $bast->id_pemilik,
			'kode_unit' => $unit->kode,
			'hp'        => $hp,
			'tipe'      => $tipe,   // 'pemilik' | 'penghuni'
			'uid'       => $uid,
			'login'     => '0',
		));

		// Kirim OTP via WhatsApp (best-effort; jangan blokir bila gagal)
		$pesan = "Kode OTP Anda: *$otp*\n"
			. "Untuk pembayaran tagihan unit " . $unit->kode . " di Portal EPR Jatinangor.\n"
			. "Berlaku 5 menit. Jangan bagikan kode ini ke siapa pun.";
		$this->kirim_otp($hp, $pesan, $bast->id_bast, $otp);

		$this->pesan->pesan_success('Kode OTP dikirim via WhatsApp ke ' . $this->sensor_hp($hp));
		redirect(site_url('bayar/otp'));
	}

	/** Halaman input OTP. */
	public function otp()
	{
		if (!$this->session->uid) {
			redirect(site_url('bayar'));
			return;
		}
		$rec = $this->bms->select('expired')->where(array('uid' => $this->session->uid, 'status' => 0))
			->order_by('id', 'DESC')->limit(1)->get('bast_login')->row();
		$data['judul'] = 'Verifikasi OTP';
		$data['expired_ts'] = $rec ? strtotime($rec->expired) : (time() + 300);
		$data['hp'] = $this->sensor_hp((string) $this->session->hp);
		// Dev-only: tampilkan OTP di layar karena WA tidak reachable dari lokal.
		$data['dev_otp'] = (ENVIRONMENT !== 'production' && $this->session->dev_otp)
			? $this->session->dev_otp : null;
		$data['page'] = 'bayar/otp';
		$this->load->view('web', $data); // pakai layout portal (header + footer)
	}

	/** Verifikasi OTP. */
	public function login_otp()
	{
		if (!$this->session->uid) {
			redirect(site_url('bayar'));
			return;
		}

		// Anti brute-force: OTP hanya 4 digit, batasi jumlah percobaan salah.
		if ((int) $this->session->otp_attempt >= self::OTP_MAX_ATTEMPT) {
			$this->bms->where('uid', $this->session->uid)->update('bast_login', array('status' => 2));
			$this->session->unset_userdata(array('uid', 'otp_attempt'));
			$this->pesan->pesan_warning('Terlalu banyak percobaan OTP. Silakan mulai ulang.');
			redirect(site_url('bayar'));
			return;
		}

		$otp = $this->input->post('otp');
		if (is_array($otp)) {
			$otp = implode('', array_slice($otp, 0, 4));
		}

		// Hanya OTP aktif (status=0) yang berlaku — OTP terpakai/tergantikan ditolak.
		$login = $this->bms->where(array('otp' => $otp, 'uid' => $this->session->uid, 'status' => 0))
			->get('bast_login')->row();

		if (!$login) {
			$this->session->set_userdata('otp_attempt', (int) $this->session->otp_attempt + 1);
			$this->pesan->pesan_warning('OTP salah / tidak sesuai.');
			redirect(site_url('bayar/otp'));
			return;
		}
		if (strtotime($login->expired) < time()) {
			$this->pesan->pesan_warning('OTP sudah kadaluarsa. Silakan kirim ulang.');
			redirect(site_url('bayar/otp'));
			return;
		}

		$this->bms->where(array('id' => $login->id))->update('bast_login', array('status' => 1));

		// Cegah session fixation: ganti session id setelah autentikasi berhasil.
		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata('login', '1');
		$this->session->unset_userdata('otp_attempt');
		$this->pesan->pesan_success('Verifikasi berhasil.');
		redirect(site_url('bayar/tagihan'));
	}

	/** Kirim ulang OTP. */
	public function resend_otp()
	{
		if (!$this->session->uid || !$this->session->id_bast || !$this->session->hp) {
			$this->pesan->pesan_warning('Sesi tidak valid, silakan mulai ulang.');
			redirect(site_url('bayar'));
			return;
		}

		// Jeda minimum antar-kirim (cegah spam tombol "Kirim ulang").
		$sisa = $this->otp_sisa_jeda($this->session->uid);
		if ($sisa > 0) {
			$this->pesan->pesan_warning('Mohon tunggu ' . $sisa . ' detik sebelum meminta OTP baru.');
			redirect(site_url('bayar/otp'));
			return;
		}
		// Rate-limit total per nomor dalam jendela waktu.
		if ($this->otp_terlalu_sering($this->session->hp)) {
			$this->pesan->pesan_warning(
				'Terlalu banyak permintaan OTP untuk nomor ini. Coba lagi dalam beberapa menit.'
			);
			redirect(site_url('bayar/otp'));
			return;
		}

		$new_uid = uniqid('', true);
		$otp = random_int(1000, 9999);
		$this->session->set_userdata('otp_attempt', 0);
		$this->bms->where('uid', $this->session->uid)->update('bast_login', array('status' => 2));
		$this->bms->insert('bast_login', array(
			'hp'      => $this->session->hp,
			'id_bast' => $this->session->id_bast,
			'expired' => date('Y-m-d H:i:s', strtotime('+5 minutes')),
			'status'  => 0,
			'otp'     => $otp,
			'uid'     => $new_uid,
		));
		$this->session->uid = $new_uid;

		$pesan = "Kode OTP baru Anda: *$otp*\nPortal EPR Jatinangor. Berlaku 5 menit.";
		$this->kirim_otp($this->session->hp, $pesan, $this->session->id_bast, $otp);

		$this->pesan->pesan_success('OTP baru dikirim.');
		redirect(site_url('bayar/otp'));
	}

	/** Halaman tagihan unit — rekap pembayaran (gaya bmsdev) + placeholder QRIS. */
	public function tagihan()
	{
		if ($this->session->login !== '1') {
			redirect(site_url('bayar'));
			return;
		}
		$data = $this->dataRekap();
		$data['tipe'] = $this->session->tipe;
		$data['judul'] = 'Tagihan Unit ' . ($data['unit']->kode ?? '');
		$data['page'] = 'bayar/tagihan';
		$this->load->view('web', $data); // layout portal (header + footer)
	}

	/** Unduh rekap pembayaran sebagai PDF (dompdf). */
	public function unduh()
	{
		if ($this->session->login !== '1') {
			redirect(site_url('bayar'));
			return;
		}
		$data = $this->dataRekap();
		$html = $this->load->view('bayar/rekap_pdf', $data, TRUE);

		$this->load->library('pdf'); // set $this->dompdf
		$this->dompdf->loadHtml($html);
		$this->dompdf->setPaper('A4', 'portrait');
		$this->dompdf->render();
		$filename = 'Rekap-Tagihan-' . ($data['unit']->kode ?? 'unit') . '-' . date('Ymd') . '.pdf';
		// Bersihkan output buffer (mis. newline bocor dari file library) agar PDF tidak korup.
		while (ob_get_level()) {
			ob_end_clean();
		}
		$this->dompdf->stream($filename, array('Attachment' => true));
	}

	/**
	 * Generate QRIS on-demand (dipicu tombol "Tampilkan QRIS" di halaman tagihan).
	 * Mengembalikan JSON {ok, qris:{ref, amount, image(dataURI), expired_at, expired_hm, simulasi}}.
	 * Endpoint AJAX (POST).
	 */
	public function generate_qris()
	{
		if ($this->session->login !== '1') {
			return $this->json(array('ok' => false, 'msg' => 'Sesi berakhir. Silakan login ulang.'), 401);
		}

		$rekap = $this->getRekap($this->session->id_unit);
		$piutang = (float) ($rekap['total']->piutang ?? 0);
		if ($piutang <= 0) {
			return $this->json(array('ok' => false, 'msg' => 'Tidak ada tagihan yang perlu dibayar.'));
		}

		try {
			$qris = $this->buatQris($this->session->id_unit, $piutang);
		} catch (Exception $e) {
			log_message('error', 'Generate QRIS gagal: ' . $e->getMessage());
			return $this->json(array('ok' => false, 'msg' => 'Gagal membuat QRIS. Coba lagi.'), 500);
		}

		return $this->json(array('ok' => true, 'qris' => $qris));
	}

	/**
	 * Bangun data QRIS untuk satu unit senilai $amount.
	 *
	 * STUB Fase 3–4: selama {@see QRIS_LIVE} = false (API BJB belum ada), QR dibuat
	 * lokal berisi payload SIMULASI dan tidak bisa dibayar. Saat API BJB siap,
	 * set QRIS_LIVE=true dan ganti isi blok "live": panggil endpoint BJB
	 * (pola di bjbdev/Gateway::create_billing), simpan ke tabel billing_qris,
	 * lalu isi $payload dgn EMVCo QRIS string resmi + $expired_at dari BJB.
	 * Struktur return TETAP sama agar view tidak perlu berubah.
	 */
	private function buatQris($id_unit, $amount)
	{
		$ref = 'EPR-QRIS-' . $this->session->kode_unit . '-' . date('YmdHis');
		$expired_at = time() + self::QRIS_TTL_SEC;

		if (self::QRIS_LIVE) {
			// TODO: integrasi BJB — isi $payload (& $expired_at) dari respons API BJB.
			throw new Exception('QRIS live belum diimplementasikan.');
		}

		// --- Mode simulasi: payload non-transaksional (bukan EMVCo valid) ---
		$payload = 'SIMULASI-QRIS|ref=' . $ref
			. '|unit=' . $this->session->kode_unit
			. '|amount=' . (int) round($amount)
			. '|exp=' . $expired_at;

		return array(
			'ref'        => $ref,
			'amount'     => (float) $amount,
			'expired_at' => $expired_at,
			'expired_hm' => date('H:i', $expired_at),
			'image'      => $this->qrDataUri($payload),
			'simulasi'   => true,
		);
	}

	/**
	 * Kirim WA "Pembayaran Berhasil" (Kwitansi IPL) untuk satu baris `bayar`.
	 *
	 * HOOK Fase 4: dipanggil dari titik penyelesaian pembayaran QRIS (callback BJB),
	 * SETELAH baris `bayar`/`billing_detail` tercatat, mis:
	 *     $id_bayar = $this->catatPembayaran(...);   // Fase 4 (belum ada)
	 *     $this->kirimNotifBayar($id_bayar);
	 *
	 * Template teks IDENTIK dengan bmsdev (pesan/Wa::ajax_kirm_wa_kwt) agar seragam.
	 * Best-effort: kegagalan WA hanya di-log, tidak melempar. Private → tidak routable.
	 *
	 * @return bool true bila WA dicoba dikirim; false bila data/nomor tak lengkap.
	 */
	private function kirimNotifBayar($id_bayar)
	{
		$d = $this->dataNotifBayar($id_bayar);
		if ($d === null) {
			return false;
		}
		if ($d['hp'] === '') {
			log_message('error', "Notif bayar $id_bayar: nomor WA tujuan kosong.");
			return false;
		}

		$pesan = $this->pesanKwitansi($d);

		if (ENVIRONMENT !== 'production') {
			// WA tak reachable dari lokal → cukup catat ke log untuk verifikasi.
			log_message('debug', "[DEV] Notif bayar ke {$d['hp']}:\n$pesan");
			return true;
		}
		try {
			$this->blast->send_WA($d['hp'], $pesan, $d['id_bast']);
		} catch (Exception $e) {
			log_message('error', 'Notif bayar WA gagal: ' . $e->getMessage());
		}
		return true;
	}

	/** Rakit data untuk notif pembayaran dari id_bayar. Null bila tak ditemukan. */
	private function dataNotifBayar($id_bayar)
	{
		$bayar = $this->bms->where('id_bayar', (int) $id_bayar)->get('bayar')->row();
		if (!$bayar) {
			log_message('error', "Notif bayar: id_bayar $id_bayar tidak ditemukan.");
			return null;
		}
		$bast    = $this->bms->where('id_bast', $bayar->id_bast)->get('bast')->row();
		$unit    = $bast ? $this->bms->where('id_unit', $bast->id_unit)->get('db_unit')->row() : null;
		$pemilik = $bast ? $this->bms->where('id_pemilik', $bast->id_pemilik)->get('pemilik')->row() : null;
		// db_via ada di DB bms (bukan cms) → query lewat koneksi $this->bms, bukan Apl.
		$via = $this->bms->select('nama')->where('id_via', $bayar->id_via)->get('db_via')->row();

		return array(
			'id_bast'    => $bayar->id_bast,
			'hp'         => $bast ? $this->nomorTujuan($bast) : '',
			'kwt'        => $bayar->kwt,
			'pemilik'    => $pemilik->nama ?? '',
			'unit'       => $unit->kode ?? '',
			'pembayaran' => number_format((float) $bayar->jumlah, 0, ',', '.'),
			'tanggal'    => $this->apl->tgl_format($bayar->tanggal, 5),
			'ket'        => $bayar->ket,
			'via'        => $via->nama ?? '',
			'link'       => $this->kwitansiLink($bayar->id_bayar),
		);
	}

	/**
	 * Bangun teks WA kwitansi pembayaran — template IDENTIK bmsdev
	 * (bmsdev/controllers/pesan/Wa.php::ajax_kirm_wa_kwt). Jangan ubah wording.
	 */
	private function pesanKwitansi($d)
	{
		$pesan = "Yth, Ibu/Bapak *{{pemilik}}* di tempat,
Berikut kami sampaikan *Kwitansi Pembayaran* Iuran Pengelolaan Lingkungan (IPL) unit *{{unit}}*
- Nomor Kwitansi       : {{kwt}}
- Total Pembayaran    : Rp. {{pembayaran}}
- Tanggal                  : {{tanggal}}.
- Pembayaran Dengan   : {{via}}
- ket                       : {{ket}}

";
		$pesan .= "
Terimakasih telah melakukan pembayaran.
Mohon maaf pesan ini tidak untuk dibalas.

Berikut kami kirim kwitansi pembayaran anda :
{{link}}

Keterangan lebihlanjut hub. (022) 7780188
email : eastonparkresidence.finance@gmail.com.
";
		return str_replace(
			array('{{kwt}}', '{{pemilik}}', '{{unit}}', '{{pembayaran}}', '{{tanggal}}', '{{ket}}', '{{via}}', '{{link}}'),
			array($d['kwt'], $d['pemilik'], $d['unit'], $d['pembayaran'], $d['tanggal'], $d['ket'], $d['via'], $d['link']),
			$pesan
		);
	}

	/** Nomor WA tujuan notif: nomor surat pemilik (wa_surat → hp_surat), ambil yg pertama valid. */
	private function nomorTujuan($bast)
	{
		foreach (array($bast->wa_surat, $bast->hp_surat) as $field) {
			foreach (preg_split('/[^0-9+]+/', (string) $field) as $nomor) {
				$bersih = $this->bersih_hp($nomor);
				if ($bersih !== '') {
					return $bersih;
				}
			}
		}
		return '';
	}

	/**
	 * URL kwitansi untuk disisipkan di WA.
	 * TODO Fase 4: ganti dgn signed URL kwitansi publik (pola bmsdev buildSignedShareUrl).
	 */
	private function kwitansiLink($id_bayar)
	{
		return site_url('bayar');
	}

	/**
	 * DEV-only: pratinjau teks notif pembayaran utk sebuah id_bayar (tanpa kirim WA).
	 * Produksi → 404. Dipakai memverifikasi kesamaan template dgn bmsdev.
	 */
	public function preview_notif($id_bayar = 0)
	{
		if (ENVIRONMENT === 'production') {
			show_404();
			return;
		}
		$d = $this->dataNotifBayar($id_bayar);
		if ($d === null) {
			echo 'id_bayar tidak ditemukan.';
			return;
		}
		header('Content-Type: text/plain; charset=utf-8');
		echo "-- Tujuan WA: {$d['hp']} --\n\n" . $this->pesanKwitansi($d);
	}

	/** Render string → PNG QR (data URI) via Ciqrcode, lewat file temp (hindari header()). */
	private function qrDataUri($data)
	{
		$this->load->library('ciqrcode');
		$tmp = tempnam(sys_get_temp_dir(), 'qris_') . '.png';
		$this->ciqrcode->generate(array('data' => $data, 'level' => 'M', 'size' => 6, 'savename' => $tmp));
		$png = file_get_contents($tmp);
		@unlink($tmp);
		return 'data:image/png;base64,' . base64_encode($png);
	}

	/** Kirim respons JSON + status code. */
	private function json($payload, $code = 200)
	{
		$this->output
			->set_status_header($code)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($payload));
	}

	/** Kumpulan data rekap unit (dipakai halaman tagihan & unduh). */
	private function dataRekap()
	{
		$data['unit']    = $this->bms->where('id_unit', $this->session->id_unit)->get('db_unit')->row();
		$data['pemilik'] = $this->bms->where('id_pemilik', $this->session->id_pemilik)->get('pemilik')->row();
		$data['bast']    = $this->bms->where('id_bast', $this->session->id_bast)->get('bast')->row();

		$rekap = $this->getRekap($this->session->id_unit);
		$data['rekap']   = $rekap['rows'];
		$data['total']   = $rekap['total'];
		$data['piutang'] = (float) ($rekap['total']->piutang ?? 0);
		return $data;
	}

	/**
	 * Rekap pembayaran per unit (port dari Bayar_Model::getDataBillingInvoice/Total bmsdev):
	 * gabungan invoice (status=1), pembayaran (status=2) & CN (status=3), dikelompokkan per
	 * invoice/transaksi. Balance dihitung berjalan di view.
	 */
	private function getRekap($id_unit)
	{
		$tb = $this->rekapSubSql($id_unit);
		$rows = $this->bms->query(
			"SELECT invoice, MAX(tanggal) AS tanggal, SUM(tagihan) AS inv, SUM(denda) AS fine,
			        SUM(bayar) AS pay, MAX(status) AS st
			 FROM $tb GROUP BY invoice ORDER BY tanggal, st"
		)->result();
		$total = $this->bms->query(
			"SELECT SUM(tagihan) AS tagihan, SUM(denda) AS denda, SUM(bayar) AS bayar,
			        SUM(tagihan)+SUM(denda)-SUM(bayar) AS piutang FROM $tb"
		)->row();
		return array('rows' => $rows, 'total' => $total);
	}

	/** Derived table (q1 invoice ∪ q2 bayar ∪ q3 CN) untuk satu unit. */
	private function rekapSubSql($id_unit)
	{
		$u = (int) $id_unit;
		$q1 = "SELECT billing.invoice AS invoice, billing.tanggal_terbit AS tanggal, billing.tanggal_jt,
			SUM(IF(billing_detail.id_tag!=11,billing_detail.jumlah,0)) AS tagihan,
			SUM(IF(billing_detail.id_tag=11,billing_detail.jumlah,0)) AS denda,
			0 AS bayar, billing_detail.status AS status
			FROM billing_detail
			INNER JOIN bast ON billing_detail.id_bast=bast.id_bast
			LEFT JOIN (SELECT * FROM billing WHERE hapus=0) billing ON billing_detail.id_billing=billing.id_billing
			WHERE bast.hapus=0 AND billing_detail.hapus=0 AND billing_detail.status=1 AND bast.id_unit=$u
			GROUP BY billing_detail.id_billing, billing.invoice, billing.tanggal_terbit, billing.tanggal_jt, billing_detail.status";
		$q2 = "SELECT CONCAT(bayar.kwt,'<br><small>',bayar.ket,'</small>') AS invoice, bayar.tanggal AS tanggal, '' AS tanggal_jt,
			0 AS tagihan, 0 AS denda, SUM(billing_detail.jumlah) AS bayar, billing_detail.status AS status
			FROM billing_detail
			INNER JOIN bayar ON bayar.id_bayar=billing_detail.id_bayar
			INNER JOIN bast ON billing_detail.id_bast=bast.id_bast
			WHERE bast.hapus=0 AND bayar.hapus=0 AND billing_detail.hapus=0 AND billing_detail.status=2 AND bast.id_unit=$u
			GROUP BY billing_detail.id_bayar, bayar.kwt, bayar.ket, bayar.tanggal, billing_detail.status";
		$q3 = "SELECT CONCAT(cn.form,'<br><small>',cn.ket,'</small>') AS invoice, cn.tanggal AS tanggal, '' AS tanggal_jt,
			0 AS tagihan, 0 AS denda, cn.jumlah AS bayar, billing_detail.status AS status
			FROM billing_detail
			INNER JOIN cn ON cn.id_cn=billing_detail.id_cn
			INNER JOIN bast ON billing_detail.id_bast=bast.id_bast
			WHERE bast.hapus=0 AND cn.hapus=0 AND billing_detail.status=3 AND bast.id_unit=$u
			GROUP BY billing_detail.id_cn, cn.form, cn.ket, cn.tanggal, cn.jumlah, billing_detail.status";
		return "(($q1) UNION ($q2) UNION ($q3)) tb";
	}

	public function logout()
	{
		$this->session->unset_userdata(array(
			'id_bast', 'id_unit', 'id_pemilik', 'kode_unit', 'hp', 'tipe', 'uid', 'login',
			'otp_attempt', 'dev_otp',
		));
		$this->pesan->pesan_success('Anda telah keluar.');
		redirect(site_url('bayar'));
	}

	// ---------------------------------------------------------------- helpers

	/**
	 * Kirim OTP. Di produksi via WhatsApp (Blast), dibungkus try/catch agar
	 * kegagalan WA tidak menggagalkan login. Di dev/lokal WA tidak reachable →
	 * OTP disimpan ke session untuk ditampilkan di layar (dev-bypass).
	 */
	private function kirim_otp($hp, $teks, $id_bast, $otp)
	{
		if (ENVIRONMENT !== 'production') {
			$this->session->set_userdata('dev_otp', $otp);
			return;
		}
		$this->session->unset_userdata('dev_otp');
		try {
			$this->blast->send_WA($hp, $teks, $id_bast);
		} catch (Exception $e) {
			log_message('error', 'Kirim OTP WA gagal: ' . $e->getMessage());
		}
	}

	/** True bila nomor $hp sudah melampaui kuota permintaan OTP dalam jendela waktu. */
	private function otp_terlalu_sering($hp)
	{
		$sejak = date('Y-m-d H:i:s', time() - self::OTP_WINDOW_MIN * 60);
		$jml = (int) $this->bms->where('hp', $hp)
			->where('tm >=', $sejak)
			->count_all_results('bast_login');
		return $jml >= self::OTP_MAX_PER_WINDOW;
	}

	/** Sisa detik sebelum boleh resend OTP untuk uid ini (0 = boleh). */
	private function otp_sisa_jeda($uid)
	{
		$last = $this->bms->select('tm')->where('uid', $uid)
			->order_by('id', 'DESC')->limit(1)->get('bast_login')->row();
		if (!$last) {
			return 0;
		}
		$lewat = time() - strtotime($last->tm);
		return $lewat < self::OTP_RESEND_MIN_SEC ? (self::OTP_RESEND_MIN_SEC - $lewat) : 0;
	}

	/** Cocokkan HP → 'pemilik' | 'penghuni' | null. */
	private function cocokkan_hp($hp, $bast)
	{
		// PEMILIK: nomor surat pada bast (bisa berisi >1 nomor dipisah koma/spasi).
		foreach (array($bast->wa_surat, $bast->hp_surat) as $field) {
			if ($this->cocok_di_field($hp, $field)) {
				return 'pemilik';
			}
		}
		// PENGHUNI: bast_huni aktif (belum keluar) untuk bast ini
		$huni = $this->bms->where(array('id_bast' => $bast->id_bast, 'hapus' => 0))
			->get('bast_huni')->result();
		foreach ($huni as $h) {
			if ($this->cocok_di_field($hp, isset($h->hp) ? $h->hp : '')) {
				return 'penghuni';
			}
		}
		// BYPASS: nomor admin/tester boleh akses unit mana saja (OTP tetap ke nomor tsb).
		if (in_array($this->bersih_hp($hp), $this->bypass_hp(), true)) {
			return 'pemilik';
		}
		return null;
	}

	/** Daftar nomor bypass (boleh login ke unit mana saja) — selaras dgn ownerdev. */
	private function bypass_hp()
	{
		return array_map(array($this, 'bersih_hp'), array(
			'085780465303', '085195140308', '082129248953', '081224341030',
			'085862880940', '082215866660', '0881022246542', '089690527866',
			'089687038641',
		));
	}

	/** Cek $hp cocok dgn salah satu nomor di dalam $field (bisa multi-nomor). */
	private function cocok_di_field($hp, $field)
	{
		if (empty($field)) {
			return false;
		}
		foreach (preg_split('/[^0-9+]+/', (string) $field) as $nomor) {
			if ($nomor !== '' && $this->hp_sama($hp, $nomor)) {
				return true;
			}
		}
		return false;
	}

	/** Bandingkan dua nomor HP setelah normalisasi (toleran format 08/62/+62). */
	private function hp_sama($a, $b)
	{
		$a = $this->bersih_hp($a);
		$b = $this->bersih_hp($b);
		if ($a === '' || $b === '') {
			return false;
		}
		return $a === $b || substr($a, -9) === substr($b, -9);
	}

	/** Normalisasi nomor: buang non-digit, awalan 62/+62 → 0. */
	private function bersih_hp($hp)
	{
		$hp = preg_replace('/[^0-9]/', '', (string) $hp);
		if (strpos($hp, '62') === 0) {
			$hp = '0' . substr($hp, 2);
		}
		return $hp;
	}

	/** Sensor nomor untuk ditampilkan: 0812****7890. */
	private function sensor_hp($hp)
	{
		$hp = $this->bersih_hp($hp);
		if (strlen($hp) < 8) {
			return $hp;
		}
		return substr($hp, 0, 4) . str_repeat('*', max(0, strlen($hp) - 8)) . substr($hp, -4);
	}
}
