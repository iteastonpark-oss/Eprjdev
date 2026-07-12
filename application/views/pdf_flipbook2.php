<!DOCTYPE html>
<html>
<head>
	<title>PDF Flipbook</title>
	<style>
		body {
			background: #f0f0f0;
			display: flex;
			flex-direction: column;
			align-items: center;
			padding: 20px;
			font-family: Arial, sans-serif;
		}
		#flipbook {
			width: 800px;
			height: 600px;
			background: white;
			box-shadow: 0 0 20px rgba(0,0,0,0.2);
		}
		.page {
			background: white;
			display: flex;
			justify-content: center;
			align-items: center;
			overflow: hidden;
		}
		.page img {
			max-width: 100%;
			max-height: 100%;
			object-fit: contain;
		}
		#loading {
			margin-top: 15px;
			color: #666;
		}
	</style>
</head>
<body>
<h2><b>PDF Flipbook</b></h2>
<div id="flipbook"></div>
<div id="loading">Memuat dokumen...</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Turn.js (Pastikan file ini ada di lokasi yang benar) -->
<script src="<?= base_url('assets/turnjs/turn.min.js'); ?>"></script>

<!-- PDF.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>

<script>
	// Konfigurasi PDF.js
	pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js';

	const url = "<?= $pdf_url ?>";
	let pdfDoc = null;

	async function renderPDF() {
		try {
			// Load PDF document
			pdfDoc = await pdfjsLib.getDocument(url).promise;

			// Inisialisasi flipbook terlebih dahulu
			$('#flipbook').turn({
				width: 800,
				height: 600,
				autoCenter: true,
				pages: pdfDoc.numPages
			});

			// Render halaman pertama untuk preview cepat
			await renderPage(1);

			// Render halaman lainnya di background
			for (let i = 2; i <= pdfDoc.numPages; i++) {
				await renderPage(i);
			}

			document.getElementById('loading').style.display = 'none';

		} catch (error) {
			console.error("Error:", error);
			document.getElementById('loading').innerHTML =
				'Gagal memuat dokumen. <button onclick="location.reload()">Coba Lagi</button>';
		}
	}

	async function renderPage(pageNum) {
		const page = await pdfDoc.getPage(pageNum);
		const viewport = page.getViewport({ scale: 1.5 });

		const canvas = document.createElement('canvas');
		const context = canvas.getContext('2d');
		canvas.height = viewport.height;
		canvas.width = viewport.width;

		await page.render({
			canvasContext: context,
			viewport: viewport
		}).promise;

		// Konversi canvas ke data URL gambar
		const imgData = canvas.toDataURL('image/jpeg');

		// Buat elemen div dengan gambar di dalamnya
		const pageDiv = $(`
            <div class="page">
                <img src="${imgData}" alt="Page ${pageNum}">
            </div>
        `);

		// Tambahkan halaman ke flipbook
		$('#flipbook').turn('addPage', pageDiv, pageNum);
	}

	// Pastikan jQuery dan Turn.js sudah terload
	$(document).ready(function() {
		if (typeof $.fn.turn !== 'function') {
			document.getElementById('loading').innerHTML =
				'Error: Turn.js tidak terload. Pastikan file ada di <code>assets/turnjs/turn.min.js</code>';
			return;
		}

		renderPDF();
	});
</script>
</body>
</html>
