<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */
?>
<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Identitas_Model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}


	public function get($nama="judul")
	{
		return $this->db->get_where("config", array('nama' => $nama))->row()->value;
	}


}

?>
