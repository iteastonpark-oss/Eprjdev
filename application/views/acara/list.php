<?php defined('BASEPATH') or exit('No direct script access allowed');
$controller = 'acara-admin'; // hardcode (bukan segment(1).'/'.segment(2)) — controller ini 1 segmen
?>
<script src="<?php echo base_url('assets/ckeditor_4.10.0_standard/ckeditor/ckeditor.js') ?>"></script>

<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h3 class="mb-0">Daftar Acara</h3>
		<button class="btn btn-neutral" onclick="add_data()"><i class="fa fa-plus"></i> Tambah Acara</button>
	</div>
	<div class="table-responsive pb-4">
		<table class="table table-datatables table-hover dt-responsive nowrap table-sm" width="100%" cellspacing="0">
			<thead>
			<tr class="active">
				<th>No</th>
				<th>Nama Acara</th>
				<th>Kode (URL/QR)</th>
				<th>Buka</th>
				<th>Tutup</th>
				<th>Status</th>
				<th>Aksi</th>
			</tr>
			</thead>
		</table>
	</div>
</div>

<script type="text/javascript">
	var table;
	var save_method;
	$(document).ready(function () {
		table = $('.table-datatables').DataTable({
			processing: true,
			serverSide: true,
			order: [],
			ajax: {url: "<?php echo site_url($controller . '/ajax_list'); ?>", type: "POST"},
			columnDefs: [{searchable: false, orderable: false, targets: [0, -1]}],
		});
	});

	function reload_table() { table.ajax.reload(null, false); }

	function setDeskripsi(html) {
		if (window.CKEDITOR && CKEDITOR.instances.deskripsi_acara) {
			CKEDITOR.instances.deskripsi_acara.setData(html || '');
		} else {
			$('#deskripsi_acara').val(html || '');
		}
	}

	function resetBanner() {
		$('#banner_preview_acara').attr('src', '').hide();
		$('#banner_base64_acara').val('');
		$('#selectBannerAcara').val('');
	}

	function add_data() {
		save_method = 'add';
		$('#form_acara')[0].reset();
		$('#id_acara').val('');
		setDeskripsi('');
		resetBanner();
		$('#modal_acara').modal('show');
		$('#modal_acara .modal-title').text('Tambah Acara');
	}

	function edit_data(id) {
		save_method = 'update';
		$('#form_acara')[0].reset();
		$.ajax({
			url: "<?php echo site_url($controller . '/ajax_edit'); ?>/" + id,
			type: "GET", dataType: "JSON",
			success: function (data) {
				$('#id_acara').val(data.id_acara);
				$('#kode_acara').val(data.kode);
				$('#nama_acara').val(data.nama);
				$('#lokasi_acara').val(data.lokasi);
				$('#tgl_mulai_acara').val((data.tgl_mulai || '').replace(' ', 'T').substring(0, 16));
				$('#tgl_buka_acara').val((data.tgl_buka || '').replace(' ', 'T').substring(0, 16));
				$('#tgl_tutup_acara').val((data.tgl_tutup || '').replace(' ', 'T').substring(0, 16));
				$('#status_acara').prop('checked', data.status == 1);
				setDeskripsi(data.deskripsi);
				resetBanner();
				if (data.banner) {
					$('#banner_preview_acara').attr('src', "<?php echo base_url('upload/acara/'); ?>" + data.banner).show();
				}
				$('#modal_acara').modal('show');
				$('#modal_acara .modal-title').text('Edit Acara');
			},
			error: function () { alert('Gagal memuat data.'); }
		});
	}

	var hapus_id = null;
	function delete_data(id) {
		if (!confirm('Hapus acara ini? Data pendaftar tidak ikut terhapus.')) return;
		$.post("<?php echo site_url($controller . '/ajax_delete'); ?>/" + id, function () {
			reload_table();
		});
	}

	// Resize gambar di browser sebelum dikirim (base64) — pola sama dgn
	// application/views/post/form.php (banner artikel).
	function convertBase64(file) {
		return new Promise(function (resolve, reject) {
			var fr = new FileReader();
			fr.readAsDataURL(file);
			fr.onload = function () { resolve(fr.result); };
			fr.onerror = reject;
		});
	}
	function resizeImage(base64Str, maxWidth, maxHeight) {
		maxWidth = maxWidth || 1200; maxHeight = maxHeight || 630;
		return new Promise(function (resolve) {
			var img = new Image();
			img.onload = function () {
				var canvas = document.createElement('canvas');
				var width = img.width, height = img.height;
				if (width > height) {
					if (width > maxWidth) { height *= maxWidth / width; width = maxWidth; }
				} else {
					if (height > maxHeight) { width *= maxHeight / height; height = maxHeight; }
				}
				canvas.width = width; canvas.height = height;
				canvas.getContext('2d').drawImage(img, 0, 0, width, height);
				resolve(canvas.toDataURL());
			};
			img.src = base64Str;
		});
	}
	$(document).on('change', '#selectBannerAcara', async function (e) {
		var file = e.target.files[0];
		if (!file) return;
		var base64 = await convertBase64(file);
		var resized = await resizeImage(base64);
		$('#banner_preview_acara').attr('src', resized).show();
		$('#banner_base64_acara').val(resized);
	});

	// Delegated (bukan $('#btnSaveAcara').on(...)) karena elemen modal ada DI
	// BAWAH script ini di markup — binding langsung akan mengikat ke selector
	// kosong. ID modal/form/tombol di file ini SENGAJA diberi akhiran unik
	// (_acara) — layout admin.php punya modal generik #modal_form/#form/
	// #btnSave sendiri (dipakai module lain), dan skrip globalnya memanggil
	// $('#btnSave').hide() saat modal manapun ditutup; kalau ID sama, jQuery
	// ID-selector cuma kena elemen PERTAMA di DOM (punya kita, krn markup ini
	// duluan) — tombol Simpan jadi hilang permanen setelah modal ditutup
	// sekali. (Ditemukan production 2026-08-14.)
	$(document).on('click', '#btnSaveAcara', function (e) {
		e.preventDefault();
		if (window.CKEDITOR && CKEDITOR.instances.deskripsi_acara) {
			CKEDITOR.instances.deskripsi_acara.updateElement(); // sinkron ke <textarea> sebelum serialize()
		}
		var kode = $('#kode_acara').val().trim();
		var nama = $('#nama_acara').val().trim();
		if (!kode || !nama || !$('#tgl_buka_acara').val() || !$('#tgl_tutup_acara').val()) {
			alert('Nama, Kode, Buka, dan Tutup wajib diisi.');
			return;
		}
		var url = save_method === 'add'
			? "<?php echo site_url($controller . '/ajax_add'); ?>"
			: "<?php echo site_url($controller . '/ajax_update'); ?>";
		$.post(url, $('#form_acara').serialize(), function (res) {
			if (res.status) {
				$('#modal_acara').modal('hide');
				reload_table();
			} else {
				alert(res.message || 'Gagal menyimpan.');
			}
		}, 'json');
	});
