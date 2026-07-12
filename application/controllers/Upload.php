<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/15/2016
 * Time: 9:13 AM
 */
class Upload extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->apl = new Apl();
		$this->load->helper(array('url', 'download'));

	}

	/*

	function post($name = "")
	{
		$name = urldecode($name);
		$parts = explode(".", $name);
		$extension = end($parts);
		$name = str_replace(".pdf", "", $name);
		$path = 'upload/post/' . $name . ".pdf";
		if (is_file($path)) {
			if ($extension == '.pdf') {
				$data['pdf_url'] = base_url('uploads/' . $name);
				echo "aaa";
				die();
				$this->load->view('pdf_flipbook', $data);
			} else {
				$this->load->helper('file');
				$mime = get_mime_by_extension($path);
				header('Pragma: public');
				header('Expires: 0');
				header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
				header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
				header('Cache-Control: private', false);
				header('Content-Type: ' . $mime);
				header('Content-Disposition: inline; filename="' . basename($name) . '"');
				header('Content-Transfer-Encoding: binary');
				header('Content-Length: ' . filesize($path));
				header('Connection: close');
				readfile($path);
			}
		} else {
			echo "tidak ada file";
		}

	}
	*/
	function pdf_flipbook($name = "")
	{
		$data['pdf_url'] = base_url('upload/post/' . $name);
		$this->load->view('pdf_flipbook', $data);

	}


}

?>
