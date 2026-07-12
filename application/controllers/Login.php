<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/15/2016
 * Time: 9:13 AM
 */
class Login extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Login_Model', 'login_model');
		$this->login_model = new Login_Model();
		$this->apl = new Apl();
	}


	function login_act()
	{

		$db2 = $this->load->database('default', TRUE);
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$where = "hapus=0 and (username =" . $this->db->escape($username)
			. " || email=" . $this->db->escape($username) . ") 
		AND password='" . $this->apl->password($password) . "'";

		//$cek = $this->apl->getSelectedData("admin", $where)->num_rows();
		$cek = $db2->get_where("admin", $where)->num_rows();
		if ($cek > 0) {
			//$data = $this->apl->getSelectedData("admin", $where)->row();
			$data = $db2->get_where("admin", $where)->row();
			$data_session = array(
				'id_admin' => $data->id_admin,
				'username' => $data->username,
				'email' => $data->email,
				'nama' => $data->nama_admin,
				'level' => $data->level,
				'login' => 'login',
				'tipe' => 'admin',
			);


			$this->session->set_userdata($data_session);
			if ($this->apl->administrator()) {
				foreach ($this->apl->getAllData("admin_menu")->result() as $menu_akses) {
					$_SESSION['menu'][$menu_akses->id] = $menu_akses->site_url;
				}
				foreach ($this->apl->getAllData("admin_tombol")->result() as $tombol_akses) {
					$_SESSION['tombol'][$tombol_akses->id] = $tombol_akses->kode;
				}
			} else {

				unset($_SESSION['menu']);
				unset($_SESSION['tombol']);
				foreach ($this->login_model->akses_menu($data->id_admin)->result() as $menu_akses) {
					$_SESSION['menu'][$menu_akses->id] = $menu_akses->site_url;
				}
				foreach ($this->login_model->akses_tombol($data->id_admin)->result() as $tombol_akses) {
					$_SESSION['tombol'][$tombol_akses->id] = $tombol_akses->kode;
				}
			}

			$this->apl->log("LOGIN", json_encode($data), "");
			$this->pesan->pesan_success("Signed in successfully");
		} else {
			$this->pesan->pesan_warning("Login Failed");
			redirect($_SERVER['HTTP_REFERER']);
		}
		//die();
		redirect($_SERVER['HTTP_REFERER']);
	}


	function logout()
	{
		$data_session = array(
			'id_admin',
			'username',
			'email',
			'nama',
			'level',
			'status',
			'tipe',
			'login',

			'menu',
			'tombol',

			'nama_bms',
			'alamat_bms',
			'kota_bms',

		);

		$this->apl->log("User " . $this->session->userdata('email') . " Berhasil Keluar", "", json_encode($data_session), "");
		$this->session->unset_userdata($data_session);
		$this->session->unset_userdata('menu');
		$this->session->unset_userdata('tombol');
		$this->session->sess_destroy();
		$this->load->library('session');
		$this->pesan->pesan_info('Successfully logged out

');
		redirect('');
	}

	function logout_apps()
	{
		$data_session = array(
			'id_admin',
			'username',
			'email',
			'nama',
			'level',
			'status',
			'tipe',
			'login',

			'menu',
			'tombol',

			'nama_bms',
			'alamat_bms',
			'kota_bms',
		);

		$this->apl->log("User " . $this->session->userdata('email') . " Berhasil Keluar", "", json_encode($data_session), "");
		$this->session->unset_userdata($data_session);
		$this->session->unset_userdata('menu');
		$this->session->unset_userdata('tombol');
		$this->load->library('session');
		$this->pesan->pesan_info('Successfully logged out

');
		redirect('apps');
	}
}
