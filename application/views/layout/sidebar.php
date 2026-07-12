<?php
/**
 * Created by PhpStorm.
 * User: 2kangs
 * Date: 1/22/2019
 * Time: 6:48 PM
 */
?>

<nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white"
	 id="sidenav-main">
	<div class="scrollbar-inner">
		<!-- Brand -->
		<div class="sidenav-header d-flex align-items-center">
			<a class="navbar-brand text-black-50" href="<?= site_url(); ?>">
				<span class="font-weight-bold">CMS</span>
			</a>
			<div class="ml-auto">
				<!-- Sidenav toggler -->
				<div class="sidenav-toggler d-none d-xl-block" data-action="sidenav-unpin"
					 data-target="#sidenav-main">
					<div class="sidenav-toggler-inner">
						<i class="sidenav-toggler-line"></i>
						<i class="sidenav-toggler-line"></i>
						<i class="sidenav-toggler-line"></i>
					</div>
				</div>
			</div>

		</div>
		<div class="navbar-inner">
			<!-- Collapse -->
			<div class="collapse navbar-collapse" id="sidenav-collapse-main">
				<ul class="navbar-nav">
					<?php
					if ($this->session->userdata('login')) {
						$menu = $this->apl->tampil_segment();
						$result = $this->db->from('admin_menu')->where(array('parent' => 0, 'active' => 1, 'status' => "menu1",))
								//->where("id IN (" . implode(',', $this->login_model->user_menu()) . ")")
								->order_by('urut ASC')->get();
						foreach ($result->result() as $menu2) {
							$parent = $this->apl->get_nilai_pilih("admin_menu", "parent", array('site_url' => $menu));
							$active_ = (site_url($menu2->site_url) == site_url($menu) || ($parent == $menu2->id)) ? 'active' : '';
							$active_warna = (site_url($menu2->site_url) == site_url($menu) || ($parent == $menu2->id)) ? 'bg-gradient-light' : '';
							$show = (site_url($menu2->site_url) == site_url($menu) || ($parent == $menu2->id)) ? 'show' : '';
							$expand = (site_url($menu2->site_url) == site_url($menu) || ($parent == $menu2->id)) ? 'true' : '';
							if ($menu2->site_url == '#') { ?>
								<li class="nav-item">
									<a class="nav-link <?= $active_; ?> text-gray-dark  pb-1"
									   href="#<?php echo $menu2->menu . $menu2->id; ?>" data-toggle="collapse"
									   role="button" aria-expanded="<?= $expand; ?>" aria-controls="navbar-dashboards">
										<i class="fa fa-<?= $menu2->icon; ?> text-primary"></i>
										<span class="nav-link-text ml-2"><?= $menu2->menu; ?></span>
									</a>
									<div class="collapse <?= $show; ?>" id="<?= $menu2->menu . $menu2->id; ?>">
										<ul class="nav nav-sm flex-column">
											<?php
											$result3 = $this->db->from('admin_menu')
													->where(array("parent" => $menu2->id, 'active' => 1, 'status' => 'menu2'))
													//->where("id IN (" . implode(',', $this->login_model->user_menu()) . ")")
													->order_by('urut ASC')->get();
											$tampil = '';
											foreach ($result3->result() as $menu3) {
												$active = (site_url($menu3->site_url) == site_url($menu) || site_url($menu3->url_active)
														== site_url($menu)) ? 'active' : '';

												$warna_active = (site_url($menu3->site_url) == site_url($menu) || site_url($menu3->url_active)
														== site_url($menu)) ? 'blue' : 'light';
												if ($menu3->site_url == 'divider') { ?>
													<h6 class="navbar-heading text-muted py-2 ml-3"><span
																class="ml-4"><?= $menu3->menu; ?></span></h6>
												<?php } else { ?>
													<li class="nav-item ">
														<a href="<?= site_url($menu3->site_url); ?>"
														   class="nav-link <?= $active; ?>">
															<span>
																<?= $menu3->menu; ?>
																<?php
																/*
															if ($menu3->notifikasi != '0' && $active == 'active') {
																?>
																<badge class="bg-light badge badge-pill badge-primary">9</badge>
															<?php }
															*/
																?>
															</span>
															<div class="ml-auto">
																<i class="fa fa-<?= $menu3->icon; ?>
																	text-<?= $warna_active; ?> ml-auto"></i>

															</div>
														</a>


													</li>
												<?php }
											} ?>
										</ul>
									</div>
								</li>
							<?php } else {
								if ($menu2->site_url == 'divider') { ?>
									<!--
								<hr class="my-1 pb-0 text-primary">
									<h6 class="navbar-heading text-muted pb-0"><span class="ml-0"><?php echo $menu2->menu; ?></span></h6>

								-->

									<!-- Divider -->
									<hr class="my-3">
									<!-- Heading -->
									<h6 class="navbar-heading p-0 text-muted">
										<span class="docs-normal ml-4"><?php echo $menu2->menu; ?></span>
										<!--
										<span class="docs-mini"><?= substr($menu2->menu, 0, 1); ?></span>
								-->
									</h6>

								<?php } else { ?>
									<li class="nav-item ">
										<a class="nav-link <?php echo $active_; ?> text-gray-dark pb-1"
										   href="<?php echo site_url($menu2->site_url); ?>">
											<i class="fa fa-<?php echo $menu2->icon; ?> text-primary"></i>
											<span class="nav-link-text ml-2"><?php echo $menu2->menu; ?></span>

										</a>
									</li>
								<?php }
							}
						}
					}
					?>

					<li class="nav-item ">
						<a class="nav-link text-gray-dark pb-1"
						   href="<?php echo site_url(); ?>">
							<i class="fa fa-sign-out text-primary"></i>
							<span class="nav-link-text ml-2">Website</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</nav>

