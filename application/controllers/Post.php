<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Post extends CI_Controller
{


	var $modul = "posting";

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

		$tabs = 'open';
		$data['judul'] = "Daftar Postingan";
		$data['tabs'] = $tabs;
		$data['status'] = (isset($_POST['status'])) ? $_POST['status'] : '';
		$data['id_kategori'] = (isset($_POST['id_kategori'])) ? $_POST['id_kategori'] : '';
		$data['tombol_view'] = '<div class="btn-group pull-right">';

		$data['tombol_view'] .= $this->apl->anchor('<a href="' . site_url('post/add') . '" 
class="btn btn-neutral">
<i class="fa fa-plus"></i> Add </a>', 'tambah ' . $this->modul, $this->modul);
		$data['tombol_view'] .= '</div>';

		$data['field'] = $this->post->getPost($data['status'], $data['id_kategori'])->get()->list_fields();
		$data['page'] = 'post/view'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}


	public function add()
	{
		$data['judul'] = "Tambah Postingan";
		$data['submit'] = 'tambah'; //Halaman di tampilkan
		$data['page'] = 'post/form';
		$this->load->view('admin', $data);
	}

	public function edit()
	{
		$id_post = $this->input->get('id');
		$data['judul'] = "Edit Postingan";
		$data['page'] = 'post/form'; //Halaman di tampilkan
		$data['d'] = $this->apl->getSelectedData("post", array('id_post' => $id_post))->row();
		$data['submit'] = 'edit'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}

	public function actions()
	{
		$submit = $this->input->post('submit');

		$id_post = $this->input->post('id_post');
		$data = array(
			'tanggal' => $this->input->post('tanggal'),
			'judul' => $this->input->post('judul'),
			'body' => $this->input->post('body'),
			'slug' => $this->input->post('slug'),
			'id_kategori' => $this->input->post('id_kategori'),
		);
		/**
		 * Jika Edit Data
		 */

		if (!empty($_FILES['file']["name"])) {
			$nama_gambar = time() . "-thumb-" . $this->input->post('slug') . ".png";
			$image_parts = explode(";base64,", $_POST['thumb_base64']);
			$image_base64 = base64_decode($image_parts[1]);
			file_put_contents('upload/post/' . $nama_gambar, $image_base64);
			$thumb = $nama_gambar;
			$data = array_merge($data, array('thumb' => $thumb));
		}
		if (!empty($_FILES['file_banner']["name"])) {
			$nama_gambar = time() . "-banner-" . $this->input->post('slug') . ".png";
			$image_parts = explode(";base64,", $_POST['banner_base64']);
			$image_base64 = base64_decode($image_parts[1]);
			file_put_contents('upload/post/' . $nama_gambar, $image_base64);
			$banner = $nama_gambar;
			$data = array_merge($data, array('banner' => $banner));
		}


		if ($submit == 'tambah') {
			$data = array_merge($data, array(
				'id_admin' => $this->session->id_admin,
				'post' => 0,
			));
			$this->apl->insertData("post", $data);
			$this->pesan->pesan_success("Berhasil");
		}

		/**
		 * Jika Edit Data
		 */
		if ($submit == 'edit') {
			$this->apl->log(
				"UPDATE",
				json_encode($this->apl->getSelectedData(
					"post",
					array('id_post' => $id_post)
				)->row()),
				json_encode($data),
				"post",
				$this->input->post('id_post')
			);
			$this->apl->updateData("post", $data, array('id_post' => $id_post));
			$this->pesan->pesan_success("Berhasil");
		}
		redirect('post');
	}

	public function ajax_list()
	{
		$status = (isset($_POST['status'])) ? $_POST['status'] : '';
		$id_kategori = (isset($_POST['id_kategori'])) ? $_POST['id_kategori'] : '';

		$column_search = array(
			'thumb',
			'judul',
			'slug',
			'tanggal',
			'kategori.nama',
			'body',
		);
		$column_order = array(
			null,

			'thumb',
			'judul',
			'slug',
			'tanggal',
			'kategori.nama',
			null,
		);
		$list = $this->crud_model->get_data(
			$this->post->getPost($status, $id_kategori),
			$column_search,
			$column_order
		);
		$record_total = $this->crud_model->get_jumlah(
			$this->post->getPost($status, $id_kategori)
		);
		$record_filter = $this->crud_model->get_jumlah_filter(
			$this->post->getPost($status, $id_kategori),
			$column_search,
			$column_order
		);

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
			/**
			 * $aksi .= $this->apl->anchor(anchor('#modal_form'
			 * , '<i class="fa fa-trash"></i> Delete'
			 * , 'data-id="' . $r[$jumlah - 1] . '" data-toggle="modal"
			 * class="hapus dropdown-item"  title="Hapus"'),
			 * 'hapus ' . $this->modul, $this->modul);
			 *
			 *
			 * $aksi .= $this->apl->anchor(anchor('#modal_form'
			 * , '<i class="fa fa-trash"></i> Posting'
			 * , 'data-id="' . $r[$jumlah - 1] . '" data-toggle="modal"
			 * class="posting dropdown-item"  title="Hapus"'),
			 * 'status posting ' . $this->modul, $this->modul);
			 *
			 * $aksi .= $this->apl->anchor(anchor(site_url('post/edit?id=' . $r[$jumlah - 1])
			 * , '<i class="fa fa-edit"></i> Edit'
			 * , 'class="btn dropdown-item"  title="Edit"'),
			 * 'edit ' . $this->modul, $this->modul);
			 *
			 */
			$aksi .= anchor(
				'#modal_form',
				'<i class="fa fa-trash"></i> Delete',
				'data-id="' . $r[$jumlah - 1] . '" data-toggle="modal"
                           class="hapus dropdown-item"  title="Hapus"'
			);


			$aksi .= anchor(
				'#modal_form',
				'<i class="fa fa-trash"></i> Posting',
				'data-id="' . $r[$jumlah - 1] . '" data-toggle="modal"
                           class="posting dropdown-item"  title="Hapus"'
			);

			$aksi .= anchor(
				'#modal_form',
				'<i class="fa fa-trash"></i> Close',
				'data-id="' . $r[$jumlah - 1] . '" data-toggle="modal"
                           class="close dropdown-item"  title="Hapus"'
			);

			$aksi .= anchor(
				site_url('post/edit?id=' . $r[$jumlah - 1]),
				'<i class="fa fa-edit"></i> Edit',
				'class="btn dropdown-item"  title="Edit"'
			);
			$aksi .= anchor(
				site_url('blog/details/' . $r[2] . '?id=' . $r[$jumlah - 1]),
				'<i class="fa fa-search"></i> Lihat',
				'class="btn dropdown-item"  title="view" target="_blank"'
			);

			$aksi .= anchor(
				site_url('post/peserta/?id=' . $r[$jumlah - 1]),
				'<i class="fa fa-users"></i> Peserta',
				'class="btn dropdown-item"  title="view" target="_blank"'
			);

			$aksi .= anchor(
				site_url('blog/priview/' . $r[2] . '?id=' . $r[$jumlah - 1]),
				'<i class="fa fa-search"></i> priview',
				'class="btn dropdown-item"  title="view" target="_blank"'
			);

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
		echo json_encode($output); //output to json format

	}

	public function ajax_delete($id)
	{
		$this->apl->updateData("post", array('hapus' => 1), array('id_post' => $id));
		$this->apl->log(
			"HAPUS " . $this->modul,
			"",
			json_encode(array('hapus' => 1)),
			"post",
			$id
		);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_posting($id)
	{
		$this->apl->updateData("post", array('status' => 1), array('id_post' => $id));
		$this->apl->log(
			"POSTING " . $this->modul,
			"",
			json_encode(array('status' => 1)),
			"post",
			$id
		);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_close($id)
	{
		$this->apl->updateData("post", array('status' => 2), array('id_post' => $id));
		$this->apl->log(
			"POSTING " . $this->modul,
			"",
			json_encode(array('status' => 1)),
			"post",
			$id
		);
		echo json_encode(array("status" => TRUE));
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


	/**
	 *
	 * rekrutmen
	 */

	public function rekrutmen()
	{

		$tabs = 'open';
		$data['judul'] = "Daftar Postinga";
		$data['tabs'] = $tabs;
		$data['status'] = (isset($_POST['status'])) ? $_POST['status'] : '';
		$data['id_kategori'] = (isset($_POST['id_kategori'])) ? $_POST['id_kategori'] : '';
		$data['tombol_view'] = '<div class="btn-group pull-right">';

		$data['tombol_view'] .= $this->apl->anchor('<a href="' . site_url('post/add') . '" 
class="btn btn-neutral">
<i class="fa fa-plus"></i> Add </a>', 'tambah ' . $this->modul, $this->modul);
		$data['tombol_view'] .= '</div>';

		$data['field'] = $this->post->getRekrutmen($data['status'], $data['id_kategori'])->get()->list_fields();
		$data['page'] = 'post/view_rekrutmen'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}

	public function add_rekrutmen()
	{
		$data['judul'] = "Tambah Postingan";
		$data['submit'] = 'tambah'; //Halaman di tampilkan
		$data['page'] = 'post/rekrutmen_form';
		$this->load->view('admin', $data);
	}

	public function actions_rekrutmen()
	{
		$submit = $this->input->post('submit');

		$id_post = $this->input->post('id_post');
		$data = array(
			'tanggal' => $this->input->post('tanggal'),
			'judul' => $this->input->post('judul'),
			'body' => $this->input->post('body'),
			'slug' => $this->input->post('slug'),
			'id_kategori' => $this->input->post('id_kategori'),
		);
		/**
		 * Jika Edit Data
		 */

		if (!empty($_FILES['file']["name"])) {
			$nama_gambar = time() . "-thumb-" . $this->input->post('slug') . ".png";
			$image_parts = explode(";base64,", $_POST['thumb_base64']);
			$image_base64 = base64_decode($image_parts[1]);
			file_put_contents('upload/post/' . $nama_gambar, $image_base64);
			$thumb = $nama_gambar;
			$data = array_merge($data, array('thumb' => $thumb));
		}
		if (!empty($_FILES['file_banner']["name"])) {
			$nama_gambar = time() . "-banner-" . $this->input->post('slug') . ".png";
			$image_parts = explode(";base64,", $_POST['banner_base64']);
			$image_base64 = base64_decode($image_parts[1]);
			file_put_contents('upload/post/' . $nama_gambar, $image_base64);
			$banner = $nama_gambar;
			$data = array_merge($data, array('banner' => $banner));
		}


		if ($submit == 'tambah') {
			$data = array_merge($data, array(
				'id_admin' => $this->session->id_admin,
				'post' => 0,
			));
			$this->apl->insertData("post", $data);
			$this->pesan->pesan_success("Berhasil");
		}

		/**
		 * Jika Edit Data
		 */
		if ($submit == 'edit') {
			$this->apl->log(
				"UPDATE",
				json_encode($this->apl->getSelectedData(
					"post",
					array('id_post' => $id_post)
				)->row()),
				json_encode($data),
				"post",
				$this->input->post('id_post')
			);
			$this->apl->updateData("post", $data, array('id_post' => $id_post));
			$this->pesan->pesan_success("Berhasil");
		}
		redirect('post');
	}

	public function ajax_list_rekrutmen()
	{
		$status = (isset($_POST['status'])) ? $_POST['status'] : '';
		$id_kategori = (isset($_POST['id_kategori'])) ? $_POST['id_kategori'] : '';

		$column_search = array(
			'thumb',
			'judul',
			'slug',
			'tanggal',
			'body',
		);
		$column_order = array(
			null,
			'thumb',
			'judul',
			'slug',
			'tanggal',
			null,
		);
		$list = $this->crud_model->get_data(
			$this->post->getRekrutmen($status, $id_kategori),
			$column_search,
			$column_order
		);
		$record_total = $this->crud_model->get_jumlah(
			$this->post->getRekrutmen($status, $id_kategori)
		);
		$record_filter = $this->crud_model->get_jumlah_filter(
			$this->post->getRekrutmen($status, $id_kategori),
			$column_search,
			$column_order
		);

		$no = isset($_POST['start']) ? $_POST['start'] : '0';
		$jumlah = $list->num_fields();

		$data_array = array();
		$total = 0;
		foreach ($list->result_array() as $data) {
			$no++;
			$r = array_values($data);
			$r[0] = $no;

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
		echo json_encode($output); //output to json format

	}


	/**
	 *
	 * Peserta
	 */

	public function peserta()
	{
		$id = $this->input->get('id');
		$data['judul'] = "Daftar Peserta";

		/*
		$data['tombol_view'] = '<div class="btn-group pull-right">';


		$data['tombol_view'] .= $this->apl->anchor('<a href="' . site_url('post/add') . '" 
class="btn btn-neutral">
<i class="fa fa-plus"></i> Add </a>', 'tambah ' . $this->modul, $this->modul);
		$data['tombol_view'] .= '</div>';
		*/
		$data['field'] = $this->post->getPeserta($id)->get();
		$data['page'] = 'post/view_peserta'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}


	public function ajax_list_peserta()
	{
		$id = $this->input->get('id');
		$column_search = array(
			'nib',
			'perusahaan',
		);
		$column_order = array(
			null,
			null,
			null,
			null,
		);
		$list = $this->crud_model->get_data(
			$this->post->getPeserta($id),
			$column_search,
			$column_order
		);
		$record_total = $this->crud_model->get_jumlah(
			$this->post->getPeserta($id)
		);
		$record_filter = $this->crud_model->get_jumlah_filter(
			$this->post->getPeserta($id),
			$column_search,
			$column_order
		);

		$no = isset($_POST['start']) ? $_POST['start'] : '0';
		$jumlah = $list->num_fields();

		$data_array = array();
		$total = 0;
		foreach ($list->result_array() as $data) {
			$no++;
			$r = array_values($data);

			$r[0] = $no;
			if ($r[5] == 'Pemenang') {
				$r[5] = '<button class="btn btn-sm btn-warning"> <i class="fa fa-trophy"></i> ' . $r[5] . '</button>';
			} else {
				$r[5] = '';
			}
			//$total += $r[$jumlah - 2];
			$berkas = explode(",", $r[6]);

			$file = "";
			for ($i = 0; $i < count($berkas); $i++) {
				if (substr($berkas[$i], 0, 1) == " ") {
					$berkas[$i] = substr_replace($berkas[$i], "", 0, 1);
				}
				$nama_file = '<a href="' . base_url('upload/post/' . $berkas[$i]) . '" class="btn btn-sm btn-info" target="_blank">' . $berkas[$i] . '</a></br>';
				$file .= $nama_file;
			}
			$r[6] = $file;

            $r[7] = date('d-m-Y', strtotime($r[7]));
			$aksi = '<div class="dropdown">
<button class="btn btn-wrapper" data-toggle="dropdown">
 <i class="fa fa-ellipsis-v"></i>
</button>
<div class="dropdown-menu dropdown-menu-right">';

			$aksi .= anchor(
				site_url('post/detail_peserta?id=' . $r[$jumlah - 1]),
				'<i class="fa fa-eye"></i> Detail',
				'class="btn dropdown-item"  title="Detail"'
			);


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
		echo json_encode($output); //output to json format

	}

	public function detail_peserta()
	{
		$id_peserta = $this->input->get('id');

		$data['judul'] = "Detail Peserta";
		$data['page'] = 'post/detail_peserta'; //Halaman di tampilkan
		// $data['d'] = $this->post->getPeserta($id_post)->get()->result();
		$data['d'] = $this->db->get_where('post_peserta', ['id' => $id_peserta])->row_array();
		$data['id_peserta'] = $id_peserta;

		$data['submit'] = 'detail'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}

	public function pemenang_peserta()
	{
		$id_post = $this->input->post('id_post');
		$id_peserta = $this->input->post('id_peserta');
		$status = $this->input->post('status');

		if ($status == 1) {
			// 1. Set semua status = 0 dalam group yang sama
			$this->db->where('id_post', $id_post);
			$this->db->update('post_peserta', ['status' => 0]);

			// 2. Set status = 1 hanya untuk data tertentu (aktifkan)
			$this->db->where('id', $id_peserta);
			$this->db->update('post_peserta', ['status' => 1]);
		} else {
			$this->db->where('id', $id_peserta);
			$this->db->update('post_peserta', ['status' => 0]);
		}

		redirect(site_url('post/peserta/?id=' . $id_post));
	}
}
