<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Halaman extends CI_Controller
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

		$this->load->model('Post_Model', 'post');
		$this->post = new Post_Model();



		$this->apl = new Apl();
		$this->pesan = new Pesan();
	}

	public function index()
	{
		$data['judul'] = "Daftar Halaman";
		$data['status'] = (isset($_POST['status'])) ? $_POST['status'] : '';

		$data['tombol_view'] = '<div class="btn-group pull-right">';
	$data['tombol_view'] .= '<a href="' . site_url('halaman/add') . '"
class="btn btn-neutral">
<i class="fa fa-plus"></i> Add </a></div>';

		$data['field'] = $this->post->getPage()->get()->list_fields();
		$data['page'] = 'halaman/view'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}



	public function add()
	{
		$data['judul'] = "Tambah Postingan";
		$data['submit'] = 'tambah'; //Halaman di tampilkan
		$data['page'] = 'halaman/form';
		$this->load->view('admin', $data);

	}

	public function edit()
	{
		$id_page = $this->input->get('id');
		$data['judul'] = "Edit Halaman";
		$data['page'] = 'halaman/form'; //Halaman di tampilkan
		$data['d'] = $this->apl->getSelectedData("page", array('id_page' => $id_page))->row();
		$data['submit'] = 'edit'; //Halaman di tampilkan
		$this->load->view('admin', $data);

	}

	public function actions()
	{
		$submit = $this->input->post('submit');

		$id_page = $this->input->post('id_page');
		$data = array(
			'nama' => $this->input->post('nama'),
			'body' => $this->input->post('body'),
			'link' => $this->input->post('link'),
		);

		if ($submit == 'tambah') {
// 			$data = array_merge($data, array(
// 				'id_admin' => $this->session->id_admin,
// 			));
			$this->apl->insertData("page", $data);
			$this->pesan->pesan_success("Berhasil");
		}

		/**
		 * Jika Edit Data
		 */
		if ($submit == 'edit') {
			$this->apl->log("UPDATE", json_encode($this->apl->getSelectedData("page",
					array('id_page' => $id_page))->row())
				, json_encode($data), "page", $this->input->post('id_page'));
			$this->apl->updateData("page", $data, array('id_page' => $id_page));
			$this->pesan->pesan_success("Berhasil");
		}
		redirect('halaman');
	}

	public function ajax_list()
	{
		$column_search = array(
			'nama',
			'link',

			'body',
		);
		$column_order = array(null,

			null,
			null,
			null,
			);
		$list = $this->crud_model->get_data(
			$this->post->getPage(), $column_search, $column_order);
		$record_total = $this->crud_model->get_jumlah(
			$this->post->getPage());
		$record_filter = $this->crud_model->get_jumlah_filter(
			$this->post->getPage(), $column_search, $column_order);

		$no = isset($_POST['start']) ? $_POST['start'] : '0';
		$jumlah = $list->num_fields();

		$data_array = array();
		$total = 0;
		foreach ($list->result_array() as $data) {
			$no++;
			$r = array_values($data);
			$r[0] = $no;
			//$total += $r[$jumlah - 2];
			$aksi = '<div class="dropdown">
<button class="btn btn-wrapper" data-toggle="dropdown">
 <i class="fa fa-ellipsis-v"></i>
</button>
<div class="dropdown-menu dropdown-menu-right">';

			$aksi .= anchor(site_url('halaman/edit?id=' . $r[$jumlah - 1])
				, '<i class="fa fa-edit"></i> Edit'
				, 'class="btn dropdown-item"  title="Edit"');
			$aksi .= anchor(site_url('page/' . $r[2] )
				, '<i class="fa fa-search"></i> Lihat'
				, 'class="btn dropdown-item"  title="view" target="_blank"');

			$r[$jumlah - 1] = $aksi . '</div>';
			$data_array[] = $r;
		}

		$output = array(
			"draw" => isset($_POST['draw']) ? $_POST['draw'] : '',
			"recordsTotal" => $record_total,
			"recordsFiltered" => $record_filter,
			"data" => $data_array,
			"total" => $total,
		);
		header('Content-Type: application/json; charset=utf-8');
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET,POST');
		echo json_encode($output);//output to json format

	}


	function ck_upload()
	{

		if (isset($_FILES["upload"]) && !empty($_FILES["upload"]["name"])) {
			$tempName = $_FILES['upload']['tmp_name'];
			$fileName1 = $_FILES['upload']['name'];
			$explode = explode('.', $fileName1);
			$extension = $explode[count($explode) - 1];
			$allowed_extension = array("jpg", "jpeg", "gif", "png");
			if (in_array($extension, $allowed_extension)) {
				$fileName1 = $this->upload_model->fileName($fileName1);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName1, "post");
				$this->upload_model->upload_resize($targetFile);
				$function_number = $_GET['CKEditorFuncNum'];
				$url = site_url('/upload/post/' . $fileName1);
				$message = '';
				echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($function_number, '$url', '$message');</script>";

			}
		}
	}


}
