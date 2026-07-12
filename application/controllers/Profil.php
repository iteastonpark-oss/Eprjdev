<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */
?>

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends CI_Controller
{
	/**
	 * @var string
	 * Isis Atribut Tabel, Query, Field yang di tampilkan
	 */
	var $table = 'admin'; //Nama Database
	var $primary = 'id_admin'; //Primary Key ID
	var $modul = 'profil'; //Primary Key ID

	/**
	 * Akhir
	 */

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Crud_Model', 'crud_model');
		$this->crud_model = new Crud_Model();
		$this->apl = new Apl();
		$this->pesan = new Pesan();

	}


	public function index()
	{
		$data['judul'] = 'Edit Profil';
		if ($this->input->get('id')) {
			$id = $this->input->get('id');
		} else {
			$id = $this->session->id_admin;

		}
		$text = "SELECT * FROM admin WHERE id_admin='$id'";
		$data2 = $this->apl->manualQuery($text);
		foreach ($data2->result() as $db) {
			$data['id_admin'] = $db->id_admin;
			$data['nama_admin'] = $db->nama_admin;
			$data['username'] = $db->username;
			$data['email'] = $db->email;
			$data['password'] = $db->password;
			$data['level'] = $db->level;
			$data['foto'] = $db->foto;
		}

		$data['form'] = 'form_profil'; //Halaman di tampilkan
		$data['page'] = 'profil/form_profil'; //Halaman di tampilkan
		$this->load->view('home', $data);
	}

	public function ajax_get_profil($id)
	{
		$text = "SELECT * FROM admin WHERE id_admin='$id'";
		$data2 = $this->apl->manualQuery($text)->row_array();
		$output['data']['profil'] = $data2;

		echo json_encode($output);
	}


	public function edit_profil()
	{
		$id = $this->input->get('id');
		$db = $this->apl->manualQuery("SELECT * FROM admin WHERE id_admin=" . $id)->row();
		$data['id_admin'] = $db->id_admin;
		$data['nama_admin'] = $db->nama_admin;
		$data['username'] = $db->username;
		$data['password'] = $db->password;
		$this->load->view('profil/edit_profil', $data);
	}

	public function password_profil()
	{
		$id = $this->input->get('id');
		$db = $this->apl->manualQuery("SELECT * FROM admin WHERE id_admin=" . $id)->row();
		$data['id_admin'] = $db->id_admin;
		$data['password'] = $db->password;
		$this->load->view('profil/password_profil', $data);
	}

	public function ajax_edit_profil()
	{
		$id = $this->input->post($this->primary);
		$data = array(
			'username' => $this->input->post('username'),
		);
		$this->apl->log("Update Username Profil",
			json_encode($this->apl->getSelectedData($this->table,
				array($this->primary => $this->input->post($this->primary)))->row()),
			json_encode($data),
			$this->table,
			$id);
		$this->crud_model->update(array($this->primary => $id), $data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_password_profil()
	{
		$id = $this->input->post($this->primary);

		if ($this->input->post('password1') != $this->input->post('password2')) {
			$this->pesan->pesan_warning("Passwords are not the same");
		} else {

			$data = array(
				'password' => $this->apl->password($this->input->post('password1')),
			);
			$this->apl->log("Update Password Profil",
				json_encode($this->apl->getSelectedData($this->table,
					array($this->primary => $this->input->post($this->primary)))->row()),
				json_encode($data),
				$this->table,
				$id);
			$this->crud_model->update(array($this->primary => $id), $data);
		}
		echo json_encode(array("status" => TRUE));
	}


	public function action_foto()
	{
		if (isset($_FILES["foto"]) && !empty($_FILES["foto"]["name"])) {
			$tempName = $_FILES['foto']['tmp_name'];
			$fileName = $_FILES['foto']['name'];
			$fileName = $this->upload_model->fileName($fileName);
			$targetFile = $this->upload_model->targetFile($tempName, $fileName, "profil");
			$this->upload_model->upload_resize($targetFile);
			$data = array('foto' => $fileName,);
		}
		//print_r($data);
		$this->apl->updateData("admin", $data, array('id_admin' => $this->input->post('id_admin')));
		redirect($_SERVER['HTTP_REFERER']);

	}

}

?>
