<?php defined('BASEPATH') or exit('No direct script access allowed');
if (!function_exists('_rp2')) { function _rp2($n) { return number_format((float) $n, 0, ',', '.'); } }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<style>
		* { font-family: DejaVu Sans, sans-serif; }
		body { font-size: 11px; color: #222; }
		h2 { font-size: 15px; margin: 0 0 2px; color: #1f2d5a; }
		.sub { color: #666; font-size: 10px; margin-bottom: 12px; }
		table.info { width: 100%; font-size: 10.5px; margin-bottom: 10px; }
		table.info td { padding: 1px 2px; vertical-align: top; }
		table.info td.k { width: 90px; color: #666; }
		table.rekap { width: 100%; border-collapse: collapse; font-size: 10.5px; }
		table.rekap th, table.rekap td { border: 1px solid #cfd6e4; padding: 5px 6px; }
		table.rekap thead th { background: #eef2f8; color: #1f2d5a; text-align: left; }
		td.num, th.num { text-align: right; }
		tfoot th { background: #f5f7fb; }
		.piutang { margin-top: 10px; font-size: 12px; }
		.piutang b { color: #c0392b; }
	</style>
</head>
<body>
	<h2>Rekap Tagihan — EPR Jatinangor</h2>
	<div class="sub">Dicetak: <?php echo date('d-m-Y H:i'); ?></div>

	<table class="info">
		<tr><td class="k">Unit</td><td>: <?php echo html_escape($unit->kode ?? '-'); ?></td>
			<td class="k">Tipe / Luas</td><td>: <?php echo html_escape(($unit->tipe ?? '') . ' / ' . ($unit->luas ?? '') . ' m2'); ?></td></tr>
		<tr><td class="k">Nama</td><td>: <?php echo html_escape($pemilik->nama ?? ''); ?></td>
			<td class="k">Telp</td><td>: <?php echo html_escape($bast->hp_surat ?? ''); ?></td></tr>
		<?php if (!empty($bast->alamat_surat)): ?>
		<tr><td class="k">Alamat</td><td colspan="3">: <?php echo html_escape($bast->alamat_surat); ?></td></tr>
		<?php endif; ?>
	</table>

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
				<td><?php echo html_escape(strip_tags(str_replace('<br>', ' - ', $r->invoice))); ?></td>
				<td><?php echo html_escape($r->tanggal); ?></td>
				<td class="num"><?php echo _rp2($r->inv); ?></td>
				<td class="num"><?php echo _rp2($r->fine); ?></td>
				<td class="num"><?php echo _rp2($r->pay); ?></td>
				<td class="num"><?php echo _rp2($sisa); ?></td>
			</tr>
			<?php endforeach; ?>
			<?php if (empty($rekap)): ?>
			<tr><td colspan="6" style="text-align:center;color:#888;">Belum ada transaksi.</td></tr>
			<?php endif; ?>
		</tbody>
		<tfoot>
			<tr>
				<th colspan="2">Total</th>
				<th class="num"><?php echo _rp2($total->tagihan ?? 0); ?></th>
				<th class="num"><?php echo _rp2($total->denda ?? 0); ?></th>
				<th class="num"><?php echo _rp2($total->bayar ?? 0); ?></th>
				<th class="num"><?php echo _rp2($total->piutang ?? 0); ?></th>
			</tr>
		</tfoot>
	</table>

	<div class="piutang">Total Tagihan Belum Dibayar: <b>Rp <?php echo _rp2($total->piutang ?? 0); ?></b></div>
</body>
</html>
