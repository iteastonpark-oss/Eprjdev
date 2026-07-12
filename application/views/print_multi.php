<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 9/22/2016
 * Time: 9:30 AM
 */

$this->apl = new Apl();
?>

<title><?php time() . " CetakKonservasi-" . explode(',', $id); ?></title>

<script type="text/javascript">
	var is_chrome = function () {
		return Boolean(window.chrome);
	}
	window.onload = function () {
		if (is_chrome) {
			/*
			 * These 2 lines are here because as usual, for other browsers,
			 * the window is a tiny 100x100 box that the user will barely see.
			 * On Chrome, it needs to be big enough for the dialogue to be read
			 * (NB, it also includes a page preview).
			*/
			window.moveTo(0, 0);
			window.resizeTo(640, 480);

			// This line causes the print dialogue to appear, as usual:
			//window.print();

			/*
			 * This setTimeout isn't fired until after .print() has finished
			 * or the dialogue is closed/cancelled.
			 * It doesn't need to be a big pause, 500ms seems OK.
			*/
			setTimeout(function () {
				//window.close();
			}, 500);
		} else {
			// For other browsers we can do things more briefly:
			//window.print();
			//window.close();
		}
	}
	/*
	window.onload = function () {
		window.print();
		window.close();
	}
	*/
</script>

<?php
$this->load->view('layout/header');
?>

<link type="text/css" href="<?php echo base_url('assets/paper-css-master/paper.css'); ?>" rel="stylesheet">

<style>
	@page {
		size: A3
	}

	table {
		font-size: 10pt
	}
</style>
<?php
$noinv = explode(',', $id);

for ($i = 0; $i < count($noinv); $i++) {
	//echo $noinv[$i] . '<br>';

	$d = $this->apl->getSelectedData("konservasi", array('id_konservasi' => $noinv[$i]))->row();
	$k = $this->apl->getSelectedData("koleksi", array('id_koleksi' => $d->id_koleksi))->row();
	?>

	<body class="A3">

	<section class="sheet p-5">

		<?php
		require_once 'admin/konservasi/lihat.php';
		?>
		<!--
		<style>
			td {
				white-space: normal !important;
				word-wrap: break-word;
			}
		</style>
		<table class="table table-borderless table-sm card-body wrap">
			<tr>
				<td colspan="6">
					<hr class="my-4"/>

					<h6 class="heading-small text-muted">Informasi Koleksi</h6>

				</td>
			</tr>
			<tr>
				<th class="pull-right">Nama Koleksi</th>
				<td colspan="5"><?php echo $k->nama; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Lokasi/Ruangan</th>
				<td colspan="5" style="white-space: normal !important;
  word-wrap: break-word;"><?php echo $this->apl->get_nilai_pilih("kategori_sub", "nama", "id_sub=" . $k->id_lokasi); ?></td>
			</tr>
			<tr>
				<td colspan="6">
					<h6 class="heading-small text-muted">Ukuran</h6>

				</td>
			</tr>
			<tr>
				<th class="pull-right">Panjang</th>
				<td><?php echo $k->panjang . " CM"; ?></td>

				<th class="pull-right">Lebar</th>
				<td><?php echo $k->lebar . " CM"; ?></td>
				<th class="pull-right">Tinggi</th>
				<td><?php echo $k->tinggi . " CM"; ?></td>

			</tr>
			<tr>
				<th class="pull-right">Tebal</th>
				<td><?php echo $k->tebal . " CM"; ?></td>

				<th class="pull-right">Diameter</th>
				<td><?php echo $k->diameter . " CM"; ?></td>
				<th class="pull-right">Berat</th>
				<td><?php echo $k->berat . " KG"; ?></td>
			</tr>


			<tr>
				<td colspan="6">
					<hr class="my-4"/>
					<h6 class="heading-small text-muted">Perawatan</h6>

				</td>
			</tr>

			<tr>
				<th class="pull-right">Uji Bahan Perawatan</th>
				<td><?php echo $d->uji_bahan_perawatan; ?></td>
				<th class="pull-right">Alat Perawatan</th>
				<td><?php echo $d->alat_perawatan; ?></td>
				<th class="pull-right">Bahan Perawatan</th>
				<td><?php echo $d->bahan_perawatan; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Metode Perawatan</th>
				<td><?php echo $d->metode_perawatan; ?></td>
				<th class="pull-right">Uraian Perawatan</th>
				<td colspan="3"><?php echo $d->uraian_perawatan; ?></td>
			</tr>
			<tr>
				<td colspan="6">
					<hr class="my-4"/>
					<h6 class="heading-small text-muted">Pengawetan</h6>

				</td>
			</tr>

			<tr>
				<th class="pull-right">Uji Bahan Pengawetan</th>
				<td><?php echo $d->uji_bahan_pengawetan; ?></td>
				<th class="pull-right">Alat Pengawetan</th>
				<td><?php echo $d->alat_pengawetan; ?></td>
				<th class="pull-right">Bahan Pengawetan</th>
				<td><?php echo $d->bahan_pengawetan; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Metode Pengawetan</th>
				<td><?php echo $d->metode_pengawetan; ?></td>
				<th class="pull-right">Uraian Pengawetan</th>
				<td colspan="3"><?php echo $d->uraian_pengawetan; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Kondisi Akhir</th>
				<td colspan="5"><?php echo $d->kondisi_akhir; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Rekomendasi Hasil</th>
				<td colspan="5"><?php echo $d->rekomendasi_hasil; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Catatan</th>
				<td colspan="5"><?php echo $d->ket; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Petugas</th>
				<td colspan="5"><?php echo $d->petugas; ?></td>
			</tr>
			<tr>
				<th class="pull-right">Gambar</th>
				<td colspan="5">
					<div class="row">
						<?php
		foreach ($this->apl->getSelectedData("konservasi_file"
				, array('tipe' => 1, 'hapus' => 0, 'id_konservasi' => $d->id_konservasi))->result() as $g) {
			?>
							<div class="col-md-2">
								<?php

			echo $this->upload_model->tampil_gambar_new_tab($g->file
					, "....", "konservasi");
			?>
							</div>
							<?php
		}
		?>
					</div>
				</td>
			</tr>
			<tr>
				<th class="pull-right">Link Video</th>
				<td colspan="5">
					<?php
		foreach ($this->apl->getSelectedData("konservasi_file"
				, array('tipe' => 2, 'hapus' => 0, 'id_konservasi' => $d->id_konservasi))->result() as $g) {
			?>
						<a target="_blank"
						   href="<?php echo $g->file; ?>">
							<?= $g->file; ?>
						</a>    <br>        <?php
		}
		?>
				</td>
			</tr>
			<tr>
				<th class="pull-right">Dokumen</th>
				<td colspan="5">

					<?php
		foreach ($this->apl->getSelectedData("konservasi_file"
				, array('tipe' => 3, 'hapus' => 0, 'id_konservasi' => $d->id_konservasi))->result() as $g) {
			?>
						<a target="_blank"
						   href="<?php echo base_url('upload/konservasi/' . $g->file); ?>">
							<?= $g->file; ?>
						</a>    <br>        <?php
		}
		?>

				</td>
			</tr>
		</table>
		-->
	</section>
	</body>
	<?php
}
//die();

?>

