<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:58 PM
 */
?>

<head>
	<title><?= $this->identitas->get("judul");?></title>
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

	<meta property="og:image" content="https://eprjatinangor.com/assets/img/logo_epr_easton.png">


	<!-- Argon Scripts -->
	<!-- Core -->
	<!-- Argon Scripts -->
	<!-- Core -->
	<script src="<?php echo base_url('assets/jquery-3.3.1.min.js') ?>"></script>
	<script src="<?php echo base_url('assets/DataTables-1.10.9/media/js/jquery.dataTables.min.js') ?>"></script>
	<script src="<?php echo base_url('assets/argon/vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
	<!--
	<script src="<?php echo base_url('assets/DataTables-1.10.9/media/js/dataTables.bootstrap.min.js') ?>"></script>
	-->
	<script src="<?php echo base_url('assets/DataTables-1.10.9/extensions/Responsive/js/dataTables.responsive.js') ?>"></script>
	<script src="<?php echo base_url('assets/argon/vendor/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/DataTables-1.10.9/extensions/FixedColumns/js/dataTables.fixedColumns.min.js') ?>"></script>
	<script
			src="<?php echo base_url('assets/DataTables-1.10.9/extensions/FixedHeader/js/dataTables.fixedHeader.min.js') ?>"></script>


	<script src="<?php echo base_url('assets/datatable.js') ?>"></script>
	<!--
	<script src="<?php echo base_url('assets/getNumber/jquery.number.js') ?>"></script>
	<script src="<?php echo base_url('assets/getNumber.js') ?>"></script>
	-->
	<!--
	<script src="<?php echo base_url('assets/bootstrap4-tagsinput-master/tagsinput.js') ?>"></script>
	-->
	<script src="<?php echo base_url('assets/select2-4.0.13/dist/js/select2.min.js') ?>"></script>
	<script src="<?php echo base_url('assets/search-box.js') ?>"></script>
	<script src="<?php echo base_url('assets/Highcharts-4.2.6/js/highcharts.js') ?>"></script>
	<script src="<?php echo base_url('assets/Highcharts-4.2.6/js/modules/data.js') ?>"></script>
	<script src="<?php echo base_url('assets/Highcharts-4.2.6/js/modules/exporting.js') ?>"></script>


	<!-- Argon -->
	<!-- Fonts -->
	<!-- Icons -->

	<link href="<?php echo base_url('assets/argon/vendor/nucleo/css/nucleo.css'); ?>" rel="stylesheet">
	<link href="<?php echo base_url('assets/argon/vendor/@fortawesome/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
	<link href="<?php echo base_url('assets/argon/vendor/@fortawesome/fontawesome-free/css/v4-shims.min.css'); ?>" rel="stylesheet">
	<!--
	<link rel="stylesheet" href="<?php echo base_url('assets/font-awesome-4.7.0/css/font-awesome.min.css'); ?>">
	-->

	<!--
	<link rel="stylesheet"
		  href="<?php echo base_url('assets/DataTables-1.10.9/media/css/dataTables.bootstrap.min.css'); ?>">
	-->

	<link rel="stylesheet" href="<?php echo base_url('assets/argon/vendor/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>">

	<link rel="stylesheet" href="<?php echo base_url('assets/DataTables-1.10.9/extensions/Responsive/css/responsive.dataTables.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/DataTables-1.10.9/extensions/Responsive/css/responsive.bootstrap.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/DataTables-1.10.9/extensions/FixedColumns/css/fixedColumns.bootstrap.css') ?>">
	<link rel="stylesheet"
		  href="<?php echo base_url('assets/DataTables-1.10.9/extensions/FixedHeader/css/fixedHeader.bootstrap4.css') ?>">


	<!--
	<link rel="stylesheet"
		  href="<?php echo base_url('assets/argon/vendor/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css'); ?>">
	<link rel="stylesheet"
		  href="<?php echo base_url('assets/argon/vendor/datatables.net-select-bs4/css/select.bootstrap4.min.css'); ?>">
	-->

	<link rel="stylesheet" href="<?php echo base_url('assets/select2-4.0.13/dist/css/select2.min.css'); ?>">

	<!--
	<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap4-tagsinput-master/tagsinput.css'); ?>">
	-->
	<!-- Argon CSS -->
	<link type="text/css" href="<?php echo base_url('assets/argon/css/argon.css?v=1.0.0'); ?>" rel="stylesheet">
	<link type="text/css" href="<?php echo base_url('assets/print.css'); ?>" rel="stylesheet">

</head>
<?php
//flush();
?>


<style>
	body#modal_form {
		overflow: visible;
	}

	/*
	.modal-full {
		min-width: 100%;
		margin: 0;
	}
	*/

	table {
		font-size: 10pt
	}

	td {
		white-space: normal !important;
		word-wrap: break-word;
	}
</style>

<script>
	$(document).ready(function() {
		$('[name=tanggal_awal]').change(function() {
			var tanggal1 = $(this).val();
			var tanggal2 = $('[name=tanggal_ahir]').val();
			if (tanggal1 > tanggal2) {
				$('[name=tanggal_ahir]').val(tanggal1);
			}
		})

		$('[name=tanggal_ahir]').change(function() {
			var tanggal2 = $(this).val();
			var tanggal1 = $('[name=tanggal_awal]').val();
			if (tanggal2 < tanggal1) {
				$('[name=tanggal_awal]').val(tanggal2);
			}
		})

	})


	window.addEventListener("pageshow", function(event) {
		var historyTraversal = event.persisted ||
			(typeof window.performance != "undefined" &&
				window.performance.navigation.type === 2);
		if (historyTraversal) {
			//alert("Test");
			reload_table();
			//window.location.reload();
			//table.ajax.reload(null, false);

		}
	});


</script>
