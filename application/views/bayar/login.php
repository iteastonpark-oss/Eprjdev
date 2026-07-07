<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- Tom Select (combobox searchable) via CDN — native <select> tetap jalan bila CDN gagal -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap4.min.css" rel="stylesheet">
<style>
	.bayar-section { padding:48px 16px 64px; background:#f4f6fb; min-height:60vh; }
	.bayar-section .pay-wrap { max-width:440px; margin:0 auto; }
	.bayar-section .pay-card { background:#fff; border-radius:16px; box-shadow:0 8px 30px rgba(20,40,80,.08); padding:28px 24px; }
	.bayar-section .pay-title { font-weight:700; color:#1f2d5a; text-align:center; margin-bottom:4px; }
	.bayar-section .pay-sub { color:#7a869a; text-align:center; font-size:.9rem; margin-bottom:22px; }
	.bayar-section .form-control { border-radius:10px; padding:12px 14px; height:auto; }
	.bayar-section .btn-pay { background:#1f5fbf; border:none; border-radius:10px; padding:12px; font-weight:600; width:100%; color:#fff; }
	.bayar-section .btn-pay:hover { background:#1a4fa0; color:#fff; }
	.bayar-section .hint { font-size:.8rem; color:#98a2b3; margin-top:6px; }
	.bayar-section .alert-popup { border-radius:10px; }
</style>

<section class="bayar-section">
	<div class="pay-wrap">
		<?php $this->load->view('bayar/_flash'); ?>

		<div class="pay-card">
			<h5 class="pay-title">Bayar Tagihan Unit</h5>
			<p class="pay-sub">Untuk <strong>Pemilik</strong> &amp; <strong>Penghuni</strong> Easton Park.<br>Masukkan nomor WhatsApp terdaftar dan unit Anda.</p>

			<form action="<?php echo site_url('bayar/login_act'); ?>" method="post">
				<input type="hidden" name="_token" value="<?php echo html_escape($csrf ?? ''); ?>">
				<div class="form-group">
					<label>Nomor WhatsApp</label>
					<input type="tel" name="hp" class="form-control" placeholder="cth: 081234567890" inputmode="numeric" required>
				</div>
				<div class="form-group">
					<label>Pilih Unit</label>
					<select name="unit" id="unit-select" class="form-control" required>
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
					<div class="hint">Pilih kode unit Anda (dikelompokkan per tower).</div>
				</div>
				<button type="submit" class="btn btn-pay mt-2"><i class="fa fa-paper-plane"></i> Kirim Kode OTP</button>
			</form>

			<p class="hint text-center mt-3">
				Nomor belum terdaftar? Hubungi <em>Tenant Relation</em> WA: 0823-1212-2021
			</p>
		</div>
	</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
	(function () {
		function initUnit() {
			var el = document.getElementById('unit-select');
			if (el && window.TomSelect && !el.tomselect) {
				new TomSelect('#unit-select', {
					placeholder: '— Ketik / pilih unit —',
					searchField: ['text'],
					maxOptions: 200,
					dropdownParent: 'body'
				});
			}
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', initUnit);
		} else {
			initUnit();
		}
	})();
</script>
