<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>DFlip / examples</title>
	<meta name="viewport" content="width=device-width, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
	<link type="text/css" href="<?php echo base_url('assets/argon/css/argon.css?v=1.0.0'); ?>" rel="stylesheet">

	<!-- Flipbook StyleSheet -->
	<link href="<?= base_url('assets/dflip/css/dflip.min.css'); ?>" rel="stylesheet" type="text/css">

	<!-- Icons Stylesheet -->
	<link href="<?= base_url('assets/dflip/css/themify-icons.min.css'); ?>" rel="stylesheet" type="text/css">

</head>
<body>

<div class="container-fluid">
			<div class="_df_book" height="500" webgl="true"
				 source="<?= $pdf_url; ?>"
				 id="df_manual_book">
			</div>
</div>

<!-- jQuery  -->

<script src="<?php echo base_url('assets/jquery-3.3.1.min.js') ?>"></script>
<!-- Flipbook main Js file -->
<script src="<?= base_url('assets/dflip/js/dflip.min.js'); ?>" type="text/javascript"></script>

</body>
</html>
