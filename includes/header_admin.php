<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?> — STT Nurul Fikri</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <style>
        *{font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif}
        /* === ADMIN NAVBAR — warna gelap abu/slate === */
        .nav-admin{background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);}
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
        .alert-success{background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;border-radius:8px;padding:10px 14px;font-size:.85rem}
        .alert-error{background:#fee2e2;border:1px solid #fca5a5;color:#b91c1c;border-radius:8px;padding:10px 14px;font-size:.85rem}
        /* Dropdown user */
        .user-menu{position:relative;display:inline-block}
        .user-dropdown{display:none;position:absolute;right:0;top:100%;margin-top:6px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;min-width:180px;box-shadow:0 4px 20px rgba(0,0,0,.1);z-index:50}
        .user-menu:hover .user-dropdown{display:block}
        /* Badge admin di navbar */
        .admin-badge{background:#f59e0b;color:#1c1917;font-size:.6rem;font-weight:700;letter-spacing:.05em;padding:1px 6px;border-radius:20px;text-transform:uppercase}
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

<?php
require_once __DIR__ . '/auth.php';
requireAdmin(); // Halaman ini wajib admin
?>

<!-- ===== ADMIN NAVBAR ===== -->
<nav class="nav-admin shadow-md border-b border-slate-700">
    <div class="max-w-7xl mx-auto px-6 h-14 flex items-center justify-between">

        <!-- Kiri: Logo + Label Admin -->
        <a href="../admin/index.php" class="flex items-center gap-3">
            <img src="../assets/logo.jpg"
                alt="Logo" class="w-8 h-8 object-contain opacity-90">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-white text-sm font-semibold leading-tight">Admin Panel</span>
                    <span class="admin-badge">Admin</span>
                </div>
                <div class="text-xs leading-tight text-white">Sistem Rekomendasi Peminatan TI</div>
            </div>
        </a>

        <!-- Tengah: Menu navigasi admin -->
        <div class="flex items-center gap-1">
            <?php
            $adminNavLinks = [
                'index.php' => ['label' => 'Dashboard',  'icon' => 'ti-layout-dashboard'],
                'users.php' => ['label' => 'Kelola User', 'icon' => 'ti-users'],
            ];
            $currentPage = basename($_SERVER['PHP_SELF']);
            foreach ($adminNavLinks as $file => $item):
                $isActive = ($currentPage === $file);
            ?>
            <a href="<?= $file ?>"
               class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium transition
                      <?= $isActive
                        ? 'bg-amber-500 text-white'
                        : 'text-white hover:bg-slate-700' ?>
                <i class="ti <?= $item['icon'] ?>"></i>
                <?= $item['label'] ?>
            </a>
            <?php endforeach; ?>

            <!-- Tombol kembali ke situs user -->
            <a href="../index.php"
               class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium
                      text-white hover:text-white hover:bg-slate-700 transition border border-slate-600 ml-2">
                <i class="ti ti-arrow-left text-xs"></i> Situs Utama
            </a>
        </div>

        <!-- Kanan: Info user admin -->
        <?php $u = currentUser(); ?>
        <div class="user-menu">
            <button class="flex items-center gap-2 bg-white bg-opacity-10 hover:bg-opacity-20
                           text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                <i class="ti ti-shield-check text-amber-400 text-base"></i>
                <span><?= htmlspecialchars($u['nama']) ?></span>
                <i class="ti ti-chevron-down text-xs"></i>
            </button>
            <div class="user-dropdown">
                <div class="px-4 py-3 border-b border-gray-100">
                    <div class="text-xs font-semibold text-gray-900"><?= htmlspecialchars($u['nama']) ?></div>
                    <div class="text-xs text-gray-500">NIM: <?= htmlspecialchars($u['nim']) ?></div>
                    <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700">
                        Administrator
                    </span>
                </div>
                <a href="../riwayat.php" class="flex items-center gap-2 px-4 py-2.5 text-xs text-gray-700 hover:bg-gray-50">
                    <i class="ti ti-history text-gray-400"></i> Riwayat Saya
                </a>
                <div class="border-t border-gray-100">
                    <a href="../logout.php" class="flex items-center gap-2 px-4 py-2.5 text-xs text-red-500 hover:bg-red-50">
                        <i class="ti ti-logout"></i> Keluar
                    </a>
                </div>
            </div>
        </div>

    </div>
</nav>

<!-- Breadcrumb admin -->
<div class="bg-slate-800 border-b border-slate-700">
    <div class="max-w-7xl mx-auto px-6 py-2 flex items-center gap-2 text-xs text-white">
        <i class="ti ti-home text-slate-500"></i>
        <a href="../index.php" class="hover:text-white transition">Beranda</a>
        <i class="ti ti-chevron-right text-slate-600 text-xs"></i>
        <span class="text-amber-400 font-medium"><?= htmlspecialchars($pageTitle ?? 'Admin') ?></span>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
<div class="max-w-7xl mx-auto px-6 mt-4">
    <div class="alert-success flex items-center gap-2">
        <i class="ti ti-circle-check"></i> <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="max-w-7xl mx-auto px-6 mt-4">
    <div class="alert-error flex items-center gap-2">
        <i class="ti ti-alert-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
</div>
<?php unset($_SESSION['error']); endif; ?>