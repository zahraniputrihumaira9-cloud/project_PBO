-- Database untuk Aplikasi KasKu (Sistem Manajemen Kas & Event Kampus)
-- Import file ini melalui http://localhost/phpmyadmin

CREATE DATABASE IF NOT EXISTS kasku_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kasku_db;

-- 1. Tabel Users (Menyimpan Pengurus & Anggota)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('pengurus', 'anggota') NOT NULL DEFAULT 'anggota',
    jabatan VARCHAR(50) DEFAULT 'Anggota Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Kas Transaksi (Pemasukan & Pengeluaran)
CREATE TABLE IF NOT EXISTS kas_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    nominal DECIMAL(12, 2) NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- 3. Tabel Events (Event Kampus)
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penanggung_jawab_id INT NOT NULL,
    nama_event VARCHAR(150) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    tanggal_event DATE NOT NULL,
    status ENUM('rencana', 'berjalan', 'selesai') NOT NULL DEFAULT 'rencana',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (penanggung_jawab_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- 4. Tabel Anggaran Event (Komposisi dengan Events)
CREATE TABLE IF NOT EXISTS event_anggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    item_kebutuhan VARCHAR(100) NOT NULL,
    estimasi_biaya DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- 5. Tabel Pendaftaran Event (Asosiasi Event & Anggota)
CREATE TABLE IF NOT EXISTS event_peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    status_hadir ENUM('terdaftar', 'hadir') NOT NULL DEFAULT 'terdaftar',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unik_peserta_event (event_id, user_id)
);

-- Data Awal (Password semua akun demo: 123456)
INSERT INTO users (nama, nim, email, password, role, jabatan) VALUES
('Rani', '60200125001', 'rani@kasku.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengurus', 'Ketua Umum'),
('Kiki', '60200125002', 'kiki@kasku.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengurus', 'Bendahara'),
('Rifat', '60200125003', 'rifat@kasku.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengurus', 'Koordinator Event'),
('Acha', '60200125004', 'acha@kasku.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'Anggota Divisi IT');

INSERT INTO kas_transaksi (user_id, jenis, kategori, nominal, keterangan, tanggal) VALUES
(2, 'pemasukan', 'Iuran Bulanan', 500000.00, 'Iuran kas anggota bulan Desember', '2026-12-01'),
(2, 'pemasukan', 'Dana Sponsor', 1500000.00, 'Sponsor Seminar Tech Kampus', '2026-12-05'),
(2, 'pengeluaran', 'Perlengkapan Event', 350000.00, 'Cetak spanduk & sertifikat seminar', '2026-12-08');

INSERT INTO events (penanggung_jawab_id, nama_event, lokasi, tanggal_event, status) VALUES
(3, 'Workshop PHP OOP & SOLID', 'Aula Fakultas Sains & Teknologi', '2026-12-20', 'rencana'),
(1, 'Rapat Evaluasi Akhir Tahun', 'Sekretariat Himpunan', '2026-12-28', 'rencana');

INSERT INTO event_anggaran (event_id, item_kebutuhan, estimasi_biaya) VALUES
(1, 'Konsumsi Pemateri & Peserta', 400000.00),
(1, 'Sertifikat & ID Card Panitia', 150000.00),
(2, 'Snack Rapat', 120000.00);

INSERT INTO event_peserta (event_id, user_id, status_hadir) VALUES
(1, 4, 'terdaftar'),
(1, 2, 'terdaftar');
