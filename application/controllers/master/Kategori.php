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

class Kategori extends CI_Controller
{
	var $table = 'kategori'; //Nama Database
	var $table_join = array(); //Inner Join

	var $primary = 'id_kategori'; //Primary Key ID
	var $order = array('id_kategori' => 'asc'); //ORder Default
	var $column = array(
		'0 as No',
		'`nama` as `Kategori`',
		'id_kategori as Action'); // Nama Field yang akan di select  table
	var $column_order = array(
		null,
		'nama',
		null,
	);
	var $column_search = array('nama');
	var $where = array('hapus' => 0);
	var $group = '';

	var $modul = "master-kategori";

	/**
	 * Akhir
	 */


	public function __construct()
	{
		parent::__construct();
		$this->load->model('Crud_Model', 'crud_model');
		$this->crud_model = new Crud_Model();
		$this->apl = new Apl();
		$this->tombol = new Tombol();
	}

	public function index()
	{
		$data['field'] = $this->crud_model->get_datatables()->list_fields(); //Nama Coloum Tabel
		$data['tombol_view'] = $this->apl->anchor(
			$this->tombol->get_tambah_js("add_data()"),
			'tambah_' . $this->modul, $this->modul);

		$data['judul'] = 'Kategori';
		$data['form'] = 'form_kategori'; //Halaman di tampilkan
		$data['page'] = 'master_data/view'; //Halaman di tampilkan
		$this->load->view('admin', $data);
	}


	public function ajax_list()
	{
		$list = $this->crud_model->get_datatables();
		$data_array = array();
		$no = isset($_POST['start']) ? $_POST['start'] : '0';
		$jumlah = count($this->column);
		foreach ($list->result_array() as $data) {
			$no++;
			$r = array_values($data);
			$r[0] = $no;
			$r[$jumlah - 1] = '<div class="btn-group btn-group-xs">'
				. $this->apl->anchor(
					$this->tombol->get_edit_js("edit_data('" . $r[$jumlah - 1] . "')"),
					'edit_' . $this->modul, $this->modul)
				. $this->apl->anchor(
					$this->tombol->get_hapus_js("delete_data('" . $r[$jumlah - 1] . "')"),
					'edit_' . $this->modul, $this->modul)

				. '</div>';

			$data_array[] = $r;
		}
		$output = array(
			"draw" => isset($_POST['draw']) ? $_POST['draw'] : '',
			"recordsTotal" => $this->crud_model->count_all(),
			"recordsFiltered" => $this->crud_model->count_filtered(),
			"data" => $data_array,
		);
		echo json_encode($output);//output to json format

	}


	public function ajax_add()
	{
		$urut = $this->apl->urut($this->table, $this->primary);
		$data = array(
			$this->primary => $urut,
			'nama' => $this->input->post('nama'),
			'id_admin' => $this->session->id_admin,
		);

		$this->apl->log("Tambah",
			'',
			json_encode($data),
			$this->table,
			$urut);
		$this->crud_model->save($data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_edit($id)
	{
		$data = $this->crud_model->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_update()
	{
		$data = array(

			'nama' => $this->input->post('nama'),
			'id_admin' => $this->session->id_admin,
		);
		$this->apl->log("Edit",
			json_encode($this->apl->getSelectedData($this->table, array($this->primary => $this->input->post($this->primary)))->row()),
			json_encode($data),
			$this->table,
			$this->input->post($this->primary));
		$this->crud_model->update(array($this->primary => $this->input->post($this->primary)), $data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete($id)
	{
		$data = array(
			'hapus' => '1',

		);
		$this->apl->log("Hapus",
			json_encode($this->apl->getSelectedData($this->table, array($this->primary => $id))->row()),
			json_encode($data),
			$this->table, $id);
		$this->crud_model->update(array($this->primary => $id), $data);
		echo json_encode(array("status" => TRUE));
	}

}

?>
