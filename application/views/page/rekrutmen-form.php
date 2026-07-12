<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="en">
<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:58 PM
 */
//header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");


//header_remove('Cache-Control');

$pesan = new Pesan();
$this->pesan = new Pesan();
$tombol = new Tombol();
$this->tombol = new Tombol();
$apl = new Apl();
$this->apl = new Apl();

$dropdown_model = new Dropdown_Model();
$this->dropdown_model = new Dropdown_Model();

$this->load->view('layout/header');
?>

<nav class="navbar navbar-top navbar-expand navbar-dark
bg-primary border-bottom py-2 bg-ransparent">

	<div class="container-fluid">
		<div class="collapse navbar-collapse" id="navbarSupportedContent">
			<a class="h4 mb-0 py-0 text-white text-uppercase d-none d-lg-inline-block"
			   href="<?php echo site_url(''); ?>">
				<p><small>CMS</small></p>
			</a>

			<ul class="navbar-nav align-items-center ml-md-auto">
				<li class="nav-item d-xl-none">
					<!-- Sidenav toggler -->
					<div class="pr-3 sidenav-toggler sidenav-toggler-dark" data-action="sidenav-pin"
						 data-target="#sidenav-main">
						<div class="sidenav-toggler-inner">
							<span class="navbar-toggler-icon"></span>
						</div>
					</div>
				</li>
			</ul>

			<?php if ($this->session->login) { ?>


				<!-- Navbar links -->
				<ul class="navbar-nav align-items-center ml-auto ml-md-0">

					<div id="notifikasi"></div>
					<li class="nav-item dropdown">
						<a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
						   aria-expanded="false">
							<div class="media align-items-center">
								<span class="avatar avatar-sm bg-info rounded-circle">
									<i class="fa fa-user fa-2x"></i>
								</span>
								<div class="media-body ml-2 d-none d-lg-block">
									<span class="mb-0 text-sm  font-weight-bold">
										<?php echo $this->session->username; ?></span>
								</div>
							</div>
						</a>
						<div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
							<div class=" dropdown-header noti-title">
								<h6 class="text-overflow m-0">Welcome!</h6>
							</div>
							<a class="dropdown-item" href="<?php echo site_url('profil'); ?>"><i class="fa fa-edit"></i>
								Profil</a>
							<a class="dropdown-item" href="<?php echo site_url('login/logout'); ?>"><i
										class="fa fa-sign-out"></i> Log Out</a>
						</div>
					</li>
				</ul>


			<?php } ?>

		</div>
	</div>
</nav>
<!-- Topnav -->


<div class="header bg-primary pb-6">
	<div class="container-fluid">

		<br>
		<div class="header-body">
			<div class="row align-items-center py-1">
				<div class="col-lg-6 col-7">

					<?php
					if ($this->session->login) {

						?>
						<h6 class="h2 text-white d-inline-block mb-0">
							<?php echo ucwords((isset($judul)) ? $judul : 'Building Management System'); ?></h6>

					<?php } else {
						echo '<br><br>';
					} ?>
				</div>
				<div class="col-lg-6 col-5 text-right">
					<?php
					if ($this->session->login) {
						echo isset($tombol_view) ? $tombol_view : '<br>';
					}
					?>
				</div>

			</div>
		</div>

	</div>
</div>

<body class="bg bg-light">
<div class="container-fluid mt--4">

	<div class="card">
		<form action="<?= site_url('rekrutmen/actions'); ?>" method="post" enctype="multipart/form-data">
