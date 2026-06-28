<?php
// ============================================================
// login.php — Halaman Login
// ============================================================
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Jika sudah login, langsung ke beranda
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim      = trim($_POST['nim']      ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$nim || !$password) {
        $error = 'NIM dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE nim = ? AND aktif = 1 LIMIT 1");
        $stmt->bind_param('s', $nim);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil — simpan ke session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_nim']  = $user['nim'];
            $_SESSION['user_role'] = $user['role'];

            // Redirect ke halaman yang diminta sebelumnya, atau beranda
            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        } else {
            $error = 'NIM atau password salah, atau akun tidak aktif.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — STT Nurul Fikri</title>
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
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; border-radius: 8px; padding: 10px 14px; font-size: .85rem; }
    </style>
</head>
<body class="bg-login min-h-screen flex items-center justify-center px-4">

<div style="width:100%;max-width:400px">

    <!-- Logo -->
    <div class="text-center mb-7">
        <img src="assets/logo.jpg" alt="Logo" class="w-14 h-14 mx-auto mb-3 object-contain">
        <div class="text-white font-semibold text-lg leading-tight">Sistem Rekomendasi Peminatan</div>
        <div class="text-blue-300 text-sm mt-1">STT Terpadu Nurul Fikri</div>
    </div>

    <!-- Card -->
    <div class="card p-7">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Masuk ke Akun</h1>
        <p class="text-sm text-gray-500 mb-6">Gunakan NIM dan password kamu untuk login.</p>

        <?php if ($error): ?>
        <div class="alert-error flex items-center gap-2 mb-5">
            <i class="ti ti-alert-circle flex-shrink-0"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                    NIM <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="nim"
                       value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>"
                       placeholder="Masukkan NIM kamu"
                       class="input-field"
                       autofocus>
            </div>
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                    Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password"
                           name="password"
                           id="pw"
                           placeholder="Masukkan password"
                           class="input-field pr-10">
                    <button type="button"
                            onclick="togglePw()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="ti ti-eye" id="pw-icon"></i>
                    </button>
                </div>
            </div>
            <button type="submit"
                    class="btn-primary w-full font-semibold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2">
                <i class="ti ti-login"></i> Masuk
            </button>
        </form>

        <div class="mt-5 pt-5 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-400">
                Belum punya akun?
                <a href="register.php" class="text-indigo-600 hover:underline font-medium">Daftar di sini</a>
            </p>
        </div>
    </div>

    <p class="text-center text-blue-300 text-xs mt-5">
        © <?= date('Y') ?> Program Studi Teknik Informatika
    </p>
</div>

<script>
function togglePw() {
    const pw   = document.getElementById('pw');
    const icon = document.getElementById('pw-icon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.className = 'ti ti-eye-off';
    } else {
        pw.type = 'password';
        icon.className = 'ti ti-eye';
    }
}
</script>
</body>
</html>
