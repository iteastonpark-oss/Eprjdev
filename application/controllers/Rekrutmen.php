<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Rekrutmen extends CI_Controller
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
		$data['page'] = 'page/rekrutmen'; //Halaman di tampilkan
		$data['kategori'] = $this->apl->getSelectedData("kategori", array('hapus' => 0, 'tipe' => 2))->result();
		$page = (isset($_GET['page'])) ? $_GET['page'] : 0;
		$q = (isset($_GET['q'])) ? $_GET['q'] : '';
		$data['halaman'] = ($page == 0) ? '1' : $page;
		$limit = 6;
		$start = ($page > 1) ? ($page * $limit) - $limit : 0;

		$total = $this->web->getPostRekrutmen("1", "", "", "", $q)->num_rows();
		$data['pages'] = ceil($total / $limit);
		$data['post'] = $this->web->getPostRekrutmen("1", "", $limit, $start, $q)->result();
		$this->load->view('web', $data);
	}

	public function category($kat = "0")
	{
		$data['page'] = 'page/rekrutmen'; //Halaman di tampilkan
		$data['kategori'] = $this->apl->getSelectedData("kategori", array('hapus' => 0, 'tipe' => 2))->result();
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
		$data['page'] = 'page/rekrutmen-details'; //Halaman di tampilkan
		$data['kategori'] = $this->apl->getSelectedData("kategori", array('hapus' => 0, 'tipe' => 2))->result();
		$data['post'] = $this->web->getPostDetail($id, $slug)->row();
		$data['recent'] = $this->web->getPostRecent("1")->result();
		$data['visit'] = $this->web->getPostVisit($id)->row()->jumlah;
		$data['slug'] = $slug;
		$data['pemenang'] = $this->db->get_where('post_peserta', ['id_post' => $id, 'status' => 1])->result();
		$tipe_kategori = $data['post']->tipe_kategori;
		$this->load->view('web', $data);
	}

	public function submit($slug = "")
	{

		$data['submit'] = 'tambah';
		$id = $this->input->get('id');
		$data['page'] = 'page/rekrutmen-form'; //Halaman di tampilkan
		$data['post'] = $this->web->getPostDetail($id, $slug)->row();
		$this->load->view('page/rekrutmen-form', $data);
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

	public function actions()
	{

		$submit = $this->input->post('submit');
		$id_post = $this->input->post('id_post');
		$data = array(
			'body' => $this->input->post('body'),
			'perusahaan' => $this->input->post('perusahaan'),
			'no_telp' => $this->input->post('no_telp'),
			'pic' => $this->input->post('pic'),
			'alamat' => $this->input->post('alamat'),
			'id_post' => $this->input->post('id_post'),
		);
		/**
		 * Jika Edit Data
		 */

		if (isset($_FILES["kerjasama_file"]) && !empty($_FILES["kerjasama_file"]["name"])) { {
				$tempName = $_FILES['kerjasama_file']['tmp_name'];
				$fileName = $_FILES['kerjasama_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('kerjasama_file' => $fileName));
			}
		}

		if (isset($_FILES["ktp_file"]) && !empty($_FILES["ktp_file"]["name"])) { {
				$tempName = $_FILES['ktp_file']['tmp_name'];
				$fileName = $_FILES['ktp_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('ktp_file' => $fileName));
			}
		}
		if (isset($_FILES["npwp_file"]) && !empty($_FILES["npwp_file"]["name"])) { {
				$tempName = $_FILES['npwp_file']['tmp_name'];
				$fileName = $_FILES['npwp_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('npwp_file' => $fileName));
			}
		}
		if (isset($_FILES["penawaran_file"]) && !empty($_FILES["penawaran_file"]["name"])) { {
				$tempName = $_FILES['penawaran_file']['tmp_name'];
				$fileName = $_FILES['penawaran_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('penawaran_file' => $fileName));
			}
		}

		if (isset($_FILES["kbli_file"]) && !empty($_FILES["kbli_file"]["name"])) { {
				$tempName = $_FILES['kbli_file']['tmp_name'];
				$fileName = $_FILES['kbli_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('kbli_file' => $fileName));
			}
		}

		if (isset($_FILES["profil_file"]) && !empty($_FILES["profil_file"]["name"])) { {
				$tempName = $_FILES['profil_file']['tmp_name'];
				$fileName = $_FILES['profil_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('profil_file' => $fileName));
			}
		}
		if (isset($_FILES["nib_file"]) && !empty($_FILES["nib_file"]["name"])) { {
				$tempName = $_FILES['nib_file']['tmp_name'];
				$fileName = $_FILES['nib_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('nib_file' => $fileName));
			}
		}
		
		if (isset($_FILES["akte_file"]) && !empty($_FILES["akte_file"]["name"])) { {
				$tempName = $_FILES['akte_file']['tmp_name'];
				$fileName = $_FILES['akte_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('akte_file' => $fileName));
			}
		}
		
		if (isset($_FILES["npwp_pimpinan_file"]) && !empty($_FILES["npwp_pimpinan_file"]["name"])) { {
				$tempName = $_FILES['npwp_pimpinan_file']['tmp_name'];
				$fileName = $_FILES['npwp_pimpinan_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('npwp_pimpinan_file' => $fileName));
			}
		}
		
		if (isset($_FILES["sbu_file"]) && !empty($_FILES["sbu_file"]["name"])) { {
				$tempName = $_FILES['sbu_file']['tmp_name'];
				$fileName = $_FILES['sbu_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('sbu_file' => $fileName));
			}
		}
		
		if (isset($_FILES["skk_file"]) && !empty($_FILES["skk_file"]["name"])) { {
				$tempName = $_FILES['skk_file']['tmp_name'];
				$fileName = $_FILES['skk_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('skk_file' => $fileName));
			}
		}
		
		if (isset($_FILES["distributor_file"]) && !empty($_FILES["distributor_file"]["name"])) { {
				$tempName = $_FILES['distributor_file']['tmp_name'];
				$fileName = $_FILES['distributor_file']['name'];
				$fileName = $this->upload_model->fileName($fileName);
				$targetFile = $this->upload_model->targetFile($tempName, $fileName, "post");
				$this->upload_model->upload_resize($targetFile);
				$data = array_merge($data, array('distributor_file' => $fileName));
			}
		}



		$this->apl->insertData("post_peserta", $data);
		$this->pesan->pesan_success("Berhasil");
		redirect(site_url('rekrutmen'));
	}

	public function get_data_pemenang()
	{
		$id_post = $this->input->post('id');

		$data['item'] = $this->db->get_where('post_peserta', ['id_post' => $id_post, 'status' => 1])->row_array();

		$this->load->view('page/modal_pemenang', $data);
	}
}
