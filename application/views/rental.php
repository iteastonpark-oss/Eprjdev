<main id="main">

	<!-- ======= Breadcrumbs ======= -->
	<div class="breadcrumbs">
		<div class="page-header d-flex align-items-center" style="background-image: url('');">
			<div class="container position-relative">

				<div class="row d-flex justify-content-center">
					<div class="col-lg-6 text-center">
						<h2>Rental</h2>
						<p>Daftar Unit yang titip sewa ke Building Management</p>

					</div>
				</div>
			</div>
		</div>
		<nav>
			<div class="container">
				<ol>
					<li><a href="<?= site_url(); ?>">Home</a></li>
					<li>Rental</li>
				</ol>
			</div>
		</nav>
	</div><!-- End Breadcrumbs -->

	<!-- ======= Blog Section ======= -->
	<section id="blog" class="blog">
		<div class="container" data-aos="fade-up">
			<div class="row gy-4 posts-list">
				<?php
				
				foreach ($sewa as $s) {
					$unit = $this->db2->select('`db_unit`.`kode`,
  `db_unit`.`tipe`,
  `db_unit`.`luas`,
  `bast`.`id_bast`')->from('bast')->join('db_unit', '`bast`.`id_unit` = `db_unit`.`id_unit`')
							->where(array('id_bast' => $s->id_bast))->get()->row();
					$gambar=$this->db2->get_where("sewa_berkas",array('id_sewa'=>$s->id_sewa))->limit(1);
					?>
					<div class="col-xl-4 col-md-6">
						<a href="<?= site_url('rental/details/' . $s->id_bast); ?>">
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
							<a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
					<?php } ?>
				</ul>
			</div><!-- End blog pagination -->

		</div>
	</section><!-- End Blog Section -->

</main><!-- End #main -->
