<?php
$this->db2 = $this->load->database('database_kedua', TRUE);
?>
<main id="main">

	<!-- ======= Breadcrumbs ======= -->
	<div class="breadcrumbs">
		<div class="page-header d-flex align-items-center" style="background-image: url('');">
			<div class="container position-relative">

				<div class="row d-flex justify-content-center">
					<div class="col-lg-6 text-center">
						<h2>Rental</h2>
						<p>Daftar Titip Sewa Unit EPR Jatinangor</p>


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
				foreach ($sewa as $s) {
					//$berkas=$this->db2->get_where("sewa_berkas",array('id_sewa'=>$s->id_sewa,'hapus'=>0))->row();
					?>
					<div class="col-xl-4 col-md-6">
						<a href="<?= site_url('rental/details/' . $s->id_bast); ?>">
							<article>
								<div class="post-img">
									<img src=""
										 alt="" class="img-fluid w-100">
								</div>
								<h2 class="title">
									<?= $s->unit; ?>
								</h2>

							</article></a>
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
