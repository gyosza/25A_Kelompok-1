-- Database Ria Laundry
-- Menghapus database lama lalu membuatnya ulang, jadi aman diimport berulang kali.
DROP DATABASE IF EXISTS ria_laundry;
CREATE DATABASE ria_laundry CHARACTER SET utf8mb4;
USE ria_laundry;

-- Karyawan (yang mengelola laundry)
CREATE TABLE karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(20),
    jabatan VARCHAR(30) DEFAULT 'Karyawan'
);

-- Pelanggan (mendaftar sendiri, harus diverifikasi karyawan dulu)
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(20),
    alamat TEXT,
    status ENUM('menunggu', 'aktif', 'ditolak') DEFAULT 'menunggu',
    created_at DATE NOT NULL,
    id_karyawan INT NULL,  -- karyawan yang memverifikasi akun
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- Jenis layanan dan tarifnya
CREATE TABLE layanan (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(60) NOT NULL,
    satuan ENUM('Kg', 'Pcs', 'm²') NOT NULL,
    tarif INT NOT NULL,
    estimasi VARCHAR(30) DEFAULT '',
    deskripsi VARCHAR(120) DEFAULT '',
    konfirmasi TINYINT(1) DEFAULT 0,  -- 1 = harga perlu dikonfirmasi karyawan
    aktif TINYINT(1) DEFAULT 1        -- 0 = sudah dihapus
);

-- Satu nota milik satu pelanggan
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    no_nota VARCHAR(20) UNIQUE NOT NULL,
    id_pelanggan INT NOT NULL,
    id_karyawan INT NULL,  -- karyawan yang menangani, kosong sampai ada yang memproses
    tanggal DATE NOT NULL,
    status_cucian ENUM('Diterima', 'Diproses', 'Selesai', 'Diambil') DEFAULT 'Diterima',
    status_bayar ENUM('Belum Lunas', 'Lunas') DEFAULT 'Belum Lunas',
    metode VARCHAR(20) NULL,
    tgl_bayar DATE NULL,
    antar_jemput TINYINT(1) DEFAULT 0,
    total INT DEFAULT 0,
    dibatalkan TINYINT(1) DEFAULT 0,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
);

-- Rincian layanan di dalam satu nota
CREATE TABLE detail_transaksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_layanan INT NOT NULL,
    jumlah DECIMAL(8,2) NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
);

-- ===== Data contoh =====
-- Password pada data contoh ditulis apa adanya karena ini data latihan.
-- Akun untuk mencoba aplikasi: marlina / marlina123 (karyawan), siti / siti123 (pelanggan)

INSERT INTO karyawan (username, password, nama, telepon, jabatan) VALUES
('marlina', 'marlina123', 'R. Marlina', '081350020001', 'Kasir'),
('hendra',  'hendra123',  'Hendra W.',  '081350020002', 'Petugas Cuci');

INSERT INTO pelanggan (username, password, nama, telepon, alamat, status, created_at, id_karyawan) VALUES
('siti', 'siti123', 'Siti A.', '081350010001', 'Jl. Soekarno Hatta Km 6 No. 12, Balikpapan', 'aktif',    '2026-10-01', 1),
('budi', 'budi123', 'Budi S.', '081350010002', 'Perum Taman Sari Blok C No. 5, Balikpapan',   'aktif',    '2026-10-03', 1),
('dewi', 'dewi123', 'Dewi K.', '081350010003', 'Jl. MT Haryono No. 25, Balikpapan',           'menunggu', '2026-10-19', NULL),
('andi', 'andi123', 'Andi P.', '081350010004', 'Jl. Jend. Sudirman No. 40, Balikpapan',       'menunggu', '2026-10-20', NULL);

INSERT INTO layanan (nama, satuan, tarif, estimasi, deskripsi, konfirmasi) VALUES
('Cuci + Setrika', 'Kg',  7000,   '2–3 hari', 'Bersih, wangi, dan rapi. Tinggal masuk lemari.', 0),
('Cuci Kering',    'Kg',  5000,   '2 hari',   'Cucian bersih dan kering, tanpa repot di rumah.', 0),
('Setrika Saja',   'Kg',  5000,   '1–2 hari', 'Bebas kusut, siap menemani aktivitasmu.', 0),
('Bed Cover',      'Pcs', 25000,  '3 hari',   'Tidur lebih nyaman dengan bed cover bersih.', 0),
('Selimut',        'Pcs', 15000,  '2–3 hari', 'Selimut bersih, hangat, dan wangi.', 0),
('Matras',         'Pcs', 100000, '',         '', 1),
('Boneka',         'Pcs', 15000,  '',         '', 1),
('Gorden',         'Kg',  15000,  '',         '', 1),
('Karpet',         'm²',  15000,  '',         '', 1);

INSERT INTO transaksi (no_nota, id_pelanggan, id_karyawan, tanggal, status_cucian, status_bayar, metode, tgl_bayar, antar_jemput, total) VALUES
('LE-2610-001', 1, 1,    '2026-10-05', 'Diambil',  'Lunas',       'Tunai', '2026-10-05', 0, 55000),
('LE-2610-002', 2, 1,    '2026-10-10', 'Diambil',  'Lunas',       'QRIS',  '2026-10-10', 0, 20000),
('LE-2610-003', 1, 2,    '2026-10-15', 'Selesai',  'Lunas',       'Tunai', '2026-10-15', 0, 21000),
('LE-2610-004', 2, 2,    '2026-10-18', 'Diproses', 'Belum Lunas', NULL,    NULL,         0, 60000),
('LE-2610-005', 1, NULL, '2026-10-20', 'Diterima', 'Belum Lunas', NULL,    NULL,         0, 28000);

INSERT INTO detail_transaksi (id_transaksi, id_layanan, jumlah, subtotal) VALUES
(1, 2, 2, 10000), (1, 5, 3, 45000),
(2, 3, 4, 20000),
(3, 1, 3, 21000),
(4, 1, 5, 35000), (4, 4, 1, 25000),
(5, 1, 4, 28000);
