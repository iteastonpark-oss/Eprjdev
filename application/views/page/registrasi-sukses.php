<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
	.regis-section { padding:48px 16px 64px; background:#f4f6fb; min-height:70vh; }
	.regis-section .regis-wrap { max-width:480px; margin:0 auto; }
	.regis-section .regis-card { background:#fff; border-radius:16px; box-shadow:0 8px 30px rgba(20,40,80,.08); padding:36px 24px; text-align:center; }
	.regis-section i.fa-check-circle { font-size:3rem; color:#22a35a; margin-bottom:14px; }
</style>
<section class="regis-section">
	<div class="regis-wrap">
		<div class="regis-card">
			<i class="fa fa-check-circle"></i>
			<h5>Registrasi Berhasil</h5>
			<p class="text-muted">Terima kasih, Anda sudah terdaftar untuk acara<br>
				<strong><?php echo html_escape($acara->nama); ?></strong>.
				<?php if ($acara->tgl_mulai): ?><br>Sampai jumpa pada <?php echo date('d M Y H:i', strtotime($acara->tgl_mulai)); ?><?php if ($acara->lokasi) echo ' di ' . html_escape($acara->lokasi); ?>.<?php endif; ?>
			</p>
			<a href="<?php echo site_url(); ?>" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
		</div>
	</div>
</section>
