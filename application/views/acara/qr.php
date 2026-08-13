<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="card">
	<div class="card-body text-center">
		<h3><?php echo html_escape($acara->nama); ?></h3>
		<p class="text-muted mb-4">Scan atau bagikan QR ini untuk mengarahkan pengunjung ke halaman registrasi.</p>

		<img src="<?php echo $qr_data_uri; ?>" alt="QR Registrasi <?php echo html_escape($acara->nama); ?>" style="max-width:320px; width:100%; border:1px solid #e2e8f0; border-radius:12px; padding:16px; background:#fff;">

		<p class="mt-3">
			<a href="<?php echo html_escape($link); ?>" target="_blank" rel="noopener"><?php echo html_escape($link); ?></a>
		</p>

		<div class="mt-4">
			<a href="<?php echo $qr_data_uri; ?>" download="QR-<?php echo html_escape($acara->kode); ?>.png" class="btn btn-primary">
				<i class="fa fa-download"></i> Unduh QR (PNG)
			</a>
			<a href="<?php echo site_url('acara-admin'); ?>" class="btn btn-secondary">
				<i class="fa fa-arrow-left"></i> Kembali ke Daftar Acara
			</a>
		</div>
	</div>
</div>
