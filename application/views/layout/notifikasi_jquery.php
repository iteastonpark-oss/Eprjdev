<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 9/17/2016
 * Time: 12:40 AM
 */
?>
<style>
	/* Sengaja dipersempit ke badge notifikasi lonceng saja (#notifikasi), BUKAN
	 * selector .badge global — sebelumnya kena SEMUA badge di aplikasi (mis.
	 * badge status DataTables), bikin badge itu position:absolute + hijau &
	 * "lepas" dari sel tabel. Bug sama sudah pernah difix di bmsdev/ownerdev
	 * (lihat docs/82_perencanaan_acara_voting.md §8c, PR bmsdev#46-#49). */
	#notifikasi .badge {
		position: absolute;
		background: #289679;
		top: -3px;
	}

	/**alert POP UP**/

	.alert-popup {
		position: fixed;
		z-index: 10000;
		bottom: 0px;
		left: 20px;
		width: 30%;
		border-radius: 2px
	}

	/**
	.progress-bar {
		transition-duration: 3s;
	}
	*/

	@media (max-width: 800px) {
		.alert-popup {
			width: 90%;
		}
	}

	@media (max-width: 420px) {
		.alert-popup {
			width: 90%;
		}
	}

	@media (max-width: 360px) {
		.alert-popup {
			width: 90%;
		}
	}


	@media only screen and (min-width: 320px) and (max-device-width: 480px) {
		.alert-popup {
			width: 90%;
		}
	}

</style>
<div class="notifikasi"></div>
<script>

	$(document).ready(function () {
		notifikasi();
	});

	function notifikasi() {
		notifikasi_alert();
		notifikasi_nav();
	}

	function notifikasi_alert() {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('notifikasi/pesan');?>",
			dataType: 'json',
			success: function (response) {
				$(".notifikasi").html("" + response.pesan + "");

				$('.progress .progress-bar').css("width",
						function () {
							return $(this).attr("aria-valuenow") + "%";
						}
				)


				window.setTimeout(function () {
					$(".alert-popup").fadeTo(2000, 0).slideUp(2000, function () {
						$(this).remove();
					});
				}, 2000);

			}
		});
	}


	function notifikasi_nav() {
		$.ajax({
			type: 'POST',
			url: "<?php echo site_url('notifikasi/notifikasi_nav');?>",
			success: function (msg) {
				$('#notifikasi').html(msg);
			},
			dataType: "html"
		});
		//setTimeout("ambil_data_not_lpb()", 500);
	}

	/**
	 * Notifikasi
	 */

	/**
	 function defect_proses() {
     $.ajax({
     type: "POST",
     url: "<?php echo site_url('notifikasi/status_bast/1?tab=proses');?>",
     dataType: 'json',
     success: function (response) {
     $(".defect_proses").text("" + response.total + "");
     }
     });
     }

	 function defect_schedule() {
     $.ajax({
     type: "POST",
     url: "<?php echo site_url('notifikasi/status_bast/1?tab=now');?>",
     dataType: 'json',
     success: function (response) {
     $(".defect_schedule").text("" + response.total + "");
     }
     });
     }

	 function defect_warning() {
     $.ajax({
     type: "POST",
     url: "<?php echo site_url('notifikasi/status_bast/1?tab=warning');?>",
     dataType: 'json',
     success: function (response) {
     $(".defect_warning").text("" + response.total + "");
     }
     });
     }

	 function defect_done() {
     $.ajax({
     type: "POST",
     url: "<?php echo site_url('notifikasi/status_bast/1?tab=done');?>",
     dataType: 'json',
     success: function (response) {
     $(".defect_done").text("" + response.total + "");
     }
     });
     }
	 */
</script>
