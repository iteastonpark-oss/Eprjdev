<main id="main">

	<!-- ======= Breadcrumbs ======= -->
	<div class="breadcrumbs">
		<div class="page-header d-flex align-items-center" style="background-image: url('');">
			<div class="container position-relative">

				<div class="row d-flex justify-content-center">
					<div class="col-lg-6 text-center">
						<h2>Rekruitment</h2>
						<p>Semua Artikel & Konten Tentang EPR Jatinangor</p>

						<ul class=" text-center">
							<?php
							echo '<div class="">';
							echo '<a class="btn btn-warning m-1" href="' . site_url('rekrutmen') . '">All  <!-- <span>(25)</span>--></a>';

							foreach ($kategori as $k) {

								echo '<a class="btn btn-warning m-1" href="' . site_url('rekrutmen/category/' . $k->id_kategori) . '">' . $k->nama . ' <!-- <span>(25)</span>--></a>';
							}
							echo '</div>';
							?>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<nav>
			<div class="container">
				<ol>
					<li><a href="<?= site_url(); ?>">Home</a></li>
					<li>Blog</li>
				</ol>
			</div>
		</nav>
	</div><!-- End Breadcrumbs -->

	<!-- ======= Blog Section ======= -->
	<section id="blog" class="blog">
		<div class="container" data-aos="fade-up">
			<div class="row gy-4 posts-list">
				<?php
				foreach ($post as $p) {
				?>
					<div class="col-xl-4 col-md-6">
						<a href="<?= site_url('rekrutmen/details/' . $p->slug . '?id=' . $p->id_post); ?>">
							<article>
								<div class="post-img">
									<img src="<?= $this->upload_model->link($p->thumb, "post"); ?>"
										alt="" class="img-fluid w-100">
								</div>
								<p class="post-category"><?= $p->kategori; ?></p>
								<h2 class="title">
									<?= $p->judul; ?>
								</h2>
								<div class="d-flex align-items-center">
									<img src="<?= base_url('assets/web/assets/img/blog/blog-author.jpg'); ?>" alt=""
										class="img-fluid post-author-img flex-shrink-0">
									<div class="post-meta">
										<p class="post-author-list">Penulis</p>
										<p class="post-date">
											<time datetime="2022-01-01"><?= $p->tm; ?></time>
										</p>
									</div>

								</div>
							</article>
						</a>
					</div><!-- End post list item -->
				<?php
				}
				for ($i = 0; $i < 6; $i++) {
				?>

				<?php
				}
				?>

			</div><!-- End blog posts list -->

			<div class="blog-pagination">
				<ul class="justify-content-center">
					<?php

					for ($i = 1; $i <= $pages; $i++) { ?>
						<li class="<?= ($i == $halaman) ? 'active' : ''; ?>">
							<a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
						</li>
					<?php } ?>
				</ul>
			</div><!-- End blog pagination -->

		</div>
	</section><!-- End Blog Section -->

</main><!-- End #main -->