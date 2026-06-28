<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Sistem Rekomendasi Peminatan TI') ?> — STT Nurul Fikri</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <style>
        *{font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif}
        .nav-dark{background: linear-gradient(135deg, #0066cc 0%, #0057b8 50%, #0047a3 100%);}
        .hero-gradient{background:linear-gradient(135deg,#0b1f4d 0%,#123a7a 50%,#0b1f4d 100%);}
        .btn-cyan{background:#1565C0;color:#fff;transition:background .15s;}
        .btn-cyan:hover{background:#0D47A1;}
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:12px}
        .chip{background:#f1f5f9;border:1px solid #e2e8f0;border-radius:20px}
        .progress-bar{height:5px;background:#e2e8f0;border-radius:3px;overflow:hidden}
        .progress-fill{height:100%;border-radius:3px;background:#0f172a;transition:width .6s}
        .win-card{border:2px solid #0f172a!important}
        .dim-header{color:#6366f1;font-size:.7rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase}
        .tab-active{background:#0f172a;color:#fff;border-color:#0f172a}
        .tab-inactive{background:#fff;color:#374151;border-color:#e2e8f0}
        .stepper-done{background:#06b6d4;color:#fff}
        .stepper-active{background:#0f172a;color:#fff}
        .stepper-idle{background:#e2e8f0;color:#94a3b8}
        .stepper-line{height:2px;background:#e2e8f0;flex:1}
        .stepper-line-done{background:#06b6d4}
        input[type=radio]{accent-color:#06b6d4}
        .alert-success{background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;border-radius:8px;padding:10px 14px;font-size:.85rem}
        .alert-error{background:#fee2e2;border:1px solid #fca5a5;color:#b91c1c;border-radius:8px;padding:10px 14px;font-size:.85rem}
        /* Dropdown user */
        .user-menu{position:relative;display:inline-block}
        .user-dropdown{display:none;position:absolute;right:0;top:100%;margin-top:6px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;min-width:180px;box-shadow:0 4px 20px rgba(0,0,0,.1);z-index:50}
        .user-menu:hover .user-dropdown{display:block}
    </style>
</head>
<body class="bg-blue-50 min-h-screen">

<?php
// Sertakan auth helper jika belum di-include
require_once __DIR__ . '/auth.php';
?>

<nav class="nav-dark shadow-sm">
    <div class="max-w-6xl mx-auto px-6 h-14 flex items-center justify-between">
        <a href="index.php" class="flex items-center gap-3">
            <img src="assets/logo.jpg"
                 alt="Logo" class="w-10 h-10 object-contain">
            <div>
                <div class="text-white text-sm font-medium leading-tight">Sistem Rekomendasi</div>
                <div class="text-xs leading-tight" style="color:#ffffff">Peminatan Teknik Informatika</div>
            </div>
        </a>

        <div class="flex items-center gap-1">
            <?php
            $navLinks = [
                'index.php'       => 'Beranda',
                'info.php'        => 'Info Peminatan',
                'rekomendasi.php' => 'Rekomendasi',
                'riwayat.php'     => 'Riwayat',
                'tentang.php'     => 'Tentang Sistem',
            ];
            // Tambahkan menu Admin jika user adalah admin
            if (isAdmin()) {
                $navLinks['admin/index.php'] = 'Admin';
            }
            $currentPage = basename($_SERVER['PHP_SELF']);
            foreach ($navLinks as $file => $label):
                $isActive = ($currentPage === basename($file));
                $isAdminLink = str_starts_with($file, 'admin/');
            ?>
            <a href="<?= $file ?>"
               class="px-3 py-1.5 rounded-md text-xs font-medium transition
                      <?= $isActive ? 'text-white bg-slate-700' : 'text-slate-400 hover:text-white hover:bg-slate-800' ?>
                      <?= $isAdminLink ? 'border border-yellow-400 text-yellow-300 hover:text-yellow-200' : '' ?>">
                <?= $isAdminLink ? '<i class="ti ti-shield-lock mr-1"></i>' : '' ?><?= $label ?>
            </a>
            <?php endforeach; ?>

            <!-- Tombol Login / Dropdown User -->
            <?php if (isLoggedIn()): $u = currentUser(); ?>
            <div class="user-menu ml-2">
                <button class="flex items-center gap-2 bg-white bg-opacity-10 hover:bg-opacity-20
                               text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                    <i class="ti ti-user-circle text-base"></i>
                    <span><?= htmlspecialchars($u['nama']) ?></span>
                    <i class="ti ti-chevron-down text-xs"></i>
                </button>
                <div class="user-dropdown">
                    <div class="px-4 py-3 border-b border-gray-100">
                        <div class="text-xs font-semibold text-gray-900"><?= htmlspecialchars($u['nama']) ?></div>
                        <div class="text-xs text-gray-500">NIM: <?= htmlspecialchars($u['nim']) ?></div>
                        <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full
                              <?= $u['role'] === 'admin' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' ?>">
                            <?= $u['role'] === 'admin' ? 'Administrator' : 'Mahasiswa' ?>
                        </span>
                    </div>
                    <?php if (isAdmin()): ?>
                    <a href="admin/index.php" class="flex items-center gap-2 px-4 py-2.5 text-xs text-gray-700 hover:bg-gray-50">
                        <i class="ti ti-layout-dashboard text-gray-400"></i> Dashboard Admin
                    </a>
                    <?php endif; ?>
                    <a href="riwayat.php" class="flex items-center gap-2 px-4 py-2.5 text-xs text-gray-700 hover:bg-gray-50">
                        <i class="ti ti-history text-gray-400"></i> Riwayat Saya
                    </a>
                    <div class="border-t border-gray-100">
                        <a href="logout.php" class="flex items-center gap-2 px-4 py-2.5 text-xs text-red-500 hover:bg-red-50">
                            <i class="ti ti-logout"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <a href="login.php"
               class="ml-2 flex items-center gap-1.5 bg-white text-blue-800 text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-blue-50 transition">
                <i class="ti ti-login"></i> Login
            </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?php if (isset($_SESSION['success'])): ?>
<div class="max-w-6xl mx-auto px-6 mt-4">
    <div class="alert-success flex items-center gap-2">
        <i class="ti ti-circle-check"></i> <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="max-w-6xl mx-auto px-6 mt-4">
    <div class="alert-error flex items-center gap-2">
        <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
</div>
<?php unset($_SESSION['error']); endif; ?>
