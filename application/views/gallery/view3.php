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


	.loading-full-screen {

		widht: 100vw;
		height: 100vh;
		display: flex;
		align-items: center;
		justify-content: center;

	}

	#loading {

	}
</style>
<div class="card">

	<div class="card-body">
		<div class="loading-full-screen">
			<div id="loading">Loading folder listing...</div>
		</div>
		</div>
</div>
<script type="module">
	import Flmngr from "https://cdn.skypack.dev/flmngr";
	Flmngr.load({
		apiKey: "C48EDFLT",
		//urlFileManager: 'https://localhost/cms_ci/berkas/fileManager',=
		urlFileManager: 'https://eprjatinangor.com/fileManager/flmngr.php',
		urlFile: 'https://eprjatinangor.com/upload',
		//urlFiles: 'https://localhost/cms_ci/upload'
	}, {
		onFlmngrLoaded: () => {
			attachFileManager();
		}
	});

	function attachFileManager() {
		let elLoading = document.getElementsByClassName("loading-full-screen")[0];
		elLoading.parentElement.removeChild(elLoading);

		Flmngr.open({
			isMultiple: null,
			isMaximized: true,
			showCloseButton: false,
			showMaximizeButton: false,
			hideFiles: [
				"index.php",
				".htaccess",
				".htpasswd"
			],
			hideDirs: [
				"vendor"
			],
		});
	}
</script>


