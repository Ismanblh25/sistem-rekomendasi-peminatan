-- ============================================================
-- DATABASE: sistem_rekomendasi
-- STT Terpadu Nurul Fikri — Program Studi Teknik Informatika
--
-- CARA IMPORT:
-- 1. Buka phpMyAdmin → http://localhost/phpmyadmin
-- 2. Klik tab "Import" → pilih file ini → klik "Go"
-- ============================================================

CREATE DATABASE IF NOT EXISTS sistem_rekomendasi
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sistem_rekomendasi;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS hasil_rekomendasi;
DROP TABLE IF EXISTS pernyataan;
DROP TABLE IF EXISTS dimensi;
DROP TABLE IF EXISTS prospek_karir;
DROP TABLE IF EXISTS mata_kuliah;
DROP TABLE IF EXISTS peminatan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ── TABEL USERS ────────────────────────────────────────────
-- [FIX] Tabel ini sebelumnya tidak ada di database.sql
--       padahal dibutuhkan oleh login.php, register.php, auth.php
CREATE TABLE users (
  id         INT PRIMARY KEY AUTO_INCREMENT,
  nama       VARCHAR(150) NOT NULL,
  nim        VARCHAR(20)  NOT NULL UNIQUE,
  email      VARCHAR(100),
  password   VARCHAR(255) NOT NULL,
  role       ENUM('user','admin') DEFAULT 'user',
  aktif      TINYINT(1)   DEFAULT 1,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE peminatan (
  id         INT PRIMARY KEY AUTO_INCREMENT,
  kode       VARCHAR(10)  NOT NULL UNIQUE,
  nama       VARCHAR(100) NOT NULL,
  deskripsi  TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE mata_kuliah (
  id           INT PRIMARY KEY AUTO_INCREMENT,
  peminatan_id INT          NOT NULL,
  nama         VARCHAR(100) NOT NULL,
  deskripsi    TEXT,
  emoji        VARCHAR(10)  DEFAULT '📚',
  FOREIGN KEY (peminatan_id) REFERENCES peminatan(id) ON DELETE CASCADE
);

CREATE TABLE prospek_karir (
  id           INT PRIMARY KEY AUTO_INCREMENT,
  peminatan_id INT          NOT NULL,
  nama         VARCHAR(100) NOT NULL,
  FOREIGN KEY (peminatan_id) REFERENCES peminatan(id) ON DELETE CASCADE
);

CREATE TABLE dimensi (
  id     INT PRIMARY KEY AUTO_INCREMENT,
  nama   VARCHAR(100) NOT NULL,
  urutan INT DEFAULT 1
);

CREATE TABLE pernyataan (
  id          INT PRIMARY KEY AUTO_INCREMENT,
  dimensi_id  INT           NOT NULL,
  teks        TEXT          NOT NULL,
  bobot_ai    DECIMAL(3,2)  DEFAULT 1.00,
  bobot_cyber DECIMAL(3,2)  DEFAULT 1.00,
  urutan      INT           DEFAULT 1,
  FOREIGN KEY (dimensi_id) REFERENCES dimensi(id) ON DELETE CASCADE
);

-- [FIX] Kolom user_id ditambahkan agar hasil_rekomendasi
--       bisa terhubung ke akun user yang login
CREATE TABLE hasil_rekomendasi (
  id           INT PRIMARY KEY AUTO_INCREMENT,
  user_id      INT,
  nama         VARCHAR(150) NOT NULL,
  nim          VARCHAR(20)  NOT NULL,
  semester     VARCHAR(20)  NOT NULL,
  peminatan_id INT,
  skor_ai      DECIMAL(5,2) DEFAULT 0,
  skor_cyber   DECIMAL(5,2) DEFAULT 0,
  skor_dimensi JSON,
  jawaban      JSON,
  created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)      REFERENCES users(id)     ON DELETE SET NULL,
  FOREIGN KEY (peminatan_id) REFERENCES peminatan(id) ON DELETE SET NULL
);

-- ── AKUN ADMIN DEFAULT ─────────────────────────────────────
-- [FIX] Sebelumnya tidak ada akun admin default sama sekali
--       Username: admin | Password: admin123
INSERT INTO users (nama, nim, email, password, role, aktif) VALUES
('Administrator', 'admin', 'admin@nurul-fikri.ac.id',
 '$2y$10$TKh8H1.PfPT2a8GiDmGtW.BkqpWkKq08b.R8KmIiWKL5K.H4FrYTG',
 'admin', 1);

-- ── DATA PEMINATAN ─────────────────────────────────────────
INSERT INTO peminatan (kode, nama, deskripsi) VALUES
('AI',
 'Artificial Intelligence',
 'Peminatan yang berfokus pada pengembangan sistem cerdas yang dapat belajar, memahami, dan mengambil keputusan secara otomatis menggunakan teknik Machine Learning dan NLP.'),
('CYBER',
 'Cyber Security',
 'Peminatan yang berfokus pada perlindungan sistem, jaringan, dan data dari ancaman digital menggunakan teknik kriptografi, forensik digital, dan ethical hacking.');

-- ── MATA KULIAH ────────────────────────────────────────────
INSERT INTO mata_kuliah (peminatan_id, nama, deskripsi, emoji) VALUES
(1,'Machine Learning','Membuat model prediksi dan klasifikasi menggunakan algoritma pembelajaran mesin seperti regresi, decision tree, SVM, dan neural network.','🤖'),
(1,'Exploratory Data Analysis','Mengeksplorasi dan memvisualisasikan data untuk menemukan pola, distribusi, dan insight yang berguna sebelum pemodelan.','📊'),
(1,'Information Retrieval','Membangun sistem pencarian dan pengambilan informasi yang relevan dari kumpulan dokumen besar secara efisien dan akurat.','🔎'),
(1,'Data Mining','Teknik menemukan pola tersembunyi dari dataset besar menggunakan metode clustering dan association rules.','⛏️'),
(1,'Natural Language Processing','Membangun sistem yang mampu memahami, menganalisis, dan menghasilkan teks bahasa manusia secara otomatis.','💬'),
(1,'Pengolahan Citra','Memproses dan menganalisis gambar digital menggunakan teknik computer vision untuk deteksi objek dan pengenalan wajah.','🖼️'),
(2,'Dev Ops','Mempelajari kolaborasi antara development dan operations untuk membangun pipeline yang aman, efisien, dan otomatis.','⚙️'),
(2,'Keamanan Web','Memahami kerentanan umum aplikasi web seperti SQL Injection, XSS, dan CSRF, serta cara melindungi aplikasi dari serangan tersebut.','🌐'),
(2,'Digital Forensik','Teknik pengumpulan, analisis, dan preservasi bukti digital untuk investigasi insiden keamanan dan tindak pidana siber.','🔍'),
(2,'Kriptografi','Mempelajari dasar matematika dan implementasi teknik enkripsi untuk menjaga kerahasiaan, integritas, dan keaslian data.','🔐'),
(2,'Ethical Hacking','Menguji keamanan sistem secara legal melalui penetration testing dan vulnerability assessment untuk menemukan celah keamanan.','🎯');

-- ── PROSPEK KARIR ──────────────────────────────────────────
INSERT INTO prospek_karir (peminatan_id, nama) VALUES
(1,'Data Scientist'),(1,'ML Engineer'),(1,'AI Engineer'),
(1,'NLP Engineer'),(1,'Computer Vision Engineer'),(1,'Data Analyst'),
(2,'Security Analyst'),(2,'Penetration Tester'),(2,'SOC Engineer'),
(2,'Digital Forensik'),(2,'Cryptography Engineer');

-- ── DIMENSI ────────────────────────────────────────────────
INSERT INTO dimensi (nama, urutan) VALUES
('Keamanan Sistem', 1),
('Kecerdasan Buatan', 2),
('Kepribadian', 3),
('Akademik', 4);

-- ============================================================
-- PERNYATAAN + BOBOT (v2 — sudah diperbaiki)
-- ============================================================
INSERT INTO pernyataan (dimensi_id, teks, bobot_ai, bobot_cyber, urutan) VALUES

-- Dimensi 1: Keamanan Sistem (3 soal) → jawaban tinggi = Cyber
(1, 'Saya tertarik mempelajari cara melindungi sistem dan jaringan dari ancaman siber',
 0.30, 1.70, 1),
(1, 'Saya ingin memahami teknik ethical hacking dan keamanan aplikasi web',
 0.30, 1.70, 2),
(1, 'Saya lebih memilih bekerja sebagai security analyst atau penetration tester daripada data scientist',
 0.30, 1.70, 3),

-- Dimensi 2: Kecerdasan Buatan (3 soal) → jawaban tinggi = AI
(2, 'Saya senang menganalisis data untuk menemukan pola tersembunyi',
 1.70, 0.30, 1),
(2, 'Saya tertarik membangun sistem cerdas yang dapat belajar dan mengambil keputusan otomatis',
 1.70, 0.30, 2),
(2, 'Saya ingin bekerja di bidang machine learning atau data science',
 1.70, 0.30, 3),

-- Dimensi 3: Kepribadian (2 soal) → NETRAL
(3, 'Saya lebih suka bekerja dengan analisis logis dan sistematis dalam menyelesaikan masalah',
 1.00, 1.00, 1),
(3, 'Saya tertarik mengikuti perkembangan teknologi terkini dan ingin terlibat dalam penelitian',
 1.00, 1.00, 2),

-- Dimensi 4: Akademik (3 soal) → NETRAL
(4, 'Nilai mata kuliah pemrograman saya secara umum memuaskan',
 1.00, 1.00, 1),
(4, 'Saya pernah atau berencana mengikuti kompetisi atau proyek di bidang teknologi',
 1.00, 1.00, 2),
(4, 'Saya nyaman belajar mandiri dari berbagai sumber seperti jurnal, video, dan dokumentasi',
 1.00, 1.00, 3);
