<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap4.min.css" rel="stylesheet">
<style>
	.regis-section { padding:48px 16px 64px; background:#f4f6fb; min-height:70vh; }
	.regis-section .regis-wrap { max-width:520px; margin:0 auto; }
	.regis-section .regis-card { background:#fff; border-radius:16px; box-shadow:0 8px 30px rgba(20,40,80,.08); padding:28px 24px; }
	.regis-section .regis-title { font-weight:700; color:#1f2d5a; text-align:center; margin-bottom:4px; }
	.regis-section .regis-sub { color:#7a869a; text-align:center; font-size:.9rem; margin-bottom:22px; }
	.regis-section .form-control { border-radius:10px; padding:12px 14px; height:auto; }
	.regis-section .btn-regis { background:#c0122f; border:none; border-radius:10px; padding:12px; font-weight:600; width:100%; color:#fff; }
	.regis-section .btn-regis:hover { background:#9c0e26; color:#fff; }
	.regis-section .hint { font-size:.8rem; color:#98a2b3; margin-top:6px; }
	.regis-section .tipe-toggle { display:flex; gap:10px; margin-bottom:18px; }
	.regis-section .tipe-toggle label { flex:1; text-align:center; border:2px solid #e2e8f0; border-radius:10px; padding:12px 8px; cursor:pointer; font-weight:600; color:#475569; }
	.regis-section .tipe-toggle input { display:none; }
	.regis-section .tipe-toggle input:checked + span { color:#c0122f; }
	.regis-section .tipe-toggle label:has(input:checked) { border-color:#c0122f; background:#fdf2f3; }
	.regis-section .tipe-toggle label.active { border-color:#c0122f; background:#fdf2f3; }
	.regis-section .alert-popup { border-radius:10px; }
	.regis-closed { text-align:center; padding:32px 12px; }
	.regis-closed i { font-size:2.4rem; color:#c0122f; margin-bottom:12px; }
	.regis-banner { width:100%; border-radius:14px; margin-bottom:18px; display:block; max-height:260px; object-fit:cover; }
	.regis-desc { font-size:.9rem; color:#475569; }
	.regis-desc p:last-child { margin-bottom:0; }
</style>

<section class="regis-section">
	<div class="regis-wrap">
		<?php if ($this->session->psn): ?>
			<?php echo $this->session->psn; $this->session->unset_userdata('psn'); ?>
		<?php endif; ?>

		<div class="regis-card">
			<?php if ($acara->banner): ?>
				<img class="regis-banner" src="<?php echo base_url('upload/acara/' . $acara->banner); ?>" alt="<?php echo html_escape($acara->nama); ?>">
			<?php endif; ?>
			<?php if ($jendela === 'belum'): ?>
				<div class="regis-closed">
					<i class="fa fa-clock-o"></i>
					<h5><?php echo html_escape($acara->nama); ?></h5>
					<p class="text-muted">Registrasi belum dibuka. Silakan kembali lagi mulai
						<strong><?php echo date('d M Y H:i', strtotime($acara->tgl_buka)); ?></strong>.</p>
				</div>
			<?php elseif ($jendela === 'tutup'): ?>
				<div class="regis-closed">
					<i class="fa fa-lock"></i>
					<h5><?php echo html_escape($acara->nama); ?></h5>
					<p class="text-muted">Mohon maaf, registrasi untuk acara ini sudah ditutup.</p>
				</div>
			<?php else: ?>
				<h5 class="regis-title"><?php echo html_escape($acara->nama); ?></h5>
				<p class="regis-sub">
					<?php if ($acara->lokasi): ?>📍 <?php echo html_escape($acara->lokasi); ?><br><?php endif; ?>
					<?php if ($acara->tgl_mulai): ?><?php echo date('d M Y H:i', strtotime($acara->tgl_mulai)); ?><?php endif; ?>
				</p>
				<?php if ($acara->deskripsi): ?>
					<div class="regis-desc mb-3"><?php echo $acara->deskripsi; /* HTML dari CKEditor (admin), sengaja tidak di-escape */ ?></div>
				<?php endif; ?>

				<form action="<?php echo site_url('registrasi/simpan'); ?>" method="post" id="form-regis">
					<input type="hidden" name="_token" value="<?php echo html_escape($csrf); ?>">
					<input type="hidden" name="kode" value="<?php echo html_escape($acara->kode); ?>">

					<!-- Honeypot anti-bot: offscreen (bukan display:none), hanya bot yg isi. Manusia jangan isi. -->
					<div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
						<label>Website</label>
						<input type="text" name="website" tabindex="-1" autocomplete="off">
					</div>

					<div class="tipe-toggle">
						<label><input type="radio" name="tipe" value="penghuni" id="tipe-penghuni" checked><span>🏠 Penghuni</span></label>
						<label><input type="radio" name="tipe" value="umum" id="tipe-umum"><span>👤 Umum</span></label>
					</div>

					<div class="form-group" id="blok-unit">
						<label>Pilih Unit</label>
						<select name="unit" id="unit-select" class="form-control">
							<option value="">— Pilih unit Anda —</option>
							<?php
							$tower_now = null;
							foreach (($units ?? []) as $u):
								if ($u->tower !== $tower_now):
									if ($tower_now !== null) echo '</optgroup>';
									$tower_now = $u->tower;
									echo '<optgroup label="' . html_escape($tower_now ?: 'Lainnya') . '">';
								endif;
							?>
								<option value="<?php echo html_escape($u->kode); ?>"><?php echo html_escape($u->kode); ?></option>
							<?php endforeach; if ($tower_now !== null) echo '</optgroup>'; ?>
						</select>
					</div>

					<div class="form-group" id="blok-umum" style="display:none;">
						<label>Kategori</label>
						<select name="kategori_umum" id="kategori-umum-select" class="form-control">
							<option value="">— Pilih kategori —</option>
							<option value="karyawan">👷 Karyawan</option>
							<option value="vendor">🚚 Vendor</option>
							<option value="tamu">🎟️ Tamu</option>
						</select>
					</div>

					<div class="form-group">
						<label>Nama Lengkap</label>
						<input type="text" name="nama" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Nomor WhatsApp</label>
						<input type="tel" name="no_wa" class="form-control" placeholder="cth: 081234567890" inputmode="numeric" required>
					</div>
					<div class="form-group">
						<label>Jumlah Orang (termasuk Anda)</label>
						<input type="number" name="jumlah_orang" class="form-control" value="1" min="1" max="20" required>
					</div>

					<button type="submit" class="btn btn-regis mt-2"><i class="fa fa-check-circle"></i> Daftar Sekarang</button>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
	(function () {
		function toggleUnit() {
			var penghuni = document.getElementById('tipe-penghuni');
			var blok = document.getElementById('blok-unit');
			var select = document.getElementById('unit-select');
			var blokUmum = document.getElementById('blok-umum');
			var selectUmum = document.getElementById('kategori-umum-select');
			if (!penghuni || !blok) return;
			if (penghuni.checked) {
				blok.style.display = '';
				select.setAttribute('required', 'required');
				blokUmum.style.display = 'none';
				selectUmum.removeAttribute('required');
				selectUmum.value = '';
			} else {
				blok.style.display = 'none';
				select.removeAttribute('required');
				select.value = '';
				blokUmum.style.display = '';
				selectUmum.setAttribute('required', 'required');
			}
			document.querySelectorAll('.tipe-toggle label').forEach(function (l) {
				var input = l.querySelector('input');
				l.classList.toggle('active', input && input.checked);
			});
		}
		function init() {
			var p = document.getElementById('tipe-penghuni');
			var u = document.getElementById('tipe-umum');
			if (p) p.addEventListener('change', toggleUnit);
			if (u) u.addEventListener('change', toggleUnit);
			toggleUnit();
			var el = document.getElementById('unit-select');
			if (el && window.TomSelect && !el.tomselect) {
				new TomSelect('#unit-select', {
					placeholder: '— Ketik / pilih unit —',
					searchField: ['text'],
					maxOptions: 200,
					dropdownParent: 'body'
				});
			}
			var elUmum = document.getElementById('kategori-umum-select');
			if (elUmum && window.TomSelect && !elUmum.tomselect) {
				new TomSelect('#kategori-umum-select', {placeholder: '— Pilih kategori —', dropdownParent: 'body'});
			}
			var form = document.getElementById('form-regis');
			if (form) {
				form.addEventListener('submit', function () {
					var btn = form.querySelector('button[type=submit]');
					if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...'; }
				});
			}
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', init);
		} else {
			init();
		}
	})();
</script>
