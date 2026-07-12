
<main id="main">

	<!-- ======= Breadcrumbs ======= -->
	<div class="breadcrumbs">
		<div class="page-header d-flex align-items-center" style="background-image: url('');">
			<div class="container position-relative">

				<div class="row d-flex justify-content-center">
					<div class="col-lg-6 text-center">
						<h2><?= $p->nama;?></h2>
						<p><?= $p->ket;?></p>

					</div>
				</div>
			</div>
		</div>
	</div><!-- End Breadcrumbs -->



	<section id="blog" class="blog">
		<div class="container" data-aos="fade-up">

			<div class="content">
				<?= $p->body; ?>
			</div><!-- End post content -->


		</div>
	</section><!-- End Blog Details Section -->

</main><!-- End #main -->
