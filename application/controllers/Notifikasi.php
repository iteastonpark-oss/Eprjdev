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

class Notifikasi extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Login_Model', 'login_model');
		$this->apl = new Apl();
		$this->pesan = new Pesan();
		$this->login_model = new Login_Model();
		$this->home_model = new Home_Model();
	}

	public function index()
	{


		$data['field'] = $this->home_model->getNotifikasi()->get()->list_fields();
		$data['page'] = 'notifikasi/view'; //Halaman di tampilkan
		$data['judul'] = 'Data Notifikasi';
		$this->load->view('home_tanpa_akses', $data);
	}

	public function ajax_list()
	{


		$column_search = array(
			'`koleksi`.`nama`',
			'`notifikasi`.`tipe`',
			'`notifikasi`.`tm`',
			'`notifikasi`.`baca`',
		);
		$column_order = array(null,
			null, '`koleksi`.`nama`',
			'`notifikasi`.`tipe`',
			'`notifikasi`.`tm`',
			'`notifikasi`.`baca`',
			null,
		);

		$list = $this->crud_model->get_data(
			$this->home_model->getNotifikasi(), $column_search, $column_order);
		$record_total = $this->crud_model->get_jumlah(
			$this->home_model->getNotifikasi());
		$record_filter = $this->crud_model->get_jumlah_filter(
			$this->home_model->getNotifikasi(), $column_search, $column_order);


		$no = isset($_POST['start']) ? $_POST['start'] : '0';
		$jumlah = $list->num_fields();
		$data_array = array();

		$sisa = 0;
		foreach ($list->result_array() as $data) {
			$no++;
			$r = array_values($data);
			$r[0] = $no;
			$r[1] = $this->upload_model->tampil_gambar_modal($r[1], "", "koleksi",
				'width="40px" height="40px"');

			$r[5] = ($r[5] == '0')
				? '<span class="btn btn-sm btn-warning"> Belum dibaca</span>'
				: '<span class="btn btn-sm btn-success"> Terbaca</span>';
			$aksi = anchor('#modal_form'
				, '<i class="fa fa-search"></i> Lihat'
				, 'data-id="' . $r[$jumlah - 1] . '" data-toggle="modal"
                           class="notif btn btn-success btn-info btn-sm"  title="Lihat"');
			$r[$jumlah - 1] = $aksi;
			$data_array[] = $r;

		}
		$output = array(
			"draw" => isset($_POST['draw']) ? $_POST['draw'] : '',
			"recordsTotal" => $record_total,
			"recordsFiltered" => $record_filter,
			"data" => $data_array,
		);
		header('Content-Type: application/json; charset=utf-8');
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET,POST');
		echo json_encode($output);//output to json format

	}


	public function lihat($id)
	{
		$not = $this->apl->getSelectedData("notifikasi", array('id' => $id))->row();
		$this->apl->updateData("notifikasi", array('baca' => 1), array('id' => $id));
		if ($not->tipe == 'konservasi') {
			$data['d'] = $this->apl->getSelectedData("konservasi", array('id_konservasi' => $not->id_tipe))->row();
			$data['k'] = $this->apl->getSelectedData("koleksi", array('id_koleksi' => $data['d']->id_koleksi))->row();
			$this->load->view('admin/konservasi/lihat', $data);
		} else {
			$data['d'] = $this->apl->getSelectedData("observasi", array('id_observasi' => $not->id_tipe))->row();
			$data['k'] = $this->apl->getSelectedData("koleksi", array('id_koleksi' => $data['d']->id_koleksi))->row();
			$this->load->view('admin/observasi/lihat', $data);

		}
	}

	public function pesan()
	{
		echo $this->pesan->pesan_tampil();
		$this->session->psn = '';

	}

	public function notifikasi_nav()
	{
		//$data['notif'] = $this->login_model->view_menu_notifikasi();
		//$this->load->view('layout/notifikasi_nav');
	}
}

?>
