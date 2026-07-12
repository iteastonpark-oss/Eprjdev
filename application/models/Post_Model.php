<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Post_Model extends CI_Model
{
	var $db2;

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db2 = $this->load->database('database_kedua', TRUE);
	}

	public function getPost($status = "", $id_kategori = "")
	{
		$this->db->select('0 as No,`judul`,`slug`,`tanggal`,IF(`status`=0,"Draf","Release") as status,IFNULL(`kategori`.`nama`,0) as kategori');
		$this->db->select('id_post as Action')
			->join('kategori', 'kategori.id_kategori=post.id_kategori')
			->where(array(
				'post.hapus' => 0,
			));
		if ($status != "") {
			$this->db->where(array('status', $status));
		}
		if ($id_kategori != "") {
			$this->db->where(array('post.id_kategori' => $id_kategori));
		}
		return $this->db->from('post');
	}

	public function getPeserta($id_post)
	{
		$this->db->select('0 as No,perusahaan,nib,kbli,body,IF(`status`=1,"Pemenang","0") as status,tm')
			->select('GROUP_CONCAT(
			penawaran_file,","
			,nib_file,","
			,npwp_file,","
			,kerjasama_file,","
			,kbli_file,","
			,profil_file) as berkas')
			->select('id as actions')
			->where(array(
				'post_peserta.id_post' => $id_post,
				'post_peserta.hapus' => 0,
			));

		return $this->db->from('post_peserta')->group_by('id');
	}


	public function getRekrutmen($status = "")
	{
		$this->db->select('0 as No,`judul`,`tanggal`,IF(`status`=0,"Draf","Release") as status,IF(`kategori`=1,"LowonganKerja","Tendor Vendor") as kategori');
		$this->db->select('id_tender as Action');
		if ($status != "") {
			$this->db->where(array('status', $status));
		}
		return $this->db->from('tender')->where(array('tender.hapus' => 0));
	}

	public function getPage()
	{
		$this->db->select('0 as No,`nama`,`link`');
		$this->db->select('id_page as Action');
		return $this->db->from('page');
	}

	function update_peserta($where, $data)
	{
		$this->db->update('post_peserta', $data, $where);
		return $this->db->affected_rows();
	}
}
