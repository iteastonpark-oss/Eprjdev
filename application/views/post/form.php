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
			<input type="hidden" name="id_post" value="<?= ($submit == 'edit') ? $d->id_post : ''; ?>">
			<div class="form-group">
				<label for="">Judul</label>
				<input type="text" name="judul" class="form-control" id="judul"
					   value="<?= ($submit == 'edit') ? $d->judul : ''; ?>">
			</div>

			<div class="form-group">
				<label for="">Slug</label>
				<input type="text" name="slug" id="slug" class="form-control"
					   value="<?= ($submit == 'edit') ? $d->slug : ''; ?>">
			</div>

			<div class="row">
				<div class="col-md-6">

					<div class="form-group">
						<label for="">Date</label>
						<input type="date" name="tanggal" class="form-control"
							   value="<?= ($submit == 'edit') ? $d->tanggal : date('Y-m-d'); ?>">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label for="">Kategori</label>
						<?= $this->dropdown_model->getDropdownKategori("id_kategori"
								, ($submit == 'edit') ? $d->id_kategori : ''
								, 'class="form-control" required'); ?>
					</div>

				</div>
			</div>

			<div class="row">
				<div class="col-md-4">

					<div class="form-group">
						<label for="">Thumbnail</label>
						<div class="custom-file">
							<input type="file" name="file"
								   class="form-control"
								   id="selectThumb"
								   accept="image/*">
						</div>
					</div>

					<img id="thumb" class="img-thumbnail w-25" height="40"
						 src="<?= ($submit == 'edit') ?  $this->upload_model->link($d->thumb, "post") : ''; ?>" >
					<textarea id="textThumb" name="thumb_base64" style="display: none"></textarea>

					<script>
						const input = document.getElementById("selectThumb");
						const avatar = document.getElementById("thumb");
						const textArea = document.getElementById("textThumb");
						const convertBase64 = (file) => {
							return new Promise((resolve, reject) => {
								const fileReader = new FileReader();
								fileReader.readAsDataURL(file);
								fileReader.onload = () => {
									resolve(fileReader.result);
								};
								fileReader.onerror = (error) => {
									reject(error);
								};
							});
						};

						const resizeImage = (base64Str, maxWidth = 768, maxHeight = 768) => {
							return new Promise((resolve) => {
								let img = new Image()
								img.src = base64Str
								img.onload = () => {
									let canvas = document.createElement('canvas')
									const MAX_WIDTH = maxWidth
									const MAX_HEIGHT = maxHeight
									let width = img.width
									let height = img.height

									if (width > height) {
										if (width > MAX_WIDTH) {
											height *= MAX_WIDTH / width
											width = MAX_WIDTH
										}
									} else {
										if (height > MAX_HEIGHT) {
											width *= MAX_HEIGHT / height
											height = MAX_HEIGHT
										}
									}
									canvas.width = width
									canvas.height = height
									let ctx = canvas.getContext('2d')
									ctx.drawImage(img, 0, 0, width, height)
									resolve(canvas.toDataURL())
								}
							})
						}

						const uploadImage = async (event) => {
							const file = event.target.files[0];
							const base64 = await convertBase64(file);
							const resize = await resizeImage(base64);
							avatar.src = resize;
							textArea.value = resize;
						};

						input.addEventListener("change", (e) => {
							uploadImage(e);
						});
					</script>

				</div>
				<div class="col-md-8">
					<div class="form-group">
						<label for="">Banner</label>
						<div class="custom-file">
							<input type="file" name="file_banner"
								   class="form-control"
								   id="selectBanner"
								   accept="image/*">
						</div>
					</div>

					<img id="banner" class="img-thumbnail w-25" src="<?= ($submit == 'edit') ?  $this->upload_model->link($d->banner, "post") : ''; ?>" height="200px">
					<textarea id="textBanner" name="banner_base64" style="display: none"></textarea>

					<script>


						const selectBanner = document.getElementById("selectBanner");
						const banner = document.getElementById("banner");
						const textBanner = document.getElementById("textBanner");
						const uploadImageBanner = async (event) => {
							const file_banner = event.target.files[0];
							const base64_banner = await convertBase64(file_banner);
							const resize_banner = await resizeImage(base64_banner);
							banner.src = resize_banner;
							textBanner.value = resize_banner;
						};
						selectBanner.addEventListener("change", (e) => {
							uploadImageBanner(e);
							//alert("test");
						});
					</script>

				</div>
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

	$(document).ready(function () {
		$('#judul').on('keyup', function () {
			//alert('key up');
			var slug = $(this).val().toLowerCase();
			//slug=slug.replace(" ","-");
			var replace = slug.split(' ').join('-');
			document.getElementById("slug").value = replace;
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
		toolbar: [{
			name: 'clipboard',
			items: ['Undo', 'Redo']
		    },
			{
				name: 'styles',
				items: ['Styles', 'Format']
			},
			{
				name: 'basicstyles',
				items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
			},
			{
				name: 'paragraph',
				items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote']
			},
			{
				name: 'links',
				items: ['Link', 'Unlink']
			},
			{
				name: 'insert',
				items: ['Image', 'Table']
			},
			{
				name: 'tools',
				items: ['Maximize']
			},
			{
				name: 'editing',
				items: ['Scayt']
			}
			
		], 
		toolbar: [
        ['Source'],
        ['Bold','Italic','Underline'],
        ['Link','Unlink'],
        ['NumberedList','BulletedList'],
        ['Image','Table']
    ],

		//height: 260,
		//skin: "n1theme",
		filebrowserUploadUrl: "<?php echo site_url('post/ck_upload');?>",
		filebrowserUploadMethod: 'form',
		//height: 100

		/**
		 * Placholder
		 */
	});


</script>
