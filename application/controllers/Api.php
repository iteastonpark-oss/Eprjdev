<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{


	function __construct()
	{
		parent::__construct();
		$this->load->model('Crud_Model', 'crud_model');
		$this->crud_model = new Crud_Model();

		$this->apl = new Apl();

	}


	public function berkas($folder = "")
	{
		$imgspath = 'upload';
		$path = 'upload';
		$dir = array();
		$dir_to_check = scandir($path);
		$existingFiles=array();
		foreach ($dir_to_check as $item) {
			if ($item != '..' && $item != '.' && $item == 'media' && $item != '.cache' && is_dir($imgspath . "/" . $item)) {
				array_push($dir, $item);
				$files = scandir($path . '/' . $item);
				$total = count($files);
				$images = array();
				for ($x = 0; $x < $total; $x++):
					if ($files[$x] != '.' && $files[$x] != '..') {
						$existingFiles [] = array('alt' => $files[$x], 'url' => base_url($imgspath . "/" . $item . '/' . $files[$x]));
					}
				endfor;
			}
		}
		header('Content-Type: application/json; charset=utf-8');
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET,POST');

		echo json_encode($existingFiles);

	}

}
