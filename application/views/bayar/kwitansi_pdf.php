<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
	* { font-family: DejaVu Sans, sans-serif; }
	body { color: #222; font-size: 11px; }
	.kwt { border: 1.5px solid #1f2d5a; border-radius: 8px; padding: 18px 22px; }
	.head { text-align: center; border-bottom: 2px solid #1f2d5a; padding-bottom: 8px; margin-bottom: 12px; }
	.head .title { font-size: 18px; font-weight: bold; color: #1f2d5a; letter-spacing: 1px; }
	.head .sub { font-size: 10px; color: #6b7891; }
	table.info { width: 100%; border-collapse: collapse; }
	table.info td { padding: 5px 4px; vertical-align: top; }
	table.info td.lbl { width: 34%; color: #6b7891; }
	table.info td.sep { width: 3%; }
	.amt-box { margin-top: 12px; padding: 10px 14px; background: #f4f6fb; border-radius: 6px; }
	.amt-box .nom { font-size: 20px; font-weight: bold; color: #1f2d5a; }
	.amt-box .terbilang { font-style: italic; color: #444; margin-top: 2px; }
	.foot { margin-top: 22px; font-size: 9px; color: #6b7891; text-align: center; }
	.paid { display: inline-block; border: 2px solid #1e8e5a; color: #1e8e5a; font-weight: bold;
		padding: 3px 12px; border-radius: 6px; transform: rotate(-4deg); font-size: 13px; }
</style>
</head>
<body>
<div class="kwt">
	<div class="head">
		<div class="title">KWITANSI PEMBAYARAN</div>
		<div class="sub">Easton Park Residence &mdash; Jatinangor</div>
	</div>

	<table class="info">
		<tr>
			<td class="lbl">No. Kwitansi</td><td class="sep">:</td>
			<td><strong><?php echo html_escape($bayar->kwt); ?></strong></td>
		</tr>
		<tr>
			<td class="lbl">Sudah terima dari</td><td class="sep">:</td>
			<td><?php echo html_escape($pemilik->nama ?? '-'); ?>
				&nbsp;<strong>( <?php echo html_escape($unit->kode ?? '-'); ?> )</strong></td>
		</tr>
		<tr>
			<td class="lbl">Cara bayar</td><td class="sep">:</td>
			<td><?php echo html_escape($via); ?></td>
		</tr>
		<tr>
			<td class="lbl">Tanggal pembayaran</td><td class="sep">:</td>
			<td><?php echo html_escape($this->apl->tgl_format($bayar->tanggal, 5)); ?></td>
		</tr>
		<tr>
			<td class="lbl">Untuk pembayaran</td><td class="sep">:</td>
			<td><?php echo html_escape($bayar->ket); ?></td>
		</tr>
	</table>

	<div class="amt-box">
		<div class="nom">Rp <?php echo number_format((float) $bayar->jumlah, 0, ',', '.'); ?></div>
		<div class="terbilang"><?php echo html_escape(ucwords(trim($terbilang))); ?> Rupiah</div>
	</div>

	<div style="margin-top:16px; text-align:right;">
		<span class="paid">LUNAS</span>
	</div>

	<div class="foot">
		Kwitansi ini sah tanpa tanda tangan basah &mdash; diterbitkan otomatis oleh sistem Portal EPR.<br>
		Keterangan lebih lanjut hub. (022) 7780188 &middot; eastonparkresidence.finance@gmail.com
	</div>
</div>
</body>
</html>
