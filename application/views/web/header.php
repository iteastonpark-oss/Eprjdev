<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:58 PM
 */
?>

<head>
	<title><?= $this->identitas->get("judul"); ?></title>

	<meta charset="utf-8"/>
	<meta content="width=device-width, initial-scale=1.0" name="viewport"/>

	<meta content="Apartemen di daerah Jatinangor sangat strategis bertempat di daerah pusat pendidikan" name="description"/>
	<meta content="Apartement Easton Park Residence Jatinangor" name="keywords"/>
	<meta property="og:title"
      content="<?= html_escape(mb_strimwidth(
          $post->judul ?? $this->identitas->get('judul') ?? '',
          0, 70, ''
      )) ?>" />
      <?php
$og_image =
    !empty($post->banner)
        ? $this->upload_model->link($post->banner, 'post')
        : base_url('assets/img/logo_epr_easton.png');

if ($og_image):
?>
<meta property="og:image" content="<?= $og_image ?>" />
<?php endif; ?>
      
     <meta property="og:url" content="<?php echo current_url(); ?>" />
<meta property="og:type" content="article" />


	<!-- Favicons -->

	<!--
	<link href="<?php echo base_url('assets/web/assets/img/favicon.png') ?>" rel="icon"/>
	<link href="<?php echo base_url('assets/web/assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon"/>
	-->
	<link rel="manifest" href="<?php echo base_url('manifest.json') ?>"/>
	<link rel="shortcut icon" href="<?php echo base_url('assets/icons/icon.png') ?>" type="image/png">
	<link rel="apple-touch-icon" href="<?php echo base_url('assets/icons/icon-192.png') ?>" type="image/png">

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Poppins:300,400,500,700"
		  rel="stylesheet"/>

	<!-- Vendor CSS Files -->
	<link href="<?php echo base_url('assets/web/assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet"/>
	<link href="<?php echo base_url('assets/web/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>"
		  rel="stylesheet"/>
	<link href="<?php echo base_url('assets/web/assets/vendor/aos/aos.css') ?>" rel="stylesheet"/>
	<link href="<?php echo base_url('assets/web/assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet"/>
	<link href="<?php echo base_url('assets/web/assets/vendor/swiper/swiper-bundle.min.css') ?>" rel="stylesheet"/>
	<link href="<?php echo base_url('assets/argon/vendor/@fortawesome/fontawesome-free/css/all.min.css'); ?>"
		  rel="stylesheet">

	<!-- Template Main CSS File -->
	<link href="<?php echo base_url('assets/web/assets/css/main.css') ?>" rel="stylesheet"/>

	<!-- =======================================================
  * Template Name: Regna - v4.7.0
  * Template URL: https://bootstrapmade.com/regna-bootstrap-onepage-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  <style>
body {
  font-family: Inter, system-ui, sans-serif;
  background: #f6f8f5;
  margin: 0;
}

.schedule {
  max-width: 900px;
  margin: auto;
  text-align: center;
}

.tabs {
  display: flex;
  gap: 12px;
  margin-bottom: 24px;
  flex-wrap: wrap;
  justify-content: center;
}

.tabs button {
  padding: 10px 18px;
  border-radius: 999px;
  border: none;
  background: #e6eee6;
  cursor: pointer;
  font-weight: 600;
}

.tabs button.active {
  background: #f4a261;
  color: white;
}

.event {
  background: white;
  border-radius: 16px;
  padding: 16px;
  margin-bottom: 16px;
  box-shadow: 0 6px 18px rgba(0,0,0,.08);
}

.event-card {
  display: flex;
  gap: 16px;
  padding: 18px;
  border-radius: 20px;
  margin-bottom: 20px;
  background: linear-gradient(135deg, #ffffff, #f4f7f2);
  box-shadow:
    0 10px 25px rgba(0,0,0,0.08),
    inset 0 1px 0 rgba(255,255,255,0.6);
  transition: transform .2s ease, box-shadow .2s ease;
}

.event-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 14px 32px rgba(0,0,0,0.12);
}

.event-date {
  min-width: 72px;
  background: #eef3ee;
  border-radius: 16px;
  text-align: center;
  padding: 10px 8px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.event-content {
  flex: 1;
  text-align: left;
}

.event-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
}

.event-header h3 {
  margin: 0;
  font-size: 16px;
}

.event-time {
  font-size: 14px;
  font-weight: 600;
  margin: 4px 0;
}

.event-desc {
  font-size: 14px;
  color: #555;
}

.event-card.done {
  opacity: .75;
}

.event-card.today {
  border-left: 6px solid #4caf50;
}

.event-list {
  max-height: 420px;
  overflow-y: auto;
  padding-right: 6px;
}


.date-day {
  font-size: 24px;
  font-weight: 800;
  color: #2f5d3f;
}

.date-month {
  font-size: 13px;
  font-weight: 600;
  text-transform: uppercase;
}

.date-weekday {
  font-size: 12px;
  opacity: .7;
}

.badge {
  display: inline-block;
  margin-top: 8px;
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
}

.badge.today {
  background: #4caf50;
  color: white;
}

.badge.done {
  background: #ccc;
  color: #444;
}

.badge.upcoming {
  background: #e6eee6;
}

.status-badge {
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
}

.status-badge.today {
  background: #4caf50;
  color: white;
}

.status-badge.done {
  background: #e0e0e0;
  color: #555;
}