<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0">
            <i class="fa fa-building text-primary"></i> Form Pengajuan Tender ( <?= $post->judul; ?> )
        </h5>
    </div>

    <div class="card-body">

        <input type="hidden" name="id_post" value="<?= ($submit == 'edit') ? $d->id_post : $post->id_post; ?>">

        <!-- DATA PERUSAHAAN -->
        <h6 class="text-uppercase text-muted mb-3">Data Perusahaan</h6>

        <div class="row">

            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="perusahaan"
                        value="<?= ($submit == 'edit') ? ($d->perusahaan ?? '') : ''; ?>" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>No. Telp <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="no_telp"
                        value="<?= ($submit == 'edit') ? ($d->no_telp ?? '') : ''; ?>" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>PIC <span class="text-danger">*</span></label>
                    <input type="text" class="form-control"
                           name="pic"
                           value="<?= ($submit == 'edit') ? ($d->pic ?? '') : ''; ?>"
                           required>
                    <small class="text-muted"></small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Alamat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="alamat"
                        value="<?= ($submit == 'edit') ? ($d->alamat ?? '') : ''; ?>" required>
                </div>
            </div>

        </div>

        <hr>

        <!-- DOKUMEN WAJIB -->
        <h6 class="text-uppercase text-muted mb-3">Dokumen Wajib Upload</h6>

        <div class="row">

            <?php
            $requiredFiles = [
                'Akte Perusahaan (PT/CV)' => 'akte_file',
                'Profil Perusahaan' => 'profil_file',
                'NPWP Perusahaan' => 'npwp_file',
                'NPWP Pimpinan Perusahaan' => 'npwp_pimpinan_file',
                'NIB File' => 'nib_file',
                'KBLI File Sesuai Bidang' => 'kbli_file',
                'Sertifikat Badan Usaha (SBU) Aktif, Sesuai Bidang' => 'sbu_file',
                'Sertifikat Kompetensi Kerja (SKK), Sesuai Bidang' => 'skk_file',
                'Surat Dukungan Distributor Resmi' => 'distributor_file',
                'Dokumen Penawaran dan dokumen lainnya' => 'penawaran_file'
            ];

            foreach ($requiredFiles as $label => $name):
            ?>

            <div class="col-md-6">
                <div class="form-group">
                    <label><?= $label ?> <span class="text-danger">*</span></label>
                    <input type="file"
                           name="<?= $name ?>"
                           class="form-control-file"
                           accept=".pdf,.jpg,.jpeg,.png"
                           required>
                </div>
            </div>

            <?php endforeach; ?>

        </div>

        <hr>

        <div class="form-group">
            <label>Keterangan Tambahan</label>
            <textarea name="body" class="form-control" rows="4"
                placeholder="Tambahkan keterangan jika diperlukan..."><?= ($submit == 'edit') ? ($d->body ?? '') : ''; ?></textarea>
        </div>
        <div class="form-group">
            <p>
                [ PEMBERITAHUAN ]
                <br>
                Bagi Bpk/Ibu atau perusahaan yang telah mendaftar dan memenuhi aspek LEGALITAS sesuai KAK <br>silakan hadir pada jadwal Aanwijzing. <br>
- Tempat : Ruang Meeting GF Lobby EPRJ<br>
- Waktu : 10:00 WIB
<br>
Jl. Raya Jatinangor No.78, Cibeusi, Kec. Jatinangor,<br>
Kabupaten Sumedang, Jawa Barat 45363
            </p>
        </div>

    </div>

    <div class="card-footer bg-white text-right">
        <button type="submit" class="btn btn-warning">
            <i class="fa fa-save"></i> Submit Pengajuan
        </button>
    </div>

</div>
</form>
	</div>
</div>
</body>
<script>


	$('#input-kerjasama').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-kerjasama').html(fileName);
			}
		}
	});


	$('#input-nib').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-nib').html(fileName);
			}
		}
	});
	$('#input-ktp').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-ktp').html(fileName);
			}
		}
	});

	$('#input-npwp').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-npwp').html(fileName);
			}
		}
	});

	$('#input-penawaran').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-penawaran').html(fileName);
			}
		}
	});

	$('#input-kbli').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-kbli').html(fileName);
			}
		}
	});

	$('#input-profil').on('change', function () {
		let fileName = Array.from(this.files).map(x => x.name).join(', ')

		var size = $(this)[0].files[0].size;
		var extension = $(this).val().replace(/^.*\./, '');

		var acceptedFiles = ["pdf"];
		var isAcceptedImageFormat = ($.inArray(extension, acceptedFiles)) != -1;

		if (!isAcceptedImageFormat) {
			alert("Hanya format yang diizinkan : " + acceptedFiles.join(', '));
			this.value = "";
			return false;
		} else {
			if (size > 2097152) {
				/*1048576-1MB(You can change the size as you want)*/
				alert("Ukuran file terlalu besar! Harap unggah kurang dari 2MB");
				this.value = "";
				return false;
			} else {
				$(this).next('#label-profil').html(fileName);
			}
		}
	});


</script>
