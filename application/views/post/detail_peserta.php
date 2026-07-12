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
<?php
// var_dump($d);
// die();
?>

<script src="<?php echo base_url('assets/ckeditor_4.10.0_standard/ckeditor/ckeditor.js') ?>"></script>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0">
            <i class="fa fa-building text-primary"></i> Detail Peserta
        </h5>
    </div>

    <div class="card-body">

        <!-- DATA PERUSAHAAN -->
        <div class="mb-4">
            <h6 class="text-uppercase text-muted mb-3">Data Perusahaan</h6>

            <div class="row mb-3">
                <div class="col-md-12">
                    <small class="text-muted">Nama Perusahaan</small>
                    <div class="h5 font-weight-bold"><?= $d['perusahaan']; ?></div>
                </div>
            </div>
             <div class="row mb-3">
                <div class="col-md-12">
                    <small class="text-muted">Tanggal Submit</small>
                    <div class="h5 font-weight-bold"><?= $d['tm']; ?></div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <small class="text-muted">NIB</small>
                    <div><?= $d['nib'] ?: '-'; ?></div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">KBLI</small>
                    <div><?= $d['kbli'] ?: '-'; ?></div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">NPWP Perusahaan</small>
                    <div><?= $d['npwp'] ?: '-'; ?></div>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <small class="text-muted">No. Telp</small>
                    <div><?= $d['no_telp'] ?: '-'; ?></div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">PIC</small>
                    <div><?= $d['pic'] ?: '-'; ?></div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Alamat</small>
                    <div><?= $d['alamat'] ?: '-'; ?></div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <small class="text-muted">Keterangan Tambahan</small>
                    <div class="border rounded p-3 bg-light">
                        <?= $d['body'] ?: '-'; ?>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <!-- DOKUMEN -->
        <div>
            <h6 class="text-uppercase text-muted mb-3">Dokumen Peserta</h6>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-items-center">
                    <thead class="thead-light">
                        <tr>
                            <th width="40%">Nama Dokumen</th>
                            <th width="40%">File</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $files = [
                            'Akte Perusahaan (PT/CV)' => $d['akte_file'] ?? null,
                            'Profil Perusahaan' => $d['profil_file'] ?? null,
                            'NPWP Perusahaan' => $d['npwp_file'] ?? null,
                            'NPWP Pimpinan Perusahaan' => $d['npwp_pimpinan_file'] ?? null,
                            'NIB File' => $d['nib_file'] ?? null,
                            'KBLI File Sesuai Bidang' => $d['kbli_file'] ?? null,
                            'Sertifikat Badan Usaha (SBU) Aktif' => $d['sbu_file'] ?? null,
                            'Sertifikat Kompetensi Kerja (SKK)' => $d['skk_file'] ?? null,
                            'Surat Minat Kerjasama' => $d['kerjasama_file'] ?? null,
                            'Surat Dukungan Distributor Resmi' => $d['distributor_file'] ?? null,
                            'Dokumen Penawaran dan dokumen lainnya' => $d['penawaran_file'] ?? null,
                        ];

                        foreach ($files as $label => $file):
                        ?>
                        <tr>
                            <td><?= $label ?></td>
                            <td>
                                <?= $file ? $file : '<span class="text-muted">Tidak ada file</span>'; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($file): ?>
                                    <a href="<?= base_url('upload/post/' . $file) ?>" 
                                       class="btn btn-sm btn-primary"
                                       target="_blank">
                                        <i class="fa fa-download"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="badge badge-secondary">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="card-footer bg-white">

        <form action="<?= site_url($controller . '/pemenang_peserta'); ?>" method="post">
            <input type="hidden" name="id_post" value="<?= $d['id_post']; ?>">
            <input type="hidden" name="id_peserta" value="<?= $d['id']; ?>">

            <div class="row align-items-end">
                <div class="col-md-6">
                    <label class="font-weight-bold">Status Pemenang</label>
                    <select class="form-control" name="status">
                        <option disabled>Pilih Status</option>
                        <option value="1" <?= ($d['status'] == 1) ? "selected" : ""; ?>>
                            Pemenang Lelang
                        </option>
                        <option value="0" <?= ($d['status'] == 0) ? "selected" : ""; ?>>
                            Bukan Pemenang Lelang
                        </option>
                    </select>
                </div>

                <div class="col-md-6 text-right">
                    <a href="<?= base_url('post/peserta/?id=' . $d['id_post']) ?>" 
                       class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-warning">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </div>
            </div>

        </form>

    </div>

</div>