<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Admin CMS — kelola Acara publik (registrasi tanpa login, mis. 17 Agustus)
 * dan lihat daftar pendaftar (Penghuni & Umum).
 *
 * URL admin: /acara-admin (sengaja BUKAN /acara — path itu dipakai halaman
 * publik `Registrasi` lewat route `acara/(:any)`, lihat config/routes.php).
 *
 * Sisi publik (tanpa login): controllers/Registrasi.php.
 * Data disimpan di DB `cms` (default connection): tabel `acara_publik` &
 * `acara_publik_peserta`. Unit (utk tampilan) dari DB `bms` (database_kedua).
 */
class AcaraAdmin extends CI_Controller
{
	var $table = 'acara_publik';
	var $primary = 'id_acara';
	var $modul = 'acara-admin';

	/** @var CI_DB_query_builder koneksi ke DB bms, untuk resolve nama unit */
	private $bms;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Crud_Model', 'crud_model');
		$this->crud_model = new Crud_Model();
		$this->apl = new Apl();
		$this->tombol = new Tombol();
		$this->bms = $this->load->database('database_kedua', TRUE);
	}

	/**
	 * Guard login admin. BEDA dari index()/peserta() yang cukup me-load view
	 * 'admin' (view itu sendiri menampilkan form login kalau belum login) —
	 * endpoint ajax dan export di bawah TIDAK lewat view 'admin', jadi kalau
	 * tidak dijaga eksplisit, bisa diakses TANPA LOGIN sama sekali (data
	 * peserta berisi PII: nama, no WA, kode unit). Dipanggil di awal tiap
	 * endpoint ajax/export.
	 */
	private function cekLogin()
	{
		if ($this->session->login && $this->session->tipe == 'admin') {
			return true;
		}
		$this->output->set_status_header(401)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode(array('status' => false, 'message' => 'Sesi login habis, silakan login ulang.')));
		return false;
	}

	/** Daftar acara (DataTables) + tombol tambah. */
	public function index()
	{
		$data['judul'] = 'Acara';
		$data['page'] = 'acara/list';
		$this->load->view('admin', $data);
	}

	public function ajax_list()
	{
		if (!$this->cekLogin()) return;
		// Hitung total DULU (query builder CI3 satu instance — jangan campur
		// count_all_results() dgn from()/select() yg masih aktif, bisa bentrok
		// alias "Not unique table/alias").
		$total = (int) $this->db->where('hapus', 0)->count_all_results('acara_publik');

		// Status jendela dihitung via NOW() MySQL (bukan time() PHP) — lihat
		// catatan timezone di Registrasi::cariAcara().
		$list = $this->db->select("*,
				(SELECT COUNT(*) FROM acara_publik_peserta p WHERE p.id_acara = acara_publik.id_acara AND p.hapus = 0) as jumlah_peserta,
				CASE
					WHEN status = 0 THEN 'nonaktif'
					WHEN NOW() < tgl_buka THEN 'belum'
					WHEN NOW() > tgl_tutup THEN 'tutup'
					ELSE 'buka'
				END as jendela", false)
			->from('acara_publik')
			->where('hapus', 0)
			->order_by('id_acara', 'desc');
		if ($this->input->post('search')['value'] ?? '') {
			$q = $this->input->post('search')['value'];
			$list->group_start()->like('nama', $q)->or_like('kode', $q)->group_end();
		}
		$rows = $list->get()->result();
		$data_array = array();
		$no = 0;
		foreach ($rows as $r) {
			$no++;
			$label_map = array(
				'nonaktif' => '<span class="badge badge-secondary">Nonaktif</span>',
				'belum' => '<span class="badge badge-info">Belum Buka</span>',
				'tutup' => '<span class="badge badge-danger">Ditutup</span>',
				'buka' => '<span class="badge badge-success">Buka</span>',
			);
			$status_label = $label_map[$r->jendela] ?? '-';
			$aksi = '<div class="btn-group btn-group-xs">'
				. '<a href="' . site_url('acara/' . $r->kode) . '" target="_blank" rel="noopener" class="btn btn-xs btn-default"><i class="fa fa-external-link"></i> Preview</a> '
				. '<a href="' . site_url('acara-admin/qr/' . $r->id_acara) . '" target="_blank" rel="noopener" class="btn btn-xs btn-warning"><i class="fa fa-qrcode"></i> QR Code</a> '
				. '<a href="' . site_url('acara-admin/peserta/' . $r->id_acara) . '" class="btn btn-xs btn-info"><i class="fa fa-users"></i> Peserta (' . (int) $r->jumlah_peserta . ')</a> '
				. $this->apl->anchor($this->tombol->get_edit_js("edit_data('" . $r->id_acara . "')"), 'edit_' . $this->modul, $this->modul)
				. $this->apl->anchor($this->tombol->get_hapus_js("delete_data('" . $r->id_acara . "')"), 'edit_' . $this->modul, $this->modul)
				. '</div>';
			$data_array[] = array(
				$no,
				html_escape($r->nama),
				html_escape($r->kode),
				$r->tgl_buka,
				$r->tgl_tutup,
				$status_label,
				$aksi,
			);
		}
		echo json_encode(array(
			'draw' => (int) ($this->input->post('draw') ?? 0),
			'recordsTotal' => $total,
			'recordsFiltered' => $total,
			'data' => $data_array,
		));
	}

	public function ajax_add()
	{
		if (!$this->cekLogin()) return;
		$kode = trim((string) $this->input->post('kode'));
		if ($kode === '' || $this->db->get_where('acara_publik', array('kode' => $kode, 'hapus' => 0))->num_rows() > 0) {
			echo json_encode(array('status' => false, 'message' => 'Kode acara kosong / sudah dipakai.'));
			return;
		}
		$data = $this->collect_post();
		$data['id_admin'] = $this->session->id_admin;
		$this->db->insert('acara_publik', $data);
		echo json_encode(array('status' => true));
	}

	public function ajax_edit($id)
	{
		if (!$this->cekLogin()) return;
		$row = $this->db->get_where('acara_publik', array('id_acara' => $id))->row();
		echo json_encode($row);
	}

	public function ajax_update()
	{
		if (!$this->cekLogin()) return;
		$id = $this->input->post('id_acara');
		$kode = trim((string) $this->input->post('kode'));
		$dupe = $this->db->get_where('acara_publik', array('kode' => $kode, 'hapus' => 0))
			->result();
		foreach ($dupe as $d) {
			if ($d->id_acara != $id) {
				echo json_encode(array('status' => false, 'message' => 'Kode acara sudah dipakai acara lain.'));
				return;
			}
		}
		$data = $this->collect_post();
		$data['id_admin'] = $this->session->id_admin;
		$this->db->where('id_acara', $id)->update('acara_publik', $data);
		echo json_encode(array('status' => true));
	}

	public function ajax_delete($id)
	{
		if (!$this->cekLogin()) return;
		$this->db->where('id_acara', $id)->update('acara_publik', array('hapus' => 1));
		echo json_encode(array('status' => true));
	}

	private function collect_post()
	{
		$data = array(
			'kode' => trim((string) $this->input->post('kode')),
			'nama' => $this->input->post('nama'),
			'deskripsi' => $this->input->post('deskripsi'), // HTML dari CKEditor
			'lokasi' => $this->input->post('lokasi'),
			'tgl_mulai' => $this->normalisasi_dt($this->input->post('tgl_mulai')),
			'tgl_buka' => $this->normalisasi_dt($this->input->post('tgl_buka')),
			'tgl_tutup' => $this->normalisasi_dt($this->input->post('tgl_tutup')),
			'status' => $this->input->post('status') ? 1 : 0,
		);
		$banner = $this->simpanBanner();
		if ($banner !== null) {
			$data['banner'] = $banner;
		}
		return $data;
	}

	/**
	 * Simpan gambar banner (base64, sudah di-resize di browser — pola sama
	 * dgn Post.php::actions()) ke upload/acara/{timestamp}-{kode}.png.
	 * Return nama file kalau ada upload baru, atau null kalau tidak ada.
	 */
	private function simpanBanner()
	{
		$b64 = $this->input->post('banner_base64');
		if (!$b64 || strpos($b64, ';base64,') === false) {
			return null;
		}
		$dir = FCPATH . 'upload/acara/';
		if (!is_dir($dir)) {
			@mkdir($dir, 0755, true);
		}
		$kode = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $this->input->post('kode'));
		$nama_file = time() . '-' . $kode . '.png';
		$parts = explode(';base64,', $b64);
		$raw = base64_decode($parts[1] ?? '');
		if ($raw === false || $raw === '') {
			return null;
		}
		file_put_contents($dir . $nama_file, $raw);
		return $nama_file;
	}

	/** input type=datetime-local kirim "Y-m-dTH:i" → MySQL DATETIME "Y-m-d H:i:s". */
	private function normalisasi_dt($v)
	{
		if (!$v) {
			return null;
		}
		$v = str_replace('T', ' ', $v);
		return strlen($v) === 16 ? $v . ':00' : $v;
	}

	/** Daftar pendaftar (DataTables) + rekap untuk satu acara. */
	/** Halaman QR Code — link ke halaman registrasi publik acara, siap diunduh/cetak. */
	public function qr($id_acara)
	{
		$acara = $this->db->get_where('acara_publik', array('id_acara' => $id_acara, 'hapus' => 0))->row();
		if (!$acara) {
			show_404();
			return;
		}
		$link = site_url('acara/' . $acara->kode);
		$data['acara'] = $acara;
		$data['link'] = $link;
		$data['qr_data_uri'] = $this->qrDataUri($link);
		$data['judul'] = 'QR Code — ' . $acara->nama;
		$data['page'] = 'acara/qr';
		$this->load->view('admin', $data);
	}

	/** Render string → PNG QR (data URI) via Ciqrcode — pola sama dgn Bayar.php::qrDataUri(). */
	private function qrDataUri($data)
	{
		$this->load->library('ciqrcode');
		$tmp = tempnam(sys_get_temp_dir(), 'qracara_') . '.png';
		$this->ciqrcode->generate(array('data' => $data, 'level' => 'M', 'size' => 8, 'savename' => $tmp));
		$png = file_get_contents($tmp);
		@unlink($tmp);
		return 'data:image/png;base64,' . base64_encode($png);
	}

	public function peserta($id_acara)
	{
		$acara = $this->db->get_where('acara_publik', array('id_acara' => $id_acara, 'hapus' => 0))->row();
		if (!$acara) {
			show_404();
			return;
		}
		$data['acara'] = $acara;
		$data['rekap'] = $this->rekap($id_acara);
		$data['judul'] = 'Peserta — ' . $acara->nama;
		$data['page'] = 'acara/peserta';
		$this->load->view('admin', $data);
	}

	private function rekap($id_acara)
	{
		$row = $this->db->select("
				COUNT(*) as total,
				SUM(tipe='penghuni') as penghuni,
				SUM(tipe='umum') as umum,
				SUM(jumlah_orang) as total_orang
			", false)
			->where(array('id_acara' => $id_acara, 'hapus' => 0))
			->get('acara_publik_peserta')->row();
		return $row;
	}

	public function ajax_list_peserta($id_acara)
	{
		if (!$this->cekLogin()) return;
		// Hitung total dulu (reset=TRUE bawaan count_all_results membersihkan
		// query builder), baru susun query list — lihat catatan di ajax_list().
		$total = (int) $this->db->where(array('id_acara' => $id_acara, 'hapus' => 0))
			->count_all_results('acara_publik_peserta');

		$list = $this->db->from('acara_publik_peserta')
			->where(array('id_acara' => $id_acara, 'hapus' => 0))
			->order_by('id_peserta', 'desc');
		if ($this->input->post('search')['value'] ?? '') {
			$q = $this->input->post('search')['value'];
			$list->group_start()->like('nama', $q)->or_like('unit_kode', $q)->or_like('no_wa', $q)->group_end();
		}
		$rows = $list->get()->result();
		$data_array = array();
		$no = 0;
		foreach ($rows as $r) {
			$no++;
			$kategori_map = array('karyawan' => 'Karyawan', 'vendor' => 'Vendor', 'tamu' => 'Tamu');
			$tipe_label = $r->tipe == 'penghuni'
				? '<span class="badge badge-primary">Penghuni</span>' . ($r->unit_kode ? ' ' . html_escape($r->unit_kode) : '')
				: '<span class="badge badge-secondary">Umum</span>' . (isset($kategori_map[$r->kategori_umum]) ? ' ' . $kategori_map[$r->kategori_umum] : '');
			$data_array[] = array(
				$no,
				$tipe_label,
				html_escape($r->nama),
				html_escape($r->no_wa),
				(int) $r->jumlah_orang,
				$r->tm,
			);
		}
		echo json_encode(array(
			'draw' => (int) ($this->input->post('draw') ?? 0),
			'recordsTotal' => $total,
			'recordsFiltered' => $total,
			'data' => $data_array,
		));
	}

	/** Export Excel daftar pendaftar. */
	public function export_peserta($id_acara)
	{
		if (!$this->cekLogin()) return;
		$acara = $this->db->get_where('acara_publik', array('id_acara' => $id_acara))->row();
		$query = $this->db->select("
				IF(tipe='penghuni','Penghuni','Umum') as Tipe,
				unit_kode as Unit,
				kategori_umum as `Kategori Umum`,
				nama as Nama,
				no_wa as `No WA`,
				jumlah_orang as `Jumlah Orang`,
				tm as `Waktu Daftar`
			", false)
			->where(array('id_acara' => $id_acara, 'hapus' => 0))
			->order_by('id_peserta', 'asc')
			->get('acara_publik_peserta');
		$this->apl->export_excell($query, 'Peserta ' . ($acara ? $acara->kode : $id_acara));
	}
}
