<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Article extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Home_Model', 'home');
		$this->home = new Home_Model();
		$this->load->model('Dropdown_Model', 'dropdown_model');
		$this->dropdown_model = new Dropdown_Model();
		$this->apl = new Apl();
		$this->pesan = new Pesan();
	}

	public function index()
	{
		$data['page'] = 'page/index'; //Halaman di tampilkan
		$this->load->view('web', $data);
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
		$data['page'] = 'page/facility'; //Halaman di tampilkan
		$this->load->view('web', $data);
	}
	
}
