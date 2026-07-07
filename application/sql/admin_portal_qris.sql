-- Akun sistem "Portal QRIS" untuk atribusi pembayaran online (id_admin pada `bayar`).
-- id reserved = 900 (stabil lintas environment). Idempotent (aman dijalankan ulang).
-- Akun ini TIDAK bisa login (password bukan hash valid).

INSERT INTO `karyawan` (`id_karyawan`, `nama`, `status`, `signature`, `qr_signature`)
VALUES (900, 'Portal QRIS', 1, '', '')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`, `email`, `level`, `hapus`, `id_karyawan`)
VALUES (900, 'Portal QRIS', 'portal_qris', 'DISABLED-NO-LOGIN', '', 0, 0, 900)
ON DUPLICATE KEY UPDATE `nama_admin` = VALUES(`nama_admin`), `id_karyawan` = VALUES(`id_karyawan`);
