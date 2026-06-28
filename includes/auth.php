<?php
// ============================================================
// includes/auth.php
// Helper autentikasi — include di halaman yang butuh login
// ============================================================

// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Wajib login. Jika belum, redirect ke halaman login.
 * Gunakan di semua halaman yang butuh autentikasi.
 */
function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        // [FIX] Redirect menggunakan path relatif agar tidak error
        //       saat project dijalankan di subfolder XAMPP
        $depth = substr_count(ltrim($_SERVER['PHP_SELF'], '/'), '/');
        $prefix = str_repeat('../', $depth);
        header('Location: ' . $prefix . 'login.php');
        exit;
    }
}

/**
 * Wajib role admin. Jika bukan admin, redirect ke beranda.
 */
function requireAdmin(): void {
    requireLogin();
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        $depth = substr_count(ltrim($_SERVER['PHP_SELF'], '/'), '/');
        $prefix = str_repeat('../', $depth);
        header('Location: ' . $prefix . 'index.php');
        exit;
    }
}

/**
 * Cek apakah user sudah login (tanpa redirect).
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

/**
 * Cek apakah user yang login adalah admin.
 */
function isAdmin(): bool {
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

/**
 * Ambil data user yang sedang login.
 */
function currentUser(): array {
    return [
        'id'   => $_SESSION['user_id']   ?? null,
        'nama' => $_SESSION['user_nama']  ?? '',
        'nim'  => $_SESSION['user_nim']   ?? '',
        'role' => $_SESSION['user_role']  ?? '',
    ];
}
