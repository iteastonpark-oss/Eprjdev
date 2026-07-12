<!DOCTYPE html>
<html lang="en">


<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
$this->session->theme = '/';
$theme = $this->session->theme;

$this->load->view($theme . 'web/header');
?>
<body class="body">

<div itemprop="image" itemscope="itemscope" itemtype="http://schema.org/ImageObject">
	<meta content="https://eprjatinangor.com/assets/img/logo_epr_easton.png" itemprop="url"/>
</div>


<?php
$this->load->view($theme . '/' . $page);

$ip = $_SERVER['REMOTE_ADDR'];
$browser = $_SERVER['HTTP_USER_AGENT'];
$sumber = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : '';
//$url = site_url();
$url = "";
$jumlah_segment = $this->uri->total_segments();
for ($i = 1; $i <= $jumlah_segment; $i++) {
	$url .= ($i == $jumlah_segment) ? $this->uri->segment($i) : $this->uri->segment($i) . "/";
}
$qs = $_SERVER['QUERY_STRING'];
$insert = array(
		'ip' => $ip,
		'browser' => $browser,
		'page' => $url,
		'qs' => $qs,
		'sumber' => $sumber,
	//'id_admin' => $this->session->id_admin,

);
$slug = $this->uri->segment(3);
if ($slug != "") {
	if (!$this->session->login) {
		$id_post = $this->apl->get_nilai_pilih("post", "id_post", array('slug' => $slug));
		$insert = array_merge($insert, array('id_post' => $id_post));
	}

}
$this->apl->insertData('post_visit', $insert);

?>
</body>
<?php
$this->load->view($theme . '/web/footer');
?>

</html>
