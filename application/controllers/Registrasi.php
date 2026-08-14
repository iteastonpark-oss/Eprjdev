<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Registrasi publik acara (mis. 17 Agustus) — TANPA LOGIN, diakses via QR Code.
 *
 * Alur:
 *   index($kode)  → GET /acara/{kode} (route bersih, lihat config/routes.php)
 *                   tampil form bila acara ditemukan & jendela waktu buka.
 *   simpan()      → POST, validasi ulang di server (kode, jendela waktu, unit),
 *                   simpan ke acara_publik_peserta, redirect ke sukses().
 *   sukses($kode) → halaman terima kasih.
 *
 * Data acara & peserta: DB `cms` (default). Daftar unit (utk Penghuni pilih unit):
 * DB `bms` (database_kedua) — sama pola dgn Bayar.php.
 *
 * Sisi admin (CRUD acara + lihat peserta): controllers/AcaraAdmin.php (/acara-admin).
 */
class Registrasi extends CI_Controller
{
	/** @var CI_DB_query_builder koneksi ke DB bms (utk daftar unit) */
	private $bms;

	public function __construct()
	{
		parent::__construct();
		$this->apl = new Apl();
		$this->pesan = new Pesan();
		$this->bms = $this->load->database('database_kedua', TRUE);
	}

	public function index($kode = '')
	{
		$acara = $this->cariAcara($kode);
		if (!$acara) {
			show_404();
			return;
		}

		$data['acara'] = $acara;
		$data['jendela'] = $acara->jendela;
		$data['csrf'] = $this->csrfToken();
		$data['units'] = $this->bms->select('db_unit.kode, db_unit.tower')
			->join('bast', 'bast.id_unit = db_unit.id_unit', 'inner')
			->where('db_unit.hapus', 0)
			->where('bast.hapus', 0)
			->group_by('db_unit.id_unit')
			->order_by('db_unit.tower')->order_by('db_unit.kode')
			->get('db_unit')->result();
		$data['page'] = 'page/registrasi';
		$this->load->view('web', $data);
	}

	public function simpan()
	{
		if (!$this->cekCsrf()) {
			$this->pesan->pesan_warning('Sesi kadaluarsa. Silakan buka ulang halaman dan coba lagi.');
			redirect(site_url('acara/' . $this->input->post('kode')));
			return;
		}

		$kode = trim((string) $this->input->post('kode'));
		$acara = $this->cariAcara($kode);
		if (!$acara) {
			show_404();
			return;
		}

		if ($acara->jendela !== 'buka') {
			$this->pesan->pesan_warning('Registrasi untuk acara ini sedang tidak dibuka.');
			redirect(site_url('acara/' . $kode));
			return;
		}

		// Honeypot: field tersembunyi (offscreen, bukan display:none — bot
		// pemula sering skip display:none) yang HANYA bot/script akan isi.
		// Kalau terisi, pura-pura sukses (redirect ke halaman sukses) TANPA
		// insert — jangan kasih tahu bot bahwa dia ketahuan.
		if (trim((string) $this->input->post('website')) !== '') {
			redirect(site_url('registrasi/sukses/' . $kode));
			return;
		}

		// Rate-limit sederhana: maks 5 submit/menit per IP (semua acara),
		// pakai kolom `ip` yang sudah direkam tiap submission.
		if ($this->terlaluSering()) {
			$this->pesan->pesan_warning('Terlalu banyak percobaan dari perangkat ini. Coba lagi dalam 1 menit.');
			redirect(site_url('acara/' . $kode));
			return;
		}

		$tipe = $this->input->post('tipe') === 'penghuni' ? 'penghuni' : 'umum';
		$nama = trim((string) $this->input->post('nama'));
		$no_wa = $this->bersih_hp($this->input->post('no_wa'));
		$jumlah = 1; // 1 registrasi = 1 orang = 1 no WA (kolom jumlah_orang dipertahankan di DB, tapi form tak lagi menanyakannya)

		if ($nama === '' || strlen($no_wa) < 9) {
			$this->pesan->pesan_warning('Nama dan Nomor WhatsApp wajib diisi dengan benar.');
			redirect(site_url('acara/' . $kode));
			return;
		}

		// 1 nomor WA = 1 registrasi per acara (cegah double-submit/duplikat).
		$dup = $this->db->where(array('id_acara' => $acara->id_acara, 'no_wa' => $no_wa, 'hapus' => 0))
			->get('acara_publik_peserta')->num_rows();
		if ($dup > 0) {
			$this->pesan->pesan_warning('Nomor WhatsApp ini sudah terdaftar untuk acara ini.');
			redirect(site_url('acara/' . $kode));
			return;
		}

		$id_bast = null;
		$unit_kode = null;
		$kategori_umum = null;
		if ($tipe === 'penghuni') {
			$kode_unit = trim((string) $this->input->post('unit'));
			$unit = $this->bms->where(array('kode' => $kode_unit, 'hapus' => 0))->get('db_unit')->row();
			if (!$unit) {
				$this->pesan->pesan_warning('Unit tidak ditemukan. Pastikan kode unit dipilih dari daftar.');
				redirect(site_url('acara/' . $kode));
				return;
			}
			$bast = $this->bms->where(array('id_unit' => $unit->id_unit, 'hapus' => 0))
				->order_by('id_bast', 'DESC')->limit(1)->get('bast')->row();
			$id_bast = $bast ? $bast->id_bast : null;
			$unit_kode = $unit->kode;
		} else {
			$kategori_umum = $this->input->post('kategori_umum');
			if (!in_array($kategori_umum, array('karyawan', 'vendor', 'tamu'), true)) {
				$this->pesan->pesan_warning('Pilih kategori Umum (Karyawan/Vendor/Tamu).');
				redirect(site_url('acara/' . $kode));
				return;
			}
		}

		$this->db->insert('acara_publik_peserta', array(
			'id_acara' => $acara->id_acara,
			'kode' => $acara->kode,
			'tipe' => $tipe,
			'id_bast' => $id_bast,
			'unit_kode' => $unit_kode,
			'kategori_umum' => $kategori_umum,
			'nama' => $nama,
			'no_wa' => $no_wa,
			'jumlah_orang' => $jumlah,
			'ip' => $this->input->ip_address(),
			'user_agent' => substr((string) $this->input->user_agent(), 0, 255),
		));

		redirect(site_url('registrasi/sukses/' . $kode));
	}

