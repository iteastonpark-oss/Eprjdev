<a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
   aria-expanded="false">
	<?php
	$total_baca = $this->home_model->getNotifikasiBelumBaca();
	?>
	<i class="fa fa-bell-o text-neutral">
		<?= ($total_baca > 0) ? '<span class="badge badge-info badge-neutral mt-3">' . $total_baca . '</span>' : ''; ?>

	</i>
</a>
<div class="dropdown-menu dropdown-menu-xl dropdown-menu-right py-0 overflow-hidden">
	<!-- Dropdown header -->
	<div class="px-3 py-3">
		<h6 class="text-sm text-muted m-0">Kamu Mempunyai <strong class="text-primary">-</strong>
			Pemberitahuan.</h6>
	</div>
	<!-- List group -->
	<div class="list-group list-group-flush">
		<?php
		$not = $this->home_model->getNotifikasiAlert()->get()->result();
		foreach ($not as $n) {
			?>
			<a href="#modal_form" data-id="<?= $n->id; ?>" data-toggle="modal"
			   class="notif list-group-item list-group-item-action">
				<div class="row align-items-center">
					<div class="col-auto">
						<!-- Avatar -->
						<?php
						echo $this->upload_model->tampil_gambar_basic($n->gambar, "", "koleksi",
								'width="40px" height="40px" class="avatar rounded-circle"');
						?>
					</div>
					<div class="col ml--2">
						<div class="d-flex justify-content-between align-items-center">
							<div>
								<h4 class="mb-0 text-sm"><?= $n->tipe; ?></h4>
							</div>
							<div class="text-right text-muted">
								<small><?= $n->tm; ?></small>
								<br>
								<?= ($n->baca == '0')
										? '<span class="btn btn-sm btn-warning"> Belum dibaca</span>'
										: '<span class="btn btn-sm btn-success"> Terbaca</span>';
								?>
							</div>
						</div>
						<p class="text-sm mb-0"><?= $n->nama; ?></p>
					</div>
				</div>
			</a>

			<?php
		}
		?>

	</div>
	<!-- View all -->
	<a href="<?= site_url('notifikasi'); ?>"
	   class="dropdown-item text-center text-primary font-weight-bold py-3">Lihat Semua</a>
	<script>
		$(document).on("click", '.notif', function (e) {

			id = $(this).data("id");
			$('#modal_form').modal('show');
			$('#btnSave').html("").hide();
			$('#btnClose').html("Ok").show();

			$('#form')[0].reset(); // reset form on modals
			var url = "<?php echo site_url('notifikasi/lihat/') ?>" + id;
			$('.modal-title').text("Detail"); // Set title to Bootstrap modal title
			$.post(
					url,
					function (data) {
						$("#page-view").html(data).show();
						notifikasi();
					}
			);

		});
	</script>
</div>
