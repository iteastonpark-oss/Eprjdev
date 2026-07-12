<main id="main">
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
					<li>Rental Details</li>
				</ol>
			</div>
		</nav>
	</div><!-- End Breadcrumbs -->

	<!-- ======= Portfolio Section ======= -->
	<section id="portfolio" class="portfolio sections-bg">
		<div class="container" data-aos="fade-up">
			<article class="blog-details">

				<div class="post-img">
					<!--
						<img src="<?= $this->upload_model->link($post->banner, "post"); ?>"
							 alt="" class="img-fluid w-100">
						-->
				</div>
				<h3 class="title">SEWA UNIT <?= $sewa->unit; ?></h3>
				<div class="content">
					<table class="table table-striped table-borderless">
						<tr>
							<td>Tipe</td>
							<td><?= $unit->tipe; ?></td>
						</tr>
						<tr>
							<td>Luas</td>
							<td><?= $unit->luas; ?></td>
						</tr>
						<tr>
							<td>Hp. / Wa</td>
							<td><?= $sewa->hp; ?></td>
						</tr>
					</table>
					<hr>
					<h3>Deskripsi</h3>
					<?= nl2br(htmlspecialchars($sewa->ket)) ?>
				</div><!-- End post content -->
				<hr>
				<h3>Foto</h3>

				<div class="portfolio-isotope" data-portfolio-filter="*" data-portfolio-layout="masonry"
					 data-portfolio-sort="original-order" data-aos="fade-up" data-aos-delay="100">


					<div class="row gy-4 portfolio-container">
						<?php
						foreach ($berkas as $b) {
							?>
							<div class="col-xl-4 col-md-6 portfolio-item">
								<div class="portfolio-wrap">
									<img src="https://bms.eprjatinangor.com/upload/sewa/<?= $b->file; ?>"
										 class="img-fluid">
								</div>
							</div><!-- End Portfolio Item -->
						<?php } ?>
					</div><!-- End Portfolio Container -->
				</div>
			</article>


		</div>
	</section><!-- End Portfolio Section -->

</main><!-- End #main -->