.division-badge {
  display: inline-block;
  margin-top: 10px;
  padding: 6px 14px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  background: linear-gradient(135deg, #f4a261, #e76f51);
  color: white;
  align-self: flex-start;
}

.search-box {
  width: 100%;
  max-width: 400px;
  padding: 10px 14px;
  border-radius: 20px;
  border: 1px solid #ddd;
  margin: 16px auto;
  display: block;
  font-size: 14px;
  outline: none;
}

.search-box:focus {
  border-color: #f4a261;
  box-shadow: 0 0 0 2px rgba(244, 162, 97, 0.2);
}

mark {
  background-color: #f4a261;
  color: white;
  padding: 2px 4px;
  border-radius: 4px;
}

.filter-dropdowns {
  display: flex;
  gap: 10px;
  justify-content: center;
  margin-bottom: 16px;
}

.filter-dropdowns select {
  padding: 8px 12px;
  border-radius: 12px;
  border: 1px solid #ddd;
}

/* RESPONSIVE */
@media (max-width: 600px) {
  
body { 
  padding: 16px; 
}

.event { 
  font-size: 14px; 
}

.event-card {
  flex-direction: row;
}

.event-date {
  flex-direction: column;
  align-items: center;
}
}



  </style>
</head>

<!-- ======= Header ======= -->
<section id="topbar" class="topbar d-flex align-items-center">
	<div class="container d-flex justify-content-center justify-content-md-between">
		<div class="contact-info d-flex align-items-center">

			<i class="bi bi-people d-flex align-items-center ms-4"><span>
			<a href="https://eprjatinangor.com/page/p3srs" class="linkedin">P3SRS</a></span></i>


			<i class="bi bi-person d-flex align-items-center ms-4"><span>
        <a href="https://owner.eprjatinangor.com" class="linkedin"><i class="bi bi-user"></i>Owner</a></span></i>
			<i class="bi bi-person d-flex align-items-center ms-4"><span>
			<a href="https://eprjatinangor.com/admin" class="linkedin"><i class="bi bi-user"></i>Admin</a></span></i>
		</div>

		<div class="social-links d-none d-md-flex align-items-center">
		<!--
			<i class="bi bi-phone d-flex align-items-center ms-4"><span>(022) 7780188</span></i>
			<i class="bi bi-envelope d-flex align-items-center"><a href="mailto:info@eprjatinangor.com"></a></i>

		-->
			<a href="mailto:info@eprjatinangor.com"><i class="bi bi-envelope"></i></a>

			<a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
			<a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
			<a href="#" class="instagram"><i class="bi bi-instagram"></i></a>


		</div>

	</div>
</section>
<!-- End Top Bar -->

<header id="header" class="header d-flex align-items-center">
	<div class="container-fluid container-xl d-flex align-items-center justify-content-between">
		<a href="<?= site_url(); ?>" class="logo d-flex align-items-center">
			<!-- Uncomment the line below if you also wish to use an image logo -->


			<!--
			<img src="<?= base_url('assets/web/assets/img/easton/logo-easton.png'); ?>" alt="">
			-->
			<img src="<?= base_url('assets/img/logo_epr_easton.png'); ?>" class="img-thumbnail" alt="">

			<!--
			<h1>Easton Park<span></span></h1>
			-->
		</a>
		<nav id="navbar" class="navbar">
			<ul>
				<li><a href="<?= site_url(''); ?>#hero">Beranda</a></li>
				<li><a href="<?= site_url(''); ?>#about">Tentang</a></li>
				<li><a href="<?= site_url(''); ?>#services">Fasilitas</a></li>
				<li><a href="<?= site_url('page/p3srs'); ?>">P3SRS</a></li>
				<li><a href="<?= site_url('rental'); ?>">Sewa Unit</a></li>
				<li><a href="<?= site_url('bayar'); ?>" style="color:#1f5fbf;font-weight:700;"><i class="bi bi-qr-code"></i> Bayar Tagihan</a></li>

				<!--
				<li><a href="<?= site_url('page/rental'); ?>">Sewa Unit</a></li>

				<li><a href="<?= site_url(''); ?>#portfolio">Galeri</a></li>
				-->
				<li><a href="<?= site_url('gallery'); ?>">Galery</a></li>
				<li><a href="<?= site_url('blog'); ?>">Artikel</a></li>
				<!--
				<li><a href="<?= site_url(''); ?>#contact_agent">Kontak</a></li>
				-->
				<li><a href="<?= site_url('rekrutmen'); ?>">Lelang & Karir</a></li>


				<!--
				<li class="dropdown"><a href="#"><span>Drop Down</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
				  <ul>
					<li><a href="#">Drop Down 1</a></li>
					<li class="dropdown"><a href="#"><span>Deep Drop Down</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
					  <ul>
						<li><a href="#">Deep Drop Down 1</a></li>
						<li><a href="#">Deep Drop Down 2</a></li>
						<li><a href="#">Deep Drop Down 3</a></li>
						<li><a href="#">Deep Drop Down 4</a></li>
						<li><a href="#">Deep Drop Down 5</a></li>
					  </ul>
					</li>
					<li><a href="#">Drop Down 2</a></li>
					<li><a href="#">Drop Down 3</a></li>
					<li><a href="#">Drop Down 4</a></li>
				  </ul>
				</li>
				-->
			</ul>
		</nav><!-- .navbar -->

		<i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
		<i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>

	</div>
</header><!-- End Header -->
<!-- End Header -->
