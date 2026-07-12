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
<style>

	#images {

	.image {
		border: 1px solid #DDD;
		box-shadow: 5px 5px 0 0 #DDD;
		background-color: white;
		padding: 10px;
		display: inline-flex;
		flex-direction: column;
		margin: 0 25px 25px 0;

	img {
		max-height: 350px;
		border: 1px solid #DDD;
	}

	p {
		margin: 5px 0 0 0;
		font-size: 14px;
		color: #444;
	}

	}

	}
</style>
<div class="card">

	<div class="card-body">
		<h1 class="h5 mb-3">Flmngr file manager: select a single image</h1>

		<div id="btn" class="btn btn-primary" style="opacity:0.2;cursor:default">Select image...</div>
		<div id="loading" style="font-size:12px">Loading file manager...</div>

		<h2 class="h5 mt-5">Selected image</h2>
		<div id="images">
			No image selected yet.
		</div>


		<script src="https://cloud.flmngr.com/cdn/C48EDFLT/flmngr.js"></script>
		<script src="https://cloud.flmngr.com/cdn/C48EDFLT/imgpen.js"></script>
		<!--
				<script src="<?php echo base_url('assets/flmngr/flmngr.js'); ?>"></script>
		<script src="<?php echo base_url('assets/flmngr/imgpen.js'); ?>"></script>
-->
	</div>
</div>
<script type="text/javascript">
	window.onFlmngrAndImgPenLoaded = function () {

		var elBtn = document.getElementById("btn");

		// Style button as ready to be pressed
		elBtn.style.opacity = 1;
		elBtn.style.cursor = "pointer";
		var elLoading = document.getElementById("loading");
		elLoading.parentElement.removeChild(elLoading);

		// Add a listener for selecting files
		elBtn.addEventListener("click", function () {
			selectFiles();
		});
	}

	function selectFiles() {
		let flmngr = window.flmngr.create({
			urlFileManager: 'https://bms.eprjatinangor.com/fileManager/flmngr.php',
			urlFiles: 'https://bms.eprjatinangor.com/upload',

		});
		flmngr.pickFiles({
			isMultiple: false,
			acceptExtensions: ["png", "jpeg", "jpg", "webp", "gif"],
			onFinish: function (files) {
				showSelectedImage(files);
			}
		});
	}

	function showSelectedImage(files) {
		let elImages = document.getElementById("images");
		elImages.innerHTML = "";

		var file = files[0];

		let el = document.createElement("div");
		el.className = "image";
		elImages.appendChild(el);

		let elImg = document.createElement("img");
		elImg.src = file.url;
		elImg.alt = "Image selected in Flmngr";
		el.appendChild(elImg);

		let elP = document.createElement("p");
		elP.textContent = file.url;
		el.appendChild(elP);
	}
</script>


