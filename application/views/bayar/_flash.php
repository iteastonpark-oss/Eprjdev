<?php defined('BASEPATH') or exit('No direct script access allowed');
if ($this->session->psn) { echo $this->session->psn; $this->session->unset_userdata('psn'); }
?>
<script>
	(function () {
		var alerts = document.querySelectorAll('.alert-popup');
		alerts.forEach(function (a) {
			// Tombol close (× / data-dismiss) → tutup manual (tanpa perlu JS Bootstrap).
			var btn = a.querySelector('.close, [data-dismiss="alert"]');
			if (btn) {
				btn.addEventListener('click', function (e) { e.preventDefault(); dismiss(a); });
			}
			// Auto-hilang setelah 6 detik.
			setTimeout(function () { dismiss(a); }, 6000);
		});
		function dismiss(a) {
			a.style.transition = 'opacity .35s';
			a.style.opacity = '0';
			setTimeout(function () { if (a.parentNode) a.parentNode.removeChild(a); }, 350);
		}
	})();
</script>
