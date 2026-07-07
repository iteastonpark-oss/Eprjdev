<?php defined('BASEPATH') or exit('No direct script access allowed');
if (!function_exists('_rp2')) { function _rp2($n) { return number_format((float) $n, 0, ',', '.'); } }
?>
<style>
	.bayar-section { padding:40px 12px 64px; background:#f4f6fb; min-height:60vh; }
	.bayar-section .pay-wrap { max-width:720px; margin:0 auto; }
	.bayar-section .card-b { background:#fff; border-radius:16px; box-shadow:0 8px 30px rgba(20,40,80,.07); padding:20px; margin-bottom:16px; }
	.bayar-section .unit-head { display:flex; justify-content:space-between; align-items:flex-start; }
	.bayar-section .unit-head .unit { font-weight:700; color:#1f2d5a; font-size:1.05rem; }
	.bayar-section .badge-tipe { font-size:.72rem; color:#1f5fbf; text-transform:capitalize; font-weight:600; }
	.bayar-section .info { color:#6b7891; font-size:.82rem; margin-top:4px; line-height:1.5; }
	.bayar-section .piutang-box { text-align:center; padding:8px 0 4px; }
	.bayar-section .piutang-box .lbl { color:#7a869a; font-size:.85rem; }
	.bayar-section .piutang-box .amt { font-size:1.9rem; font-weight:800; color:#c0392b; }
	.bayar-section .piutang-box.lunas .amt { color:#1e8e5a; }
	.bayar-section table.rekap { width:100%; font-size:.82rem; border-collapse:collapse; }
	.bayar-section table.rekap th, .bayar-section table.rekap td { padding:8px 6px; border-bottom:1px solid #eef1f6; vertical-align:top; }
	.bayar-section table.rekap thead th { color:#98a2b3; font-weight:600; text-align:left; white-space:nowrap; }
	.bayar-section table.rekap td.num, .bayar-section table.rekap th.num { text-align:right; white-space:nowrap; }
	.bayar-section table.rekap tfoot th { border-top:2px solid #e2e8f2; font-weight:700; color:#1f2d5a; }
	.bayar-section .tbl-scroll { overflow-x:auto; }
	.bayar-section .btn-pay { background:#1f5fbf; border:none; border-radius:10px; padding:12px; font-weight:600; width:100%; color:#fff; }
	.bayar-section .btn-pay:disabled { background:#b7c2d6; }
	.bayar-section .btn-dl { border:1px solid #1f5fbf; color:#1f5fbf; background:#fff; border-radius:10px; padding:8px 14px; font-weight:600; font-size:.85rem; text-decoration:none; display:inline-block; }
	.bayar-section .btn-dl:hover { background:#1f5fbf; color:#fff; }
	.bayar-section .qris-ph { border:2px dashed #cdd6e6; border-radius:14px; padding:32px 16px; color:#98a2b3; text-align:center; }
	.bayar-section .qris-ph i { font-size:2.2rem; display:block; margin-bottom:10px; }
	.bayar-section .muted { color:#98a2b3; font-size:.8rem; }
</style>

<section class="bayar-section">
	<div class="pay-wrap">
		<?php $this->load->view('bayar/_flash'); ?>

		<div class="card-b">
			<div class="unit-head">
				<div>
					<div class="unit">Unit <?php echo html_escape($unit->kode ?? '-'); ?></div>
					<div class="info">
						<?php echo html_escape($pemilik->nama ?? ''); ?><br>
						<?php echo html_escape(($unit->tipe ?? '') . (isset($unit->luas) ? ' • ' . $unit->luas . ' m²' : '')); ?>
						<?php if (!empty($bast->hp_surat)): ?><br><?php echo html_escape($bast->hp_surat); ?><?php endif; ?>
					</div>
				</div>
				<span class="badge-tipe"><?php echo html_escape($tipe); ?></span>
			</div>

			<hr>
			<div class="piutang-box <?php echo $piutang <= 0 ? 'lunas' : ''; ?>">
				<div class="lbl">Total Tagihan Belum Dibayar</div>
				<div class="amt">Rp <?php echo _rp2($piutang); ?></div>
				<?php if ($piutang <= 0): ?><div class="muted">Tidak ada tagihan tertunggak 🎉</div><?php endif; ?>
			</div>
		</div>

		<div class="card-b">
			<div class="d-flex justify-content-between align-items-center mb-2">
				<h6 style="font-weight:700;color:#1f2d5a;margin:0;">Detail Pembayaran</h6>
				<a href="<?php echo site_url('bayar/unduh'); ?>" class="btn-dl" target="_blank"><i class="fa fa-file-pdf"></i> Unduh PDF</a>
			</div>
			<div class="tbl-scroll">
				<table class="rekap">
					<thead>
						<tr>
							<th>No Form</th><th>Tanggal</th>
							<th class="num">Invoice</th><th class="num">Denda</th>
							<th class="num">Bayar/CN</th><th class="num">Saldo</th>
						</tr>
					</thead>
					<tbody>
						<?php $sisa = 0; foreach (($rekap ?? []) as $r): $sisa += $r->inv + $r->fine - $r->pay; ?>
						<tr>
							<td><?php echo $r->invoice; /* kwt/invoice: berisi <br><small> dari sumber */ ?></td>
							<td><?php echo html_escape($r->tanggal); ?></td>
							<td class="num"><?php echo _rp2($r->inv); ?></td>
							<td class="num"><?php echo _rp2($r->fine); ?></td>
							<td class="num"><?php echo _rp2($r->pay); ?></td>
							<td class="num"><?php echo _rp2($sisa); ?></td>
						</tr>
						<?php endforeach; ?>
						<?php if (empty($rekap)): ?>
						<tr><td colspan="6" class="text-center muted" style="padding:18px;">Belum ada transaksi.</td></tr>
						<?php endif; ?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="2">Total</th>
							<th class="num"><?php echo _rp2($total->tagihan ?? 0); ?></th>
							<th class="num"><?php echo _rp2($total->denda ?? 0); ?></th>
							<th class="num"><?php echo _rp2($total->bayar ?? 0); ?></th>
							<th class="num">Rp <?php echo _rp2($total->piutang ?? 0); ?></th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>

		<?php if ($piutang > 0): ?>
		<div class="card-b" id="qris-card">
			<h6 class="mb-3" style="font-weight:700;color:#1f2d5a;">Bayar via QRIS</h6>

			<div id="qris-intro">
				<p class="muted mb-3">Tekan tombol di bawah untuk menampilkan kode QRIS pembayaran sebesar
					<strong>Rp <?php echo _rp2($piutang); ?></strong>. Scan dengan aplikasi mobile banking /
					e-wallet apa pun yang mendukung QRIS.</p>
				<button type="button" id="btn-gen-qris" class="btn btn-pay"><i class="fa fa-qrcode"></i> Tampilkan QRIS</button>
			</div>

			<div id="qris-result" style="display:none; text-align:center;">
				<div id="qris-sim-note" class="muted mb-2" style="display:none;color:#c0392b;">
					⚠️ Mode simulasi — integrasi QRIS BJB masih disiapkan. Kode ini belum bisa dibayar.
				</div>
				<div style="font-size:1.4rem;font-weight:800;color:#1f2d5a;">Rp <span id="qris-amount"></span></div>
				<img id="qris-img" alt="Kode QRIS" style="width:230px;max-width:80%;margin:12px auto;display:block;border:1px solid #eef1f6;border-radius:12px;padding:8px;background:#fff;">
				<div class="muted">Ref: <span id="qris-ref"></span></div>
				<div class="muted">Berlaku sampai <span id="qris-exp"></span> · <span id="qris-countdown"></span></div>
				<button type="button" id="btn-regen-qris" class="btn-dl mt-3" style="cursor:pointer;"><i class="fa fa-qrcode"></i> Perbarui QRIS</button>
			</div>

			<div id="qris-error" class="muted mt-2" style="display:none;color:#c0392b;"></div>
		</div>
		<script>
		(function () {
			var btn = document.getElementById('btn-gen-qris'),
				regen = document.getElementById('btn-regen-qris'),
				intro = document.getElementById('qris-intro'),
				res = document.getElementById('qris-result'),
				err = document.getElementById('qris-error'),
				cdTimer = null;

			function pad(x) { return x < 10 ? '0' + x : x; }
			function fmt(n) { return (n || 0).toLocaleString('id-ID'); }

			function countdown(exp) {
				if (cdTimer) clearInterval(cdTimer);
				var el = document.getElementById('qris-countdown');
				function tick() {
					var s = exp - Math.floor(Date.now() / 1000);
					if (s <= 0) { clearInterval(cdTimer); el.textContent = 'kedaluwarsa'; el.style.color = '#c0392b'; return; }
					el.style.color = ''; el.textContent = 'sisa ' + pad(Math.floor(s / 60)) + ':' + pad(s % 60);
				}
				tick(); cdTimer = setInterval(tick, 1000);
			}

			function generate(trigger) {
				var old = trigger.innerHTML;
				trigger.disabled = true;
				trigger.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Membuat QRIS…';
				err.style.display = 'none';
				fetch('<?php echo site_url('bayar/generate_qris'); ?>', {
					method: 'POST',
					headers: {
						'X-Requested-With': 'XMLHttpRequest',
						'X-CSRF-Token': '<?php echo html_escape($csrf ?? ''); ?>'
					}
				})
				.then(function (r) { return r.json().catch(function () { throw new Error('Respons tidak valid dari server.'); }); })
				.then(function (d) {
					if (!d.ok) { throw new Error(d.msg || 'Gagal membuat QRIS.'); }
					var q = d.qris;
					document.getElementById('qris-amount').textContent = fmt(Math.round(q.amount));
					document.getElementById('qris-img').src = q.image;
					document.getElementById('qris-ref').textContent = q.ref;
					document.getElementById('qris-exp').textContent = q.expired_hm;
					document.getElementById('qris-sim-note').style.display = q.simulasi ? 'block' : 'none';
					intro.style.display = 'none';
					res.style.display = 'block';
					countdown(q.expired_at);
				})
				.catch(function (e) { err.textContent = e.message; err.style.display = 'block'; })
				.then(function () { trigger.disabled = false; trigger.innerHTML = old; });
			}

			btn.addEventListener('click', function () { generate(btn); });
			regen.addEventListener('click', function () { generate(regen); });
		})();
		</script>
		<?php endif; ?>

		<p class="text-center">
			<a href="<?php echo site_url('bayar/logout'); ?>" class="muted"><i class="fa fa-sign-out-alt"></i> Keluar</a>
		</p>
	</div>
</section>
