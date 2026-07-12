<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Blog extends CI_Controller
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
		$data['page'] = 'page/blog'; //Halaman di tampilkan
		$data['kategori'] = $this->apl->getSelectedData("kategori", array('hapus' => 0, 'tipe' => 0))->result();
		$page = (isset($_GET['page'])) ? $_GET['page'] : 0;
		$q = (isset($_GET['q'])) ? $_GET['q'] : '';
		$data['halaman'] = ($page == 0) ? '1' : $page;
		$limit = 6;
		$start = ($page > 1) ? ($page * $limit) - $limit : 0;

		$total = $this->web->getPost("1", "", "", "", $q)->num_rows();
		$data['pages'] = ceil($total / $limit);
		$data['post'] = $this->web->getPost("1", "", $limit, $start, $q)->result();
		$this->load->view('web', $data);
	}

	public function category($kat = "0")
	{
		$data['page'] = 'page/blog'; //Halaman di tampilkan
		$data['kategori'] = $this->apl->getSelectedData("kategori", array('hapus' => 0, 'tipe' => 0))->result();
		$page = (isset($_GET['page'])) ? $_GET['page'] : 0;
		$data['halaman'] = ($page == 0) ? '1' : $page;
		$limit = 6;
		$start = ($page > 1) ? ($page * $limit) - $limit : 0;

		$total = $this->web->getPost("1", $kat, "", "")->num_rows();
		$data['pages'] = ceil($total / $limit);
		$data['post'] = $this->web->getPost("1", $kat, $limit, $start)->result();
		$this->load->view('web', $data);
	}

	public function details($slug = "")
	{

		$id = $this->input->get('id');
		$data['page'] = 'page/blog-details'; //Halaman di tampilkan
		$data['kategori'] = $this->apl->getSelectedData("kategori", array('hapus' => 0, 'tipe' => 0))->result();
		$data['post'] = $this->web->getPostDetail($id, $slug)->row();
		$data['recent'] = $this->web->getPostRecent("1")->result();
		$data['visit'] = $this->web->getPostVisit($id)->row()->jumlah;
		$tipe_kategori=$data['post']->tipe_kategori;
		if($tipe_kategori=='0')
		{
			$this->load->view('web', $data);
		} else {
			redirect('https://owner.eprjatinangor.com/blog/details/'.$slug.'?id='.$id);
		}

	}

	public function priview($slug = "")
	{

		if ($this->session->login) {
			$id = $this->input->get('id');
			$data['page'] = 'page/blog-details-priview'; //Halaman di tampilkan
			$data['post'] = $this->web->getPostDetailPriview($id, $slug)->row();
			$this->load->view('web', $data);
		} else {
			$this->load->view('layout/error_404');
			die();
		}
	}


}
