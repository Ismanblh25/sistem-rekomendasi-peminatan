<?php
// ============================================================
// register.php — Pendaftaran Akun User Baru
// ============================================================
session_start();
require_once 'includes/db.php';

// Jika sudah login, redirect
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']      ?? '');
    $nim       = trim($_POST['nim']       ?? '');
    $email     = trim($_POST['email']     ?? '');
    $password  = trim($_POST['password']  ?? '');
    $password2 = trim($_POST['password2'] ?? '');

    // Validasi
    if (!$nama || !$nim || !$password) {
        $error = 'Nama, NIM, dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Cek NIM sudah terdaftar
        $check = $conn->prepare("SELECT id FROM users WHERE nim = ?");
        $check->bind_param('s', $nim);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'NIM sudah terdaftar. Gunakan NIM lain atau langsung login.';
        } else {
            // Simpan user baru
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare(
                "INSERT INTO users (nama, nim, email, password, role) VALUES (?, ?, ?, ?, 'user')"
            );
            $stmt->bind_param('ssss', $nama, $nim, $email, $hash);
            if ($stmt->execute()) {
                $success = 'Akun berhasil dibuat! Silakan login.';
            } else {
                $error = 'Gagal menyimpan data. Coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — STT Nurul Fikri</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        .bg-login { background: linear-gradient(135deg, #0b1f4d 0%, #123a7a 50%, #0b1f4d 100%); }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; }
        .btn-primary { background: #1565C0; color: #fff; transition: background .15s; }
        .btn-primary:hover { background: #0D47A1; }
        .input-field { border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 12px; font-size: .875rem; width: 100%; outline: none; transition: border .15s; }
        .input-field:focus { border-color: #6366f1; }
        .alert-error   { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; border-radius: 8px; padding: 10px 14px; font-size: .85rem; }
        .alert-success { background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; border-radius: 8px; padding: 10px 14px; font-size: .85rem; }
    </style>
</head>
<body class="bg-login min-h-screen flex items-center justify-center px-4 py-8">

<div style="width:100%;max-width:420px">
    <!-- Logo -->
    <div class="text-center mb-6">
        <img src="assets/logo.jpg" alt="Logo" class="w-14 h-14 mx-auto mb-3 object-contain">
        <div class="text-white font-semibold text-lg leading-tight">Sistem Rekomendasi Peminatan</div>
        <div class="text-blue-300 text-sm mt-1">STT Terpadu Nurul Fikri</div>
    </div>

    <div class="card p-7">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Buat Akun Baru</h1>
        <p class="text-sm text-gray-500 mb-5">Daftar dengan NIM kamu untuk mengakses sistem.</p>

        <?php if ($error): ?>
        <div class="alert-error flex items-center gap-2 mb-4">
            <i class="ti ti-alert-circle flex-shrink-0"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert-success flex items-center gap-2 mb-4">
            <i class="ti ti-circle-check flex-shrink-0"></i>
            <?= htmlspecialchars($success) ?>
            <a href="login.php" class="ml-auto text-green-700 font-semibold text-xs underline">Login →</a>
        </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                       placeholder="Masukkan nama lengkap" class="input-field" autofocus>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">NIM <span class="text-red-500">*</span></label>
                <input type="text" name="nim"
                       value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>"
                       placeholder="Contoh: 2024050001" class="input-field">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Email <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="nama@student.nurul-fikri.ac.id" class="input-field">
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" placeholder="Min. 6 karakter" class="input-field">
            </div>
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password2" placeholder="Ulangi password" class="input-field">
            </div>
            <button type="submit"
                    class="btn-primary w-full font-semibold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2">
                <i class="ti ti-user-plus"></i> Buat Akun
            </button>
        </form>

        <div class="mt-5 pt-5 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-400">
                Sudah punya akun?
                <a href="login.php" class="text-indigo-600 hover:underline font-medium">Login di sini</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
