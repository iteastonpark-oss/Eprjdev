<?php

/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 8/11/2016
 * Time: 10:34 AM
 */
?>
<?php
$controller = $this->uri->segment(1);
?>


<script src="<?php echo base_url('assets/ckeditor_4.10.0_standard/ckeditor/ckeditor.js') ?>"></script>

<div class="card">
	<form action="<?= site_url($controller . '/actions'); ?>" method="post" enctype="multipart/form-data">
		<div class="card-body">
			<input type="hidden" name="submit" value="<?= $submit; ?>">
			<input type="hidden" name="id_page" value="<?= ($submit == 'edit') ? $d->id_page : ''; ?>">
			<div class="form-group">
				<label for="">Nama</label>
				<input type="text" name="nama" class="form-control" id="judul"
					value="<?= ($submit == 'edit') ? $d->nama : ''; ?>">
			</div>

			<div class="form-group">
				<label for="">Slug</label>
				<input type="text" name="link" id="link" class="form-control"
					value="<?= ($submit == 'edit') ? $d->link : ''; ?>">
			</div>

			<div class="form-group">
				<label for="">body</label>
				<textarea name="body" id="editor"><?= ($submit == 'edit') ? $d->body : ''; ?></textarea>
			</div>
		</div>
		<div class="card-footer">
			<button type="submit" class="btn btn-warning float-right"><i class="fa fa-save"></i> Simpan Perubahan
			</button>
		</div>
	</form>
</div>
<script>
	$(document).ready(function() {
		$('#nama').on('keyup', function() {
			//alert('key up');
			var link = $(this).val().toLowerCase();
			//slug=slug.replace(" ","-");

			var replace = link.split(' ').join('-');
			document.getElementById("link").value = replace;
		});
	});

	CKEDITOR.replace('editor', {

		height: 260,
		//width: 960,
		removeButtons: 'PasteFromWord',
		//extraPlugins: "N1ED-editor",
		//apiKey: "C48EDFLT",
		//skin: "n1theme", // own CKEditor theme, included into ZIP
		//removePlugins: "iframe", // N1ED needs IFrame plugin to be removed, it has own support of iframes

		Flmngr: {
			urlFileManager: 'https://eprjatinangor.com/fileManager/flmngr-blog.php',
			urlFile: 'https://eprjatinangor.com/upload',

		},


		// Allow pasting any content.
		allowedContent: true,

		//toolbar: [['Upload', 'Flmngr', 'ImgPen']],
		//height: 260,
		//skin: "n1theme",
		filebrowserUploadUrl: "<?php echo site_url('post/ck_upload'); ?>",
		filebrowserUploadMethod: 'form',
		//height: 100

		/**
		 * Placholder
		 */
	});
</script>