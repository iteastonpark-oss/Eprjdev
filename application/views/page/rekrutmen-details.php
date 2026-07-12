<main id="main">

	<!-- ======= Breadcrumbs ======= -->
	<div class="breadcrumbs">
		<!--
		<div class="page-header d-flex align-items-center" style="background-image: url('');">
			<div class="container position-relative">
				<div class="row d-flex justify-content-center">
					<div class="col-lg-6 text-center">
						<h2>Blog Details</h2>
						<p>Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas
							consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi ratione
							sint. Sit quaerat ipsum dolorem.</p>
					</div>
				</div>
			</div>
		</div>
		-->
		<nav>
			<div class="container">
				<ol>
					<li><a href="<?= site_url(); ?>">Home</a></li>
					<li>Rekrutmen Details</li>
				</ol>
			</div>
		</nav>
	</div><!-- End Breadcrumbs -->
	<!-- ======= Blog Details Section ======= -->
	<section id="blog" class="blog">
		<div class="container" data-aos="fade-up">


			<article class="blog-details">

				<div class="post-img">
					<img src="<?= $this->upload_model->link($post->banner, "post"); ?>"
						alt="" class="img-fluid w-100">
				</div>

				<h2 class="title"><?= $post->judul; ?></h2>

				<div class="meta-top">
					<ul>
						<!--
						<li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="blog-details.html">John Doe</a></li>
						-->
						<li class="d-flex align-items-center"><i class="bi bi-clock"></i>
							<a href="#">
								<time datetime="2020-01-01"><?= $this->apl->tgl_format($post->tanggal, 1); ?></time>
							</a>

						</li>
					</ul>
				</div><!-- End meta top -->

				<div class="content">
					<?= $post->body; ?>
				</div><!-- End post content -->

				<div class="meta-bottom">
					<i class="bi bi-folder"></i>
					<ul class="cats">
						<li>
							<a href="<?= site_url('blog/category/' . $post->id_kategori); ?>"><?= $post->kategori; ?></a>
						</li>


					</ul>

					<i class="bi bi-people"></i>
					<ul class="cats">
						<li>
							<?= $visit; ?></li>
					</ul>
					<!--
					<i class="bi bi-tags"></i>
					<ul class="tags">
						<li><a href="#">Creative</a></li>
						<li><a href="#">Tips</a></li>
						<li><a href="#">Marketing</a></li>
					</ul>
					-->
					<ul class="tags">
						<?php
						if ($this->session->login) {
							if ($this->session->tipe == 'admin') {
						?>

								<li>
									<a href="<?= site_url('post/edit?id=' . $this->input->get('id')); ?>"
										target="_blank">
										Edit</a>


								</li>

						<?php
							}
						}
						?>
						<li>
							<?php
							if (!empty($pemenang)) {
								// Ada record
							?>
								<a href="#"
									class="btn btn-success text-white">Lelang Selesai</a>
							<?php
							} else {
								// Tidak ada record
							?>

								<a href="<?= site_url('rekrutmen/submit/' . $slug . '?id=' . $_GET['id']); ?>"
									class="btn btn-warning"><i class="fa fa-plus"></i> Ikut Lelang</a>
							<?php
							}
							?>

							<button type="button" class="btn btn-primary btn-pemenang" data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="<?= $post->id_post; ?>">
								<i class="fa fa-trophy text-white"></i> Pemenang Lelang
							</button>

						</li>
					</ul>
				</div><!-- End meta bottom -->


			</article><!-- End blog post -->


		</div>
		<!-- Button trigger modal -->


		<!-- Modal -->
		<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Pemenang Lelang</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						...
					</div>
					<div class="modal-footer">
						<button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>
	</section><!-- End Blog Details Section -->

</main><!-- End #main -->
<!-- jQuery 3.3.1 -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Argon CSS -->
<script>
	$(document).ready(function() {
		// Event click untuk semua tombol dengan class .btn-pemenang
		$(document).on('click', '.btn-pemenang', function() {
			var id = $(this).data('id'); // Ambil data-id dari tombol

			// Tampilkan modal
			$('#exampleModal').modal('show');

			// Isi modal sementara
			$('.modal-body').html('<p class="text-center text-muted">Memuat data...</p>');

			// Kirim AJAX ke server
			$.ajax({
				url: '<?= base_url("rekrutmen/get_data_pemenang") ?>',
				type: 'POST',
				data: {
					id: id
				},
				success: function(response) {
					$('.modal-body').html(response);
				},
				error: function() {
					$('.modal-body').html('<p class="text-danger text-center">Gagal memuat data.</p>');
				}
			});
		});
	});
</script>