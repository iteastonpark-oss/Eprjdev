<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berkas extends CI_Controller
{


	var $modul = "gallery";

	function __construct()
	{
		parent::__construct();
		$this->load->model('Crud_Model', 'crud_model');
		$this->crud_model = new Crud_Model();

		$this->load->model('Post_Model', 'post');
		$this->post = new Post_Model();

		$this->apl = new Apl();
		$this->tombol = new Tombol();
		$this->pesan = new Pesan();

	}

	public function index()
	{
		$data['judul'] = "Daftar Gallery";
		$data['page'] = 'gallery/view'; //Halaman di tampilkan
		$this->load->view('admin', $data);

	}
	public function fileManager()
	{
		$this->load->library('Fm', 'fm');
		$this->fm = new Fm();
		//echo json_encode(array('pesan'=>true));
	}

	public function daftar()
	{
		$imgspath = 'upload';
		$files = scandir($imgspath);
		$total = count($files);
		$images = array();
		for ($x = 0; $x < $total; $x++): if ($files[$x] != '.' && $files[$x] != '..') {
			$images[] = $files[$x];
		} endfor;
		//print_r($images);
		//echo "----------------------<br>";
		$sub_dirs = array();
		$dir_to_check = scandir($imgspath);
		foreach ($dir_to_check as $item){
			if ($item != '..' && $item != '.' && is_dir($imgspath . "/" . $item)){
				array_push($sub_dirs, $item);
			}
		}

		//print_r($sub_dirs);

		//echo "----------------------<br>";

		$path = 'upload';
		$dir = array();
		$dir_to_check = scandir($path);
		foreach ($dir_to_check as $item){
			if ($item != '..' && $item != '.' && is_dir($imgspath . "/" . $item)){
				array_push($dir, $item);

				$files = scandir($path.'/'.$item);
				$total = count($files);
				$images = array();
				for ($x = 0; $x < $total; $x++): if ($files[$x] != '.' && $files[$x] != '..') {
					$dir[][] = $files[$x];
				} endfor;
			}
		}
		echo json_encode($dir);
		header('Content-Type: application/json; charset=utf-8');
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET,POST');

	}

}
