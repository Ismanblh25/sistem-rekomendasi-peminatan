<?php
// ============================================================
// admin/index.php — Dashboard Administrator
// ============================================================
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Wajib admin
requireAdmin();

$pageTitle = 'Dashboard Admin';

// ── Statistik ─────────────────────────────────────────────
$totalUser   = $conn->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0];
$totalHasil  = $conn->query("SELECT COUNT(*) FROM hasil_rekomendasi")->fetch_row()[0];
$totalAI     = $conn->query("SELECT COUNT(*) FROM hasil_rekomendasi hr JOIN peminatan p ON hr.peminatan_id=p.id WHERE p.kode='AI'")->fetch_row()[0];
$totalCyber  = $conn->query("SELECT COUNT(*) FROM hasil_rekomendasi hr JOIN peminatan p ON hr.peminatan_id=p.id WHERE p.kode='CYBER'")->fetch_row()[0];

// ── 10 riwayat terbaru ────────────────────────────────────
$riwayatTerbaru = $conn->query("
    SELECT hr.*, p.nama AS peminatan_nama, p.kode,
           u.nama AS user_nama, u.nim AS user_nim
    FROM hasil_rekomendasi hr
    JOIN peminatan p ON hr.peminatan_id = p.id
    LEFT JOIN users u ON hr.user_id = u.id
    ORDER BY hr.created_at DESC
    LIMIT 10
");

require_once '../includes/header_admin.php';
?>

<div class="max-w-6xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color:#f59e0b">ADMINISTRATOR</div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
            <p class="text-sm text-gray-500 mt-1">Selamat datang, <?= htmlspecialchars(currentUser()['nama']) ?>.</p>
        </div>
        <a href="users.php"
           class="btn-cyan font-medium text-sm px-4 py-2.5 rounded-lg inline-flex items-center gap-2">
            <i class="ti ti-users"></i> Kelola User
        </a>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i class="ti ti-users text-blue-700 text-lg"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?= $totalUser ?></div>
                    <div class="text-xs text-gray-500">Total Mahasiswa</div>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <i class="ti ti-chart-bar text-indigo-700 text-lg"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?= $totalHasil ?></div>
                    <div class="text-xs text-gray-500">Total Rekomendasi</div>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i class="ti ti-robot text-blue-700 text-lg"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?= $totalAI ?></div>
                    <div class="text-xs text-gray-500">Rekomen. AI</div>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                    <i class="ti ti-shield-lock text-green-700 text-lg"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?= $totalCyber ?></div>
                    <div class="text-xs text-gray-500">Rekomen. Cyber</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Terbaru -->
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <div class="font-semibold text-gray-900">10 Rekomendasi Terbaru</div>
                <div class="text-xs text-gray-400 mt-0.5">Dari seluruh mahasiswa</div>
            </div>
            <a href="../riwayat.php" class="text-xs text-indigo-600 hover:underline">Lihat semua →</a>
        </div>

        <?php if ($riwayatTerbaru->num_rows === 0): ?>
        <div class="p-10 text-center text-gray-400 text-sm">Belum ada data rekomendasi.</div>
        <?php else: ?>
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Mahasiswa</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Peminatan</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Skor</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Tanggal</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
            <?php while ($r = $riwayatTerbaru->fetch_assoc()):
                $isAI  = $r['kode'] === 'AI';
                $skor  = $isAI ? round($r['skor_ai']) : round($r['skor_cyber']);
            ?>
            <tr class="border-t border-gray-50 hover:bg-gray-50 transition">
                <td class="px-5 py-3">
                    <div class="text-sm font-medium text-gray-900">
                        <?= htmlspecialchars($r['user_nama'] ?? $r['nama']) ?>
                    </div>
                    <div class="text-xs text-gray-400">
                        <?= htmlspecialchars($r['user_nim'] ?? $r['nim']) ?>
                        · <?= htmlspecialchars($r['semester']) ?>
                    </div>
                </td>
                <td class="px-5 py-3">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full
                                 <?= $isAI ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' ?>">
                        <i class="ti <?= $isAI ? 'ti-robot' : 'ti-shield-lock' ?>"></i>
                        <?= htmlspecialchars($r['peminatan_nama']) ?>
                    </span>
                </td>
                <td class="px-5 py-3 font-semibold text-gray-900 text-sm"><?= $skor ?>%</td>
                <td class="px-5 py-3 text-xs text-gray-400">
                    <?= date('d M Y', strtotime($r['created_at'])) ?>
                </td>
                <td class="px-5 py-3">
                    <a href="../hasil.php?id=<?= $r['id'] ?>"
                       class="text-xs text-indigo-600 hover:underline">Detail</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
