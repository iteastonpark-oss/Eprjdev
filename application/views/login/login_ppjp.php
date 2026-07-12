<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/15/2016
 * Time: 9:06 AM
 */
?>

<div class="row justify-content-center mt--5">

	<div class="col-md-4 col-sm-6">
		<div class="card bg-secondary shadow ">

			<div class="card-body">
				<div class="card-title text-center text-muted font-weight-bold">HALAMAN LOGIN VENDOR</div>
				<hr>
				<form action="<?php echo site_url('login/login_ppjp_act'); ?>" method="post">
					<div class="form-group">
						<label class="control-label text-dark">Username</label>
						<div class="input-group">
							<input type="text"
								   class="form-control input-sm"
								   name="username" placeholder="Masukan Username" required>
							<div class="input-group-prepend">
                                <span class="input-group-text">
                                <i class="fa fa-envelope"></i></span>
							</div>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label text-dark">Password</label>
						<span class="input-group-btn"></span>
						<div class="input-group">
							<input type="password"
								   class="form-control input-sm"
								   name="password" placeholder="Masukan Password" required>
							<div class="input-group-prepend">
                                <span class="input-group-text">
                                <i class="fa fa-key"></i></span>
							</div>
						</div>
					</div>
					<hr>
					<button type="submit"
							class="btn btn-primary pull-right"><i class="fa fa-sign-in"></i> Login
					</button>

				</form>


			</div>
		</div>

	</div>
</div>
