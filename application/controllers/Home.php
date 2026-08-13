<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Home_Model', 'home');
		$this->home = new Home_Model();
		$this->load->model('Web_Model', 'web');
		$this->web = new Web_Model();
		$this->load->model('Dropdown_Model', 'dropdown_model');
		$this->dropdown_model = new Dropdown_Model();
		$this->apl = new Apl();
		$this->pesan = new Pesan();
	}

	public function index()
	{
		$data['post'] = $this->web->getPost("1", "", 8, 0)->result();
		$data['acara_promo'] = $this->acaraPromo();
		$data['page'] = 'page/index'; //Halaman di tampilkan
		$this->load->view('web', $data);
	}

	/**
	 * Acara aktif utk pengumuman di landing page (banner "Daftar Sekarang").
	 * Ditampilkan kalau registrasinya masih akan/sedang dibuka — bukan yg
	 * sudah tutup/nonaktif. Status jendela dihitung via NOW() MySQL (bukan
	 * time() PHP), lihat catatan timezone di Registrasi::cariAcara().
	 */
	private function acaraPromo()
	{
		// Guard: homepage TIDAK BOLEH down kalau tabel acara_publik belum
		// ter-deploy di server ini (lihat docs/100 — urutan deploy SQL dulu
		// baru kode). Driver mysqli project ini bisa throw exception on error.
		try {
			$rows = $this->db->select("*, CASE
					WHEN status = 0 THEN 'nonaktif'
					WHEN NOW() < tgl_buka THEN 'belum'
					WHEN NOW() > tgl_tutup THEN 'tutup'
					ELSE 'buka'
				END as jendela", false)
				->where(array('hapus' => 0, 'status' => 1))
				->order_by('tgl_mulai', 'asc')
				->get('acara_publik')->result();
		} catch (\Throwable $e) {
			log_message('error', 'acaraPromo: ' . $e->getMessage());
			return array();
		}
		// Tampil hanya yg registrasinya akan/sedang dibuka — bukan yg sudah tutup.
		return array_values(array_filter($rows, function ($r) {
			return in_array($r->jendela, array('belum', 'buka'), true);
		}));
	}
	public function about()
	{
		$data['page'] = 'page/about'; //Halaman di tampilkan
		$this->load->view('web', $data);
	}
	public function facility()
	{
		$data['page'] = 'page/facility'; //Halaman di tampilkan
		$this->load->view('web', $data);
	}
	public function gallery()
	{
		$data['page'] = 'page/gallery'; //Halaman di tampilkan
		$this->load->view('web', $data);
	}
	public function page($link="")
	{
		$data['p'] = $this->apl->getSelectedData("page", array('link' => $link))->row();
		if ($data['p']) {
			$data['page'] = 'page/halaman'; //Halaman di tampilkan
			$this->load->view('web', $data);
		} else {
			die();
		}
	}
	public function contact()
	{
		$data['page'] = 'page/contact'; //Halaman di tampilkan
		$this->load->view('web', $data);
	}

}
