-- ============================================================
-- DATABASE: warung_db
-- Sistem Informasi Kasir & Manajemen Pemesanan
-- Warung Bu Wawat | Ibu Watini, Balikpapan
-- ============================================================

CREATE DATABASE IF NOT EXISTS `warung_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `warung_db`;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id_user`        INT           NOT NULL AUTO_INCREMENT,
  `username`       VARCHAR(50)   NOT NULL,
  `nama_user`      VARCHAR(100)  NOT NULL,
  `no_telepon`     VARCHAR(20)   NOT NULL,
  `password`       VARCHAR(255)  NOT NULL,
  `role`           ENUM('pemilik','karyawan') NOT NULL DEFAULT 'karyawan',
  `tanggal_daftar` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: menu
-- ============================================================
CREATE TABLE IF NOT EXISTS `menu` (
  `id_menu`      INT             NOT NULL AUTO_INCREMENT,
  `nama_menu`    VARCHAR(100)    NOT NULL,
  `harga`        DECIMAL(10,2)   NOT NULL,
  `status_menu`  ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (`id_menu`),
  CONSTRAINT `chk_harga` CHECK (`harga` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: pesanan
-- ============================================================
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan`        INT           NOT NULL AUTO_INCREMENT,
  `id_user`           INT           NOT NULL,
  `nama_pelanggan`    VARCHAR(100)  NOT NULL,
  `nomor_pelanggan`   VARCHAR(20)   NULL DEFAULT NULL,
  `tanggal_waktu`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `metode_pemesanan`  ENUM('langsung','whatsapp','maxim') NOT NULL DEFAULT 'langsung',
  `jenis_pesanan`     ENUM('dine_in','take_away') NOT NULL DEFAULT 'dine_in',
  `status_pesanan`    ENUM('menunggu','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  PRIMARY KEY (`id_pesanan`),
  CONSTRAINT `fk_pesanan_user` FOREIGN KEY (`id_user`)
    REFERENCES `users`(`id_user`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: detail_pesanan
-- ============================================================
CREATE TABLE IF NOT EXISTS `detail_pesanan` (
  `id_detail`    INT           NOT NULL AUTO_INCREMENT,
  `id_pesanan`   INT           NOT NULL,
  `id_menu`      INT           NOT NULL,
  `jumlah`       INT           NOT NULL,
  `harga_satuan` DECIMAL(10,2) NOT NULL,
  `subtotal`     DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`)
    REFERENCES `pesanan`(`id_pesanan`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_detail_menu` FOREIGN KEY (`id_menu`)
    REFERENCES `menu`(`id_menu`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_jumlah`       CHECK (`jumlah` > 0),
  CONSTRAINT `chk_harga_satuan` CHECK (`harga_satuan` >= 0),
  CONSTRAINT `chk_subtotal`     CHECK (`subtotal` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: pembayaran
-- ============================================================
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran`     INT           NOT NULL AUTO_INCREMENT,
  `id_pesanan`        INT           NOT NULL,
  `metode_pembayaran` ENUM('tunai','qris') NOT NULL DEFAULT 'tunai',
  `total_bayar`       DECIMAL(12,2) NOT NULL,
  `waktu_pembayaran`  DATETIME      NULL DEFAULT NULL,
  `status_pembayaran` ENUM('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `uq_pesanan_pembayaran` (`id_pesanan`),
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`)
    REFERENCES `pesanan`(`id_pesanan`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_total_bayar` CHECK (`total_bayar` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEEDER: users
-- Password: password123  (bcrypt)
-- ============================================================
INSERT INTO `users` (`username`, `nama_user`, `no_telepon`, `password`, `role`) VALUES
('owner',  'Ibu Watini (Bu Wawat)', '08123456789', '$2y$12$Xljpr77o/aLyDlp3EmQNxuoc5Qno1PYsjUxTuRhFqd/qML0IXXWNK', 'pemilik'),
('kasir1', 'Siti Aminah',           '08567891234', '$2y$12$Xljpr77o/aLyDlp3EmQNxuoc5Qno1PYsjUxTuRhFqd/qML0IXXWNK', 'karyawan')
ON DUPLICATE KEY UPDATE
  `nama_user`  = VALUES(`nama_user`),
  `no_telepon` = VALUES(`no_telepon`),
  `password`   = VALUES(`password`),
  `role`       = VALUES(`role`);

-- ============================================================
-- SEEDER: menu (14 menu asli Warung Bu Wawat)
-- ============================================================
INSERT INTO `menu` (`id_menu`, `nama_menu`, `harga`, `status_menu`) VALUES
(1,  'Ayam Geprek Paket Nasi dan Es Teh',  16000.00, 'tersedia'),
(2,  'Ayam Geprek Tanpa Nasi',             10000.00, 'tersedia'),
(3,  'Ayam Lalapan Goreng dan Es Teh',     18000.00, 'tersedia'),
(4,  'Ayam Lalapan Bakar dan Es Teh',      18000.00, 'tersedia'),
(5,  'Nila Goreng dan Es Teh',             18000.00, 'tersedia'),
(6,  'Nila Bakar dan Es Teh',              18000.00, 'tersedia'),
(7,  'Es Teh',                              5000.00, 'tersedia'),
(8,  'Es Jeruk Nutrisari',                 10000.00, 'tersedia'),
(9,  'Minuman Sachet Lainnya',             10000.00, 'tersedia'),
(10, 'Steak Ayam',                         18000.00, 'tersedia'),
(11, 'Tahu Bakso',                         10000.00, 'tersedia'),
(12, 'Pisang Keju',                        10000.00, 'tersedia'),
(13, 'Ayam Keju',                          10000.00, 'tersedia'),
(14, 'Lumpia Keju',                        10000.00, 'tersedia')
ON DUPLICATE KEY UPDATE
  `nama_menu`   = VALUES(`nama_menu`),
  `harga`       = VALUES(`harga`),
  `status_menu` = VALUES(`status_menu`);

-- ============================================================
-- SEEDER: pesanan, detail_pesanan, pembayaran (data pembeli)
-- ============================================================
INSERT INTO `pesanan` (`id_pesanan`, `id_user`, `nama_pelanggan`, `nomor_pelanggan`, `tanggal_waktu`, `metode_pemesanan`, `jenis_pesanan`, `status_pesanan`) VALUES
(1, 2, 'Andi Pratama', '081255443322', NOW(), 'langsung', 'dine_in',   'selesai'),
(2, 2, 'Rina Marlina', '085211223344', NOW(), 'whatsapp', 'take_away', 'selesai'),
(3, 2, 'Budi Santoso', NULL,           NOW(), 'maxim',    'take_away', 'diproses'),
(4, 1, 'Dewi Lestari', '082199887766', NOW(), 'langsung', 'dine_in',   'menunggu')
ON DUPLICATE KEY UPDATE
  `nama_pelanggan`   = VALUES(`nama_pelanggan`),
  `nomor_pelanggan`  = VALUES(`nomor_pelanggan`),
  `metode_pemesanan` = VALUES(`metode_pemesanan`),
  `jenis_pesanan`    = VALUES(`jenis_pesanan`),
  `status_pesanan`   = VALUES(`status_pesanan`);

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1,  2, 16000.00, 32000.00),
(2, 1, 7,  1,  5000.00,  5000.00),
(3, 2, 3,  1, 18000.00, 18000.00),
(4, 3, 10, 1, 18000.00, 18000.00),
(5, 4, 6,  1, 18000.00, 18000.00),
(6, 4, 12, 1, 10000.00, 10000.00),
(7, 4, 8,  1, 10000.00, 10000.00)
ON DUPLICATE KEY UPDATE
  `jumlah`       = VALUES(`jumlah`),
  `harga_satuan` = VALUES(`harga_satuan`),
  `subtotal`     = VALUES(`subtotal`);

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `metode_pembayaran`, `total_bayar`, `waktu_pembayaran`, `status_pembayaran`) VALUES
(1, 1, 'qris',  37000.00, NOW(), 'lunas'),
(2, 2, 'tunai', 18000.00, NOW(), 'lunas'),
(3, 3, 'tunai', 18000.00, NULL,  'belum_lunas'),
(4, 4, 'tunai', 38000.00, NULL,  'belum_lunas')
ON DUPLICATE KEY UPDATE
  `metode_pembayaran` = VALUES(`metode_pembayaran`),
  `total_bayar`       = VALUES(`total_bayar`),
  `waktu_pembayaran`  = VALUES(`waktu_pembayaran`),
  `status_pembayaran` = VALUES(`status_pembayaran`);
