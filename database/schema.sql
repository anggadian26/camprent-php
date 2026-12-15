-- Database Schema untuk CampRent (Sistem Peminjaman Alat Camping)
CREATE DATABASE IF NOT EXISTS `camprent_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `camprent_db`;

-- 1. Tabel Users (Login Admin / Staff)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel Produk Camping
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(30) NOT NULL UNIQUE,
    `name` VARCHAR(150) NOT NULL,
    `category` VARCHAR(80) NOT NULL,
    `stock_total` INT UNSIGNED NOT NULL DEFAULT 0,
    `stock_available` INT UNSIGNED NOT NULL DEFAULT 0,
    `daily_price` DECIMAL(12, 2) NOT NULL DEFAULT 0,
    `condition_status` ENUM('Baik', 'Perlu Maintenance', 'Rusak') NOT NULL DEFAULT 'Baik',
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel Transaksi Peminjaman
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `invoice_code` VARCHAR(40) NOT NULL UNIQUE,
    `customer_name` VARCHAR(120) NOT NULL,
    `customer_phone` VARCHAR(30) NOT NULL,
    `customer_id_card` VARCHAR(50) NOT NULL COMMENT 'Nomor KTP/SIM sebagai jaminan',
    `borrow_date` DATE NOT NULL,
    `due_date` DATE NOT NULL,
    `return_date` DATE NULL,
    `total_rental_fee` DECIMAL(12, 2) NOT NULL DEFAULT 0,
    `status` ENUM('Dipinjam', 'Selesai', 'Terlambat') NOT NULL DEFAULT 'Dipinjam',
    `notes` TEXT NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_trx_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Tabel Detail Item Transaksi
CREATE TABLE IF NOT EXISTS `transaction_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transaction_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `daily_price` DECIMAL(12, 2) NOT NULL,
    `subtotal` DECIMAL(12, 2) NOT NULL,
    `return_condition` ENUM('Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang') NULL,
    CONSTRAINT `fk_item_trx` FOREIGN KEY (`transaction_id`) REFERENCES `transactions`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Tabel Denda (Telat & Barang Rusak/Hilang)
CREATE TABLE IF NOT EXISTS `fines` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transaction_id` INT UNSIGNED NOT NULL,
    `fine_type` ENUM('Terlambat', 'Barang Rusak', 'Hilang', 'Lainnya') NOT NULL,
    `amount` DECIMAL(12, 2) NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    `payment_status` ENUM('Belum Lunas', 'Lunas') NOT NULL DEFAULT 'Belum Lunas',
    `paid_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_fine_trx` FOREIGN KEY (`transaction_id`) REFERENCES `transactions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel Maintenance Barang Camping
CREATE TABLE IF NOT EXISTS `maintenances` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `issue_description` VARCHAR(255) NOT NULL,
    `maintenance_date` DATE NOT NULL,
    `completed_date` DATE NULL,
    `cost` DECIMAL(12, 2) NOT NULL DEFAULT 0,
    `status` ENUM('Dalam Perbaikan', 'Selesai') NOT NULL DEFAULT 'Dalam Perbaikan',
    `notes` TEXT NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_maint_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_maint_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ==========================================================
-- SEED DATA AWAL
-- Password default untuk admin & staff adalah: password
-- ==========================================================
INSERT INTO `users` (`name`, `username`, `password`, `role`) VALUES
('Administrator CampRent', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Staff Gudang', 'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff');

INSERT INTO `products` (`code`, `name`, `category`, `stock_total`, `stock_available`, `daily_price`, `condition_status`, `description`) VALUES
('CMP-001', 'Tenda Dome Kapasitas 4 Orang (Double Layer)', 'Tenda', 10, 8, 45000, 'Baik', 'Tenda waterproof PU3000mm dengan frame fiber elastis.'),
('CMP-002', 'Tas Carrier 60L + Raincover', 'Tas & Carrier', 12, 10, 30000, 'Baik', 'Carrier ergonomis dengan backsystem jaring sirkulasi udara.'),
('CMP-003', 'Sleeping Bag Polar Bulu Angsa Sintetis', 'Tidur & Kenyamanan', 20, 18, 15000, 'Baik', 'Nyaman untuk suhu gunung hingga 5 derajat Celcius.'),
('CMP-004', 'Kompor Portable Windproof + Adapter', 'Alat Masak', 15, 14, 15000, 'Perlu Maintenance', 'Kompor lipat anti angin bahan stainless steel.'),
('CMP-005', 'Matras Foil Lipat 200x150cm', 'Tidur & Kenyamanan', 25, 25, 8000, 'Baik', 'Matras aluminium foil dua sisi anti lembab.'),
('CMP-006', 'Headlamp LED Rechargeable 500 Lumens', 'Penerangan', 18, 17, 12000, 'Baik', 'Headlamp tahan cipratan air IPX4 dengan kabel USB.');

INSERT INTO `transactions` (`invoice_code`, `customer_name`, `customer_phone`, `customer_id_card`, `borrow_date`, `due_date`, `return_date`, `total_rental_fee`, `status`, `notes`, `created_by`) VALUES
('INV-202612-001', 'Budi Santoso', '081234567890', '3301011205980001', DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 1 DAY), NULL, 225000, 'Dipinjam', 'Sewa untuk pendakian Merbabu', 1),
('INV-202612-002', 'Siti Aminah', '085678901234', '3302024508990002', DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL, 180000, 'Terlambat', 'Belum dikembalikan lewat jatuh tempo', 1);

INSERT INTO `transaction_items` (`transaction_id`, `product_id`, `quantity`, `daily_price`, `subtotal`, `return_condition`) VALUES
(1, 1, 1, 45000, 135000, NULL),
(1, 2, 1, 30000, 90000, NULL),
(2, 1, 1, 45000, 180000, NULL);

INSERT INTO `fines` (`transaction_id`, `fine_type`, `amount`, `description`, `payment_status`) VALUES
(2, 'Terlambat', 15000, 'Estimasi keterlambatan 1 hari', 'Belum Lunas');

INSERT INTO `maintenances` (`product_id`, `quantity`, `issue_description`, `maintenance_date`, `cost`, `status`, `notes`, `created_by`) VALUES
(4, 1, 'Pemantik kompor macet dan perlu pembersihan spuyer', CURDATE(), 25000, 'Dalam Perbaikan', 'Menunggu penggantian pemantik piezo', 1);