	public function sukses($kode = '')
	{
		$acara = $this->cariAcara($kode);
		if (!$acara) {
			show_404();
			return;
		}
		$data['acara'] = $acara;
		$data['page'] = 'page/registrasi-sukses';
		$this->load->view('web', $data);
	}

	/**
	 * Ambil acara + kolom virtual `jendela` ('belum'/'buka'/'tutup'), dihitung
	 * dgn NOW() MySQL (BUKAN time()/strtotime() PHP) — server ini PHP timezone
	 * default UTC sedangkan data tanggal acara & DB pakai jam lokal (WIB), jadi
	 * perbandingan PHP vs kolom DATETIME bisa meleset ~7 jam kalau dibandingkan
	 * di sisi PHP. Query ke DB yang sama (NOW()) menghindari masalah ini.
	 */
	private function cariAcara($kode)
	{
		if ($kode === '') {
			return null;
		}
		return $this->db->select("*, CASE
				WHEN status = 0 THEN 'tutup'
				WHEN NOW() < tgl_buka THEN 'belum'
				WHEN NOW() > tgl_tutup THEN 'tutup'
				ELSE 'buka'
			END as jendela", false)
			->where(array('kode' => $kode, 'hapus' => 0))
			->get('acara_publik')->row();
	}

	private function csrfToken()
	{
		$t = $this->session->csrf_registrasi;
		if (!$t) {
			$t = bin2hex(random_bytes(16));
			$this->session->set_userdata('csrf_registrasi', $t);
		}
		return $t;
	}

	private function cekCsrf()
	{
		$posted = $this->input->post('_token');
		$sesi = (string) $this->session->csrf_registrasi;
		return $sesi !== '' && $posted && hash_equals($sesi, (string) $posted);
	}

	/**
	 * Maks 5 submit dalam 1 menit terakhir dari IP yang sama (lintas acara).
	 * Pakai NOW() MySQL (bukan time() PHP) — alasan sama dgn cariAcara():
	 * PHP lokal/server bisa beda timezone dgn data `tm` yg disimpan MySQL.
	 */
	private function terlaluSering()
	{
		$ip = $this->input->ip_address();
		if (!$ip) {
			return false; // gagal deteksi IP jangan sampai blokir user sah
		}
		$jumlah = $this->db->where('ip', $ip)
			->where('tm >= (NOW() - INTERVAL 60 SECOND)', null, false)
			->get('acara_publik_peserta')->num_rows();
		return $jumlah >= 5;
	}

	private function bersih_hp($hp)
	{
		$hp = preg_replace('/[^0-9]/', '', (string) $hp);
		if (strpos($hp, '62') === 0) {
			$hp = '0' . substr($hp, 2);
		}
		return $hp;
	}
}
