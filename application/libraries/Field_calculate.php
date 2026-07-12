<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 8/26/2015
 * Time: 10:53 PM
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Field_calculate
{
	const PATTERN = '/(?:\-?\d+(?:\.?\d+)?[\+\-\*\/])+\-?\d+(?:\.?\d+)?/';

	const PARENTHESIS_DEPTH = 10;
	var $db = NULL;

	function __construct()
	{
		$CI =& get_instance();
		$this->db = $CI->load->database('default', TRUE);
	}

	public function calculate($input)
	{
		$input = str_replace(' ', '', $input);
		if (strpos($input, '+') != null || strpos($input, '-') != null || strpos($input, '/') != null || strpos($input, '*') != null) {
			//  Remove white spaces and invalid math chars
			$input = str_replace(',', '.', $input);
			$input = preg_replace('[^0-9\.\+\-\*\/\(\)]', '', $input);

			//  Calculate each of the parenthesis from the top
			$i = 0;
			while (strpos($input, '(') || strpos($input, ')')) {
				$input = preg_replace_callback('/\(([^\(\)]+)\)/', 'self::callback', $input);
				$i++;
				if ($i > self::PARENTHESIS_DEPTH) {
					break;
				}
			}

			//  Calculate the result
			if (preg_match(self::PATTERN, $input, $match)) {
				return $this->compute($match[0]);
			}

			return 0;
		}

		return $input;
	}

	private function compute($input)
	{
//        $compute = create_function('', 'return '.$input.';');
		$compute = eval('return ' . $input . ';');
		return 0 + $compute;
	}

	private function callback($input)
	{
		if (is_numeric($input[1])) {
			return $input[1];
		} elseif (preg_match(self::PATTERN, $input[1], $match)) {
			return $this->compute($match[0]);
		}

		return 0;
	}


	public function getSelectedData($table, $data, $order = '')
	{
		if ($order != '') {
			$this->db->order_by($order);
		}
		return $this->db->get_where($table, $data);
	}

	public function kode_rumus($id_pjp,$id_upah)
	{

		$u = $this->getSelectedData("db_upah", array('id_upah' => $id_upah))->row();
		/*
		$rumus=$this->db->select('db_upah.kode_rumus,pjp_upah_master.jumlah')->from('db_upah')
		->join('pjp_upah_master','pjp_upah_master.id_upah=db_upah.id_upah')
		->where(array('id_pjp'=>$id_pjp,'pjp_upah_master.hapus'=>0))->get()->result();
		*/
		$rumus=$this->db->select('pjp_upah_master.kode_rumus,pjp_upah_master.jumlah')->from('db_upah')
		->join('pjp_upah_master','pjp_upah_master.id_upah=db_upah.id_upah')
		->where(array('id_pjp'=>$id_pjp,'pjp_upah_master.hapus'=>0))->get()->result();
		
		//$rumus = $this->getSelectedData("pjp_upah_master", array('id_pjp' => 1))->result();
		$kode_rumus = array();
		$nilai_rumus = array();
		$rum = array();
		foreach ($rumus as $r) {
			//$rum[$r->kode_rumus] = $r->jumlah;
			$kode_rumus[] = $r->kode_rumus;
			$nilai = $r->jumlah;
			$nilai_rumus[] = $nilai;

		}

		/*
		print_r($kode_rumus);
		echo "<br>";
		echo "<br>";
		print_r($nilai_rumus);
		die();
		*/
		
		$rumus = str_replace("=", "", $u->nilai);
		$rumus = str_replace($kode_rumus, $nilai_rumus, $rumus);
		$nilai = $this->calculate($rumus);
		return $nilai;
	}
	public function kode_rumus_generate($id_pjp,$id_upah)
	{

		$u = $this->getSelectedData("db_upah", array('id_upah' => $id_upah))->row();
		$rumus=$this->db->select('db_upah.kode_rumus,pjp_upah_master.jumlah')->from('db_upah')
		->join('pjp_upah_master','pjp_upah_master.id_upah=db_upah.id_upah')
		->where(array('id_pjp'=>$id_pjp,'pjp_upah_master.hapus'=>0))->get()->result();
		//$rumus = $this->getSelectedData("pjp_upah_master", array('id_pjp' => 1))->result();
		$kode_rumus = array();
		$nilai_rumus = array();
		$rum = array();
		foreach ($rumus as $r) {
			//$rum[$r->kode_rumus] = $r->jumlah;
			$kode_rumus[] = $r->kode_rumus;
			$nilai = $r->jumlah;
			$nilai_rumus[] = $nilai;

		}

		/*
		print_r($kode_rumus);
		echo "<br>";
		echo "<br>";
		print_r($nilai_rumus);
		die();
		*/
		
		$rumus = str_replace("=", "", $u->nilai);
		$rumus = str_replace($kode_rumus, $nilai_rumus, $rumus);
		$nilai = $this->calculate($rumus);
		return $nilai;
	}
	public function kode_rumus2($id_upah = '1')
	{
		//$u = $this->getSelectedData("db_upah", array('id_upah' => $id_upah))->row();
		$r=$this->db->select('db_upah.kode_rumus,db_upah.nilai,pjp_upah_master.jumlah')->from('db_upah')
		->join('pjp_upah_master','pjp_upah_master.id_upah=db_upah.id_upah')
		->where(array('id_pjp'=>$id_pjp,'db_upah.id_upah'=>$id_upah,'pjp_upah_master.hapus'=>0))->get()->row();
		//die();
		//$rumus = $this->getSelectedData("pjp_upah_master", array('id_pjp' => 1))->result();
		
		$rumus = str_replace("=", "", $r->nilai);
		$rumus = str_replace($r->kode_rumus, $r->jumlah, $rumus);
		$nilai = $this->calculate($rumus);
		return $nilai;
	}
}
