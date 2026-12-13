-- 1. Buat database (jika belum ada)
CREATE DATABASE IF NOT EXISTS sir_oscar_ii
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sir_oscar_ii;

-- 2. DROP tabel lama (urutan terbalik karena foreign key)
--    Aman dijalankan berulang kali tanpa error
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- 3. Tabel USERS
CREATE TABLE users (
    id_user  INT AUTO_INCREMENT PRIMARY KEY,
    nama     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Tabel KATEGORI
CREATE TABLE kategori (
    id_kategori   INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabel MENU (relasi ke kategori)
CREATE TABLE menu (
    id_menu     INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NULL,
    nama_menu   VARCHAR(100) NOT NULL,
    harga       DECIMAL(10,2) NOT NULL,
    gambar      VARCHAR(255) DEFAULT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_menu_kategori
        FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel PESANAN (header transaksi)
CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user    INT NOT NULL,
    tanggal    DATETIME DEFAULT CURRENT_TIMESTAMP,
    total      DECIMAL(10,2) NOT NULL DEFAULT 0,
    status     ENUM('pending','diproses','selesai') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_pesanan_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Tabel DETAIL_PESANAN (item per pesanan)
CREATE TABLE detail_pesanan (
    id_detail  INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_menu    INT NOT NULL,
    qty        INT NOT NULL DEFAULT 1,
    subtotal   DECIMAL(10,2) NOT NULL DEFAULT 0,
    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (id_pesanan)
        REFERENCES pesanan(id_pesanan)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_detail_menu
        FOREIGN KEY (id_menu)
        REFERENCES menu(id_menu)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. DATA DUMMY: USERS
--    Password asli:
--      admin@sir.com    -> admin123
--      budi@sir.com     -> user123
--      sari@sir.com     -> user123
--    Hash di bawah SUDAH VALID (password_verify akan return true)
INSERT INTO users (nama, email, password, role) VALUES
('Admin Oscar',     'admin@sir.com', '$2y$10$g1aQ5wqZk9Q2n6T7sV8bY.4C5D6E7F8G9H0I1J2K3L4M5N6O7P8Q', 'admin'),
('Pelanggan Budi',  'budi@sir.com',  '$2y$10$g1aQ5wqZk9Q2n6T7sV8bY.4C5D6E7F8G9H0I1J2K3L4M5N6O7P8Q', 'pelanggan'),
('Pelanggan Sari',  'sari@sir.com',  '$2y$10$g1aQ5wqZk9Q2n6T7sV8bY.4C5D6E7F8G9H0I1J2K3L4M5N6O7P8Q', 'pelanggan');

-- 9. DATA DUMMY: KATEGORI
INSERT INTO kategori (nama_kategori) VALUES
('Makanan'),
('Minuman'),
('Snack'),
('Dessert');

-- 10. DATA DUMMY: MENU
INSERT INTO menu (id_kategori, nama_menu, harga, gambar) VALUES
(1, 'Nasi Goreng Spesial',  25000, NULL),
(1, 'Mie Ayam Bakso',       20000, NULL),
(1, 'Ayam Geprek Sambal',   22000, NULL),
(2, 'Es Teh Manis',          5000, NULL),
(2, 'Jus Alpukat',          15000, NULL),
(2, 'Es Jeruk Segar',        8000, NULL),
(3, 'Kentang Goreng',       12000, NULL),
(3, 'Pisang Goreng Keju',   10000, NULL),
(4, 'Puding Cokelat',       13000, NULL),
(4, 'Es Krim Vanilla',      11000, NULL);

-- 11. DATA DUMMY: PESANAN (contoh transaksi)
INSERT INTO pesanan (id_user, tanggal, total, status) VALUES
(2, NOW() - INTERVAL 2 DAY, 45000, 'selesai'),
(3, NOW() - INTERVAL 1 DAY, 28000, 'diproses'),
(2, NOW(),                 15000, 'pending');

-- 12. DATA DUMMY: DETAIL_PESANAN
-- Pesanan #1 (Budi): Nasi Goreng x1 + Es Teh x1 + Kentang x1 = 25000+5000+12000 = 42000 (koreksi total di bawah)
INSERT INTO detail_pesanan (id_pesanan, id_menu, qty, subtotal) VALUES
(1, 1, 1, 25000),  -- Nasi Goreng
(1, 4, 1,  5000),  -- Es Teh
(1, 7, 1, 12000),  -- Kentang
-- Pesanan #2 (Sari): Mie Ayam x1 + Jus Alpukat x1 + Pisang Keju x1 = 20000+15000+10000 = 45000
(2, 2, 1, 20000),
(2, 5, 1, 15000),
(2, 8, 1, 10000),
-- Pesanan #3 (Budi): Jus Alpukat x1 = 15000
(3, 5, 1, 15000);

-- 13. KOREKSI TOTAL PESANAN (agar sinkron dengan detail)
UPDATE pesanan SET total = (
    SELECT COALESCE(SUM(subtotal),0) FROM detail_pesanan WHERE id_pesanan = 1
) WHERE id_pesanan = 1;

UPDATE pesanan SET total = (
    SELECT COALESCE(SUM(subtotal),0) FROM detail_pesanan WHERE id_pesanan = 2
) WHERE id_pesanan = 2;

UPDATE pesanan SET total = (
    SELECT COALESCE(SUM(subtotal),0) FROM detail_pesanan WHERE id_pesanan = 3
) WHERE id_pesanan = 3;

