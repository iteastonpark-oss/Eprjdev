<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Rental extends CI_Controller
{
	var $db2;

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
		$this->db2 = $this->load->database('database_kedua', TRUE);
	}

	public function index()
	{
		$data['page'] = 'page/rental'; //Halaman di tampilkan
		
		$page = (isset($_GET['page'])) ? $_GET['page'] : 0;
		$q = (isset($_GET['q'])) ? $_GET['q'] : '';
		$data['halaman'] = ($page == 0) ? '1' : $page;
		$limit = 6;
		$start = ($page > 1) ? ($page * $limit) - $limit : 0;

		$total = $this->db2->get_where("sewa", array('hapus' => 0))->num_rows();
		$data['pages'] = ceil($total / $limit);
		$this->db2->select('*');
		$this->db2->from('sewa');
		$this->db2->where('hapus', 0);
		if ($limit != "") {
			$this->db->limit($limit, $start);
		}
		$data['sewa'] = $this->db2->get()->result();
		//$data['sewa'] = $this->db2->get_where("sewa", array('hapus' => 0))->result();
		$this->load->view('web', $data);
	}

	public function details($id = "")
	{

		$data['page'] = 'page/rental-details'; //Halaman di tampilkan
		$data['unit'] = $this->db2->select('`db_unit`.`kode`,
  `db_unit`.`tipe`,
  `db_unit`.`luas`,
  `bast`.`id_bast`')->from('bast')->join('db_unit', '`bast`.`id_unit` = `db_unit`.`id_unit`')
			->where(array('id_bast' => $id))->get()->row();
		$data['sewa'] = $this->db2->get_where("sewa", array('id_bast' => $id, 'hapus' => 0))->row();
		$data['berkas'] = $this->db2->get_where("sewa_berkas", array('id_bast' => $id, 'hapus' => 0))->result();
		$this->load->view('web', $data);

	}


}
