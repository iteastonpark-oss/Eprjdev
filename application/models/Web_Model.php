<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Web_Model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
// 		$this->load->database();
	}

	public function getPost($status = "", $id_kategori = "", $limit = "9", $start = "0", $q = "")
	{
		$this->db->select('`thumb`,`judul`,`slug`,`tanggal`,`post`.`tm`,`post`.`thumb`,`post`.`id_kategori`,IFNULL(`kategori`.`nama`,"Tidak Berkategori") as kategori');
		$this->db->select('`post`.`banner`');
		$this->db->select('id_post')
			->join('kategori', 'kategori.id_kategori=post.id_kategori')
			->where(array(
				'post.hapus' => 0,
			));
		if ($status != "") {
			$this->db->where(array('status' => $status));
		}
		if ($id_kategori != "") {
			$this->db->where(array('post.id_kategori' => $id_kategori));
		}
		//$this->db->where('post.id_kategori != 1 AND post.id_kategori != 2 ');
		$this->db->where('kategori.tipe = 0');
		if ($q != "") {
			$this->db->group_start();
			$this->db->like('judul', $q);
			$this->db->or_like('slug', $q);
			$this->db->or_like('kategori.nama', $q);
			$this->db->group_end();
		}
		if ($limit != "") {
			$this->db->limit($limit, $start);
		}
		//$this->db->limit(10,0);
		$this->db->order_by('tm DESC');
		return $this->db->from('post')->get();
	}

	public function getPostDetail($id = "", $slug = "")
	{
		$this->db->select(
			'`thumb`,
			`judul`,
			`slug`,
			`tanggal`,
			`post`.`tm`,
			`post`.`body`,
			`post`.`banner`,
			`post`.`thumb`,
			`post`.`id_kategori`,
			IFNULL(`kategori`.`nama`,"Tidak Berkategori") as kategori,
			IFNULL(`kategori`.`tipe`,"0") as tipe_kategori,
			');
		$this->db->select('id_post')
			->join('kategori', 'kategori.id_kategori=post.id_kategori', 'left')
			->where(array(
				'post.hapus' => 0,
				'id_post' => $id,
				'slug' => $slug,
				'status' => 1,
			));


		return $this->db->from('post')->get();

	}

	public function getPostDetailPriview($id = "", $slug = "")
	{
		$this->db->select(
			'`thumb`,
			`judul`,
			`slug`,
			`tanggal`,
			`post`.`tm`,
			`post`.`body`,
			`post`.`banner`,
			`post`.`thumb`,
			`post`.`id_kategori`,
			IFNULL(`kategori`.`nama`,"Tidak Berkategori") as kategori,
			');
		$this->db->select('id_post')
			->join('kategori', 'kategori.id_kategori=post.id_kategori', 'left')
			->where(array(
				'post.hapus' => 0,
				'id_post' => $id,
				'slug' => $slug,
				//'status' => 1,
			));


		return $this->db->from('post')->get();

	}

	public function getPostVisit($id)
	{
		$tbl = $this->db->select(
			'COUNT(1) as `jumlah`')
			->from('post_visit')
			->where(array(
				'id_post' => $id,
			))->group_by('ip,browser')->get_compiled_select();


		$this->db->select('COUNT(jumlah) as jumlah')
			->from('(' . $tbl . ') as tbl');
		return $this->db->get();

	}

	public function getPostRecent($status = "")
	{
		$this->db->select(
			'`thumb`,
			`judul`,
			`slug`,
			`tanggal`,
			`post`.`tm`,
			`post`.`thumb`,
			IFNULL(`kategori`.`nama`,"Tidak Berkategori") as kategori,
			');
		$this->db->select('`post`.`banner`');
		$this->db->select('id_post')
			->join('kategori', 'kategori.id_kategori=post.id_kategori', 'left')
			->where(array(
				'post.hapus' => 0,
			));
		if ($status != "") {
			$this->db->where(array('status' => $status));
		}

		$this->db->limit(5, 0)->order_by('tm DESC');

		//$this->db->limit(10,0);
		return $this->db->from('post')->get();

	}


	/**
	 *
	 * Rekrutmen
	 */

	public function getPostRekrutmen($status = "", $id_kategori = "", $limit = "9", $start = "0", $q = "")
	{
		$this->db->select('`thumb`,`judul`,`slug`,`tanggal`,`post`.`tm`,`post`.`thumb`,`post`.`id_kategori`,IFNULL(`kategori`.`nama`,"Tidak Berkategori") as kategori');
		$this->db->select('`post`.`banner`');
		$this->db->select('id_post')
			->join('kategori', 'kategori.id_kategori=post.id_kategori')
			->where(array(
				'post.hapus' => 0,
			));
		if ($status != "") {
			$this->db->where(array('status' => $status));
		}
		if ($id_kategori != "") {
			$this->db->where(array('post.id_kategori' => $id_kategori));
		}
		$this->db->where('kategori.tipe', 2);
		if ($q != "") {
			$this->db->group_start();
			$this->db->like('judul', $q);
			$this->db->or_like('slug', $q);
			$this->db->or_like('kategori.nama', $q);
			$this->db->group_end();
		}
		if ($limit != "") {
			$this->db->limit($limit, $start);
		}
		//$this->db->limit(10,0);
		$this->db->order_by('tm DESC');
		return $this->db->from('post')->get();
	}

}
