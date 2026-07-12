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
					<li>Blog Details</li>
				</ol>
			</div>
		</nav>
	</div><!-- End Breadcrumbs -->
	<!-- ======= Blog Details Section ======= -->
	<section id="blog" class="blog">
		<div class="container" data-aos="fade-up">

			<div class="row g-5">

				<div class="col-lg-8">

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
							<ul  class="cats">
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
							<?php
							if ($this->session->login) {
								if ($this->session->tipe == 'admin') {
									?>
									<ul class="tags">
										<li>
											<a href="<?= site_url('post/edit?id=' . $this->input->get('id')); ?>" target="_blank">
												Edit</a>
										</li>
									</ul>
									<?php
								}
							}
							?>
						</div><!-- End meta bottom -->

					</article><!-- End blog post -->


				</div>

				<div class="col-lg-4">

					<div class="sidebar">

						<div class="sidebar-item search-form">
							<h3 class="sidebar-title">Search</h3>
							<form action="<?= site_url('blog'); ?>" class="mt-3" method="get">
								<input type="text" name="q">
								<button type="submit"><i class="bi bi-search"></i></button>
							</form>
						</div><!-- End sidebar search formn-->

						<div class="sidebar-item categories">
							<h3 class="sidebar-title">Categories</h3>
							<ul class="mt-3">

								<?php
								echo '<li><a href="' . site_url('blog/category/0') . '">Tidak Berkategori <!-- <span>(25)</span>--></a></li>';
								foreach ($kategori as $k) {
									echo '<li><a href="' . site_url('blog/category/' . $k->id_kategori) . '">' . $k->nama . ' <!-- <span>(25)</span>--></a></li>';
								}
								?>
								<!--
								<li><a href="#">General <span>(25)</span></a></li>
								<li><a href="#">Lifestyle <span>(12)</span></a></li>
								<li><a href="#">Travel <span>(5)</span></a></li>
								<li><a href="#">Design <span>(22)</span></a></li>
								<li><a href="#">Creative <span>(8)</span></a></li>
								<li><a href="#">Educaion <span>(14)</span></a></li>
								-->
							</ul>
						</div><!-- End sidebar categories-->

						<div class="sidebar-item recent-posts">
							<h3 class="sidebar-title">Recent Posts</h3>

							<div class="mt-3">

								<?php
								foreach ($recent as $r) {
									?>

									<a href="<?= site_url('blog/details/' . $r->slug . '?id=' . $r->id_post); ?>">

										<div class="post-item mt-3">
											<img src="<?= $this->upload_model->link($r->thumb, "post"); ?>" alt=""
												 height="40px">
											<div>
												<h4>    <?= $r->judul; ?></h4>
												<time datetime="2020-01-01"><?= $this->apl->tgl_format($r->tm, 2); ?></time>

											</div>
										</div><!-- End recent post item-->
									</a>
									<?php
								}
								?>

							</div>

						</div><!-- End sidebar recent posts-->

						<!--
						<div class="sidebar-item tags">
							<h3 class="sidebar-title">Tags</h3>
							<ul class="mt-3">
								<li><a href="#">App</a></li>
								<li><a href="#">IT</a></li>
								<li><a href="#">Business</a></li>
								<li><a href="#">Mac</a></li>
								<li><a href="#">Design</a></li>
								<li><a href="#">Office</a></li>
								<li><a href="#">Creative</a></li>
								<li><a href="#">Studio</a></li>
								<li><a href="#">Smart</a></li>
								<li><a href="#">Tips</a></li>
								<li><a href="#">Marketing</a></li>
							</ul>
						</div>
						-->
						<!-- End sidebar tags-->

					</div><!-- End Blog Sidebar -->

				</div>
			</div>

		</div>
	</section><!-- End Blog Details Section -->

</main><!-- End #main -->