</script>

<div class="modal fade" data-backdrop="static" id="modal_acara" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Form Acara</h5>
				<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
			</div>
			<form id="form_acara" class="form-horizontal">
				<div class="modal-body">
					<input type="hidden" id="id_acara" name="id_acara">
					<div class="form-group">
						<label>Nama Acara</label>
						<input type="text" id="nama_acara" name="nama" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Kode (dipakai di URL &amp; QR: <?php echo site_url('acara/'); ?><em>kode</em>)</label>
						<input type="text" id="kode_acara" name="kode" class="form-control" placeholder="mis. 17agustus2026" required>
					</div>
					<div class="form-group">
						<label>Gambar / Banner (tampil di halaman depan &amp; halaman registrasi)</label>
						<div class="custom-file">
							<input type="file" id="selectBannerAcara" class="form-control" accept="image/*">
						</div>
						<img id="banner_preview_acara" class="img-thumbnail mt-2" style="display:none; max-height:160px;">
						<textarea id="banner_base64_acara" name="banner_base64" style="display:none"></textarea>
					</div>
					<div class="form-group">
						<label>Deskripsi / Info Acara</label>
						<textarea id="deskripsi_acara" name="deskripsi" class="form-control" rows="4"></textarea>
					</div>
					<div class="form-group">
						<label>Lokasi</label>
						<input type="text" id="lokasi_acara" name="lokasi" class="form-control">
					</div>
					<div class="form-row">
						<div class="form-group col-md-4">
							<label>Waktu Acara (info)</label>
							<input type="datetime-local" id="tgl_mulai_acara" name="tgl_mulai" class="form-control">
						</div>
						<div class="form-group col-md-4">
							<label>Registrasi Buka</label>
							<input type="datetime-local" id="tgl_buka_acara" name="tgl_buka" class="form-control" required>
						</div>
						<div class="form-group col-md-4">
							<label>Registrasi Tutup</label>
							<input type="datetime-local" id="tgl_tutup_acara" name="tgl_tutup" class="form-control" required>
						</div>
					</div>
					<div class="form-group">
						<label class="custom-toggle">
							<input type="checkbox" id="status_acara" name="status" value="1" checked>
							<span class="custom-toggle-slider rounded-circle"></span>
						</label>
						<label class="ml-2">Aktif (di luar centang ini, form otomatis tetap tertutup di luar jadwal Buka/Tutup)</label>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" id="btnSaveAcara" class="btn btn-primary">Simpan</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	$('#modal_acara').on('shown.bs.modal', function () {
		if (!(window.CKEDITOR && CKEDITOR.instances.deskripsi_acara)) {
			CKEDITOR.replace('deskripsi_acara', {
				height: 180,
				removeButtons: 'PasteFromWord',
				allowedContent: true,
				toolbar: [
					{name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', '-', 'RemoveFormat']},
					{name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Blockquote']},
					{name: 'links', items: ['Link', 'Unlink']},
					{name: 'clipboard', items: ['Undo', 'Redo']},
				],
			});
		}
	});
</script>
