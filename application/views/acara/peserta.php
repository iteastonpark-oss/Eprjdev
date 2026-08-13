<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="card mb-3">
	<div class="card-body">
		<h3><?php echo html_escape($acara->nama); ?></h3>
		<p class="text-muted mb-1">Kode: <code><?php echo html_escape($acara->kode); ?></code>
			&middot; Link registrasi: <a href="<?php echo site_url('acara/' . $acara->kode); ?>" target="_blank"><?php echo site_url('acara/' . $acara->kode); ?></a></p>
		<p class="text-muted">Buka: <?php echo $acara->tgl_buka; ?> &nbsp;|&nbsp; Tutup: <?php echo $acara->tgl_tutup; ?></p>
		<a href="<?php echo site_url('acara-admin'); ?>" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali ke Daftar Acara</a>
		<a href="<?php echo site_url('acara-admin/export_peserta/' . $acara->id_acara); ?>" class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"></i> Export Excel</a>
	</div>
</div>

<div class="row mb-3">
	<div class="col-md-3 col-6 mb-2">
		<div class="card"><div class="card-body text-center"><h2 class="mb-0"><?php echo (int) $rekap->total; ?></h2><small class="text-muted">Total Registrasi</small></div></div>
	</div>
	<div class="col-md-3 col-6 mb-2">
		<div class="card"><div class="card-body text-center"><h2 class="mb-0"><?php echo (int) $rekap->penghuni; ?></h2><small class="text-muted">Penghuni</small></div></div>
	</div>
	<div class="col-md-3 col-6 mb-2">
		<div class="card"><div class="card-body text-center"><h2 class="mb-0"><?php echo (int) $rekap->umum; ?></h2><small class="text-muted">Umum</small></div></div>
	</div>
	<div class="col-md-3 col-6 mb-2">
		<div class="card"><div class="card-body text-center"><h2 class="mb-0"><?php echo (int) $rekap->total_orang; ?></h2><small class="text-muted">Total Orang (termasuk rombongan)</small></div></div>
	</div>
</div>

<div class="card">
	<div class="table-responsive pb-4">
		<table class="table table-datatables table-hover dt-responsive nowrap table-sm" width="100%" cellspacing="0">
			<thead>
			<tr class="active">
				<th>No</th>
				<th>Tipe</th>
				<th>Nama</th>
				<th>No. WA</th>
				<th>Jumlah Orang</th>
				<th>Waktu Daftar</th>
			</tr>
			</thead>
		</table>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('.table-datatables').DataTable({
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: "<?php echo site_url('acara-admin/ajax_list_peserta/' . $acara->id_acara); ?>",
				type: "POST"
			},
			columnDefs: [{searchable: false, orderable: false, targets: [0]}],
		});
	});
</script>
