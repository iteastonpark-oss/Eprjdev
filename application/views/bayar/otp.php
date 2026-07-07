<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
	.bayar-section { padding:48px 16px 64px; background:#f4f6fb; min-height:60vh; }
	.bayar-section .pay-wrap { max-width:440px; margin:0 auto; }
	.bayar-section .pay-card { background:#fff; border-radius:16px; box-shadow:0 8px 30px rgba(20,40,80,.08); padding:28px 24px; text-align:center; }
	.bayar-section .pay-title { font-weight:700; color:#1f2d5a; margin-bottom:4px; }
	.bayar-section .pay-sub { color:#7a869a; font-size:.9rem; margin-bottom:22px; }
	.bayar-section .otp-row { display:flex; gap:10px; justify-content:center; margin:8px 0 4px; }
	.bayar-section .otp-input { width:56px; height:64px; text-align:center; font-size:1.6rem; font-weight:700;
		border:1.5px solid #d5dbe6; border-radius:12px; }
	.bayar-section .otp-input:focus { border-color:#1f5fbf; outline:none; box-shadow:0 0 0 3px rgba(31,95,191,.15); }
	.bayar-section .btn-pay { background:#1f5fbf; border:none; border-radius:10px; padding:12px; font-weight:600; width:100%; color:#fff; margin-top:16px; }
	.bayar-section .btn-pay:hover { background:#1a4fa0; color:#fff; }
	.bayar-section .count { color:#98a2b3; font-size:.85rem; margin-top:14px; }
	.bayar-section .btn-link-resend { background:none; border:none; color:#1f5fbf; font-weight:600; }
	.bayar-section .btn-link-resend:disabled { color:#b3bccb; }
</style>

<section class="bayar-section">
	<div class="pay-wrap">
		<?php $this->load->view('bayar/_flash'); ?>

		<div class="pay-card">
			<h5 class="pay-title">Verifikasi OTP</h5>
			<p class="pay-sub">Kode 4 digit telah dikirim via WhatsApp ke <strong><?php echo $hp; ?></strong>.</p>

			<?php if (!empty($dev_otp)): ?>
			<div class="alert alert-warning" style="border-radius:10px;font-size:.85rem;">
				<strong>MODE DEV</strong> — WA tidak aktif di lokal.<br>
				Kode OTP Anda: <strong style="font-size:1.2rem;letter-spacing:3px;"><?php echo html_escape($dev_otp); ?></strong>
			</div>
			<?php endif; ?>

			<form id="otp-form" action="<?php echo site_url('bayar/login_otp'); ?>" method="post">
				<input type="hidden" name="_token" value="<?php echo html_escape($csrf ?? ''); ?>">
				<div class="otp-row">
					<input class="otp-input" type="text" name="otp[]" maxlength="1" inputmode="numeric" autocomplete="one-time-code">
					<input class="otp-input" type="text" name="otp[]" maxlength="1" inputmode="numeric">
					<input class="otp-input" type="text" name="otp[]" maxlength="1" inputmode="numeric">
					<input class="otp-input" type="text" name="otp[]" maxlength="1" inputmode="numeric">
				</div>
				<button type="submit" class="btn btn-pay">Verifikasi</button>
			</form>

			<div class="count" id="count"></div>
			<form action="<?php echo site_url('bayar/resend_otp'); ?>" method="post" class="mt-1">
				<input type="hidden" name="_token" value="<?php echo html_escape($csrf ?? ''); ?>">
				<button type="submit" id="resend" class="btn-link-resend" disabled>Kirim ulang OTP</button>
			</form>
		</div>

		<p class="text-center count mt-3"><a href="<?php echo site_url('bayar'); ?>">Ganti nomor / unit</a></p>
	</div>
</section>

<script>
	(function () {
		const EXPIRED_TS = <?php echo (int) $expired_ts; ?>;
		const inputs = Array.from(document.querySelectorAll('.otp-input'));
		inputs.forEach((el, i) => {
			el.addEventListener('input', () => { if (el.value && i < inputs.length - 1) inputs[i + 1].focus(); });
			el.addEventListener('keydown', (e) => { if (e.key === 'Backspace' && !el.value && i > 0) inputs[i - 1].focus(); });
		});
		if (inputs[0]) inputs[0].focus();

		const countEl = document.getElementById('count');
		const resendBtn = document.getElementById('resend');
		function tick() {
			const sisa = EXPIRED_TS - Math.floor(Date.now() / 1000);
			if (sisa > 0) {
				const m = String(Math.floor(sisa / 60)).padStart(2, '0');
				const s = String(sisa % 60).padStart(2, '0');
				countEl.textContent = 'Kode berlaku ' + m + ':' + s;
				resendBtn.disabled = true;
			} else {
				countEl.textContent = 'Kode kadaluarsa.';
				resendBtn.disabled = false;
			}
		}
		tick(); setInterval(tick, 1000);
	})();
</script>
