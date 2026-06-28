<?php
// ============================================================
// KONFIGURASI DATABASE
// Sesuaikan dengan pengaturan MySQL di komputer kamu
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Kosong jika pakai XAMPP default

// [FIX] Nama database diperbaiki dari 'sistem_rekom' menjadi
//       'sistem_rekomendasi' agar sesuai dengan database.sql
define('DB_NAME', 'sistem_rekomendasi');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;color:#b91c1c;background:#fef2f2;border:1px solid #fca5a5;border-radius:8px;margin:40px auto;max-width:500px">
        <strong>Gagal terhubung ke database.</strong><br><br>
        Error: ' . $conn->connect_error . '<br><br>
        <em>Pastikan MySQL sudah berjalan dan kamu sudah mengimport file <code>database.sql</code>.</em>
    </div>');
}
