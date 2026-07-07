-- Tabel transaksi QRIS portal pembayaran (Easton Park).
-- Dibuat di DB bms (operasional). Tanpa foreign key (konvensi proyek).
-- refnum = idempotency key (unik) untuk mencocokkan callback BJB.
CREATE TABLE IF NOT EXISTS `billing_qris` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `id_bast`          INT NOT NULL,
  `id_unit`          INT DEFAULT NULL,
  `refnum`           VARCHAR(64) NOT NULL,
  `amount`           DECIMAL(15,2) NOT NULL DEFAULT 0,
  `qr_string`        TEXT DEFAULT NULL,        -- payload EMVCo dari BJB (atau simulasi)
  `qr_image`         VARCHAR(255) DEFAULT NULL,-- path gambar QR (opsional)
  `status`           ENUM('pending','paid','expired','failed') NOT NULL DEFAULT 'pending',
  `expired_at`       DATETIME DEFAULT NULL,
  `paid_at`          DATETIME DEFAULT NULL,
  `paid_amount`      DECIMAL(15,2) DEFAULT NULL,
  `bank_refnum`      VARCHAR(64) DEFAULT NULL, -- referensi settle dari BJB
  `callback_payload` TEXT DEFAULT NULL,        -- raw callback (audit)
  `id_bayar`         INT DEFAULT NULL,          -- link ke `bayar` setelah posting
  `tm`               TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_refnum` (`refnum`),
  KEY `idx_bast` (`id_bast`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
