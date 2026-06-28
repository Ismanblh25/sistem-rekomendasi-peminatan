<?php
// ============================================================
// riwayat.php — Riwayat Rekomendasi (per user)
// ============================================================
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Wajib login untuk melihat riwayat
requireLogin();

$pageTitle = 'Riwayat';
$user = currentUser();

// Handle hapus (hanya boleh hapus milik sendiri, kecuali admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hapusId = (int)$_POST['hapus_id'];

    // Verifikasi kepemilikan
    if (isAdmin()) {
        $conn->query("DELETE FROM hasil_rekomendasi WHERE id=$hapusId");
    } else {
        $conn->query("DELETE FROM hasil_rekomendasi WHERE id=$hapusId AND user_id={$user['id']}");
    }
    $_SESSION['success'] = 'Riwayat berhasil dihapus.';
    header('Location: riwayat.php');
    exit;
}

// Ambil riwayat — admin lihat semua, user hanya miliknya
if (isAdmin()) {
    $riwayat = $conn->query("
        SELECT hr.*, p.nama AS peminatan_nama, p.kode,
               u.nama AS user_nama, u.nim AS user_nim
        FROM hasil_rekomendasi hr
        JOIN peminatan p ON hr.peminatan_id = p.id
        LEFT JOIN users u ON hr.user_id = u.id
        ORDER BY hr.created_at DESC
    ");
} else {
    $uid = $user['id'];
    $riwayat = $conn->query("
        SELECT hr.*, p.nama AS peminatan_nama, p.kode
        FROM hasil_rekomendasi hr
        JOIN peminatan p ON hr.peminatan_id = p.id
        WHERE hr.user_id = $uid
        ORDER BY hr.created_at DESC
    ");
}

require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto px-6 py-10">
    <div class="flex items-start justify-between mb-6">
        <div>
            <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color:#6366f1">RIWAYAT</div>
            <h1 class="text-2xl font-bold text-gray-900">
                <?= isAdmin() ? 'Semua Hasil Rekomendasi' : 'Riwayat Rekomendasi Saya' ?>
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                <?= isAdmin()
                    ? 'Menampilkan seluruh riwayat dari semua mahasiswa.'
                    : 'Hasil rekomendasi yang pernah kamu kerjakan.' ?>
            </p>
        </div>
        <?php if (isAdmin()): ?>
        <a href="admin/index.php"
           class="text-xs border border-gray-200 px-3 py-1.5 rounded-lg bg-white text-gray-600 hover:bg-gray-50 flex items-center gap-1">
            <i class="ti ti-layout-dashboard"></i> Dashboard Admin
        </a>
        <?php endif; ?>
    </div>

    <?php
    // Ambil semua data ke array agar bisa dicek jumlahnya dan di-loop dengan benar
    $riwayatData = [];
    while ($r = $riwayat->fetch_assoc()) $riwayatData[] = $r;
    $totalRiwayat = count($riwayatData);
    ?>

    <?php if ($totalRiwayat === 0): ?>
    <div class="card p-12 text-center">
        <i class="ti ti-history text-5xl text-gray-300 block mb-4"></i>
        <div class="text-gray-400 text-sm mb-4">Belum ada riwayat rekomendasi.</div>
        <a href="rekomendasi.php"
           class="btn-cyan font-medium text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2">
            <i class="ti ti-player-play"></i> Mulai Rekomendasi
        </a>
    </div>
    <?php else: ?>
    <div class="card overflow-hidden mb-6">
        <?php
        foreach ($riwayatData as $no => $r):
            $isAI    = $r['kode'] === 'AI';
            $skor    = $isAI ? round($r['skor_ai']) : round($r['skor_cyber']);
            $iconCls = $isAI ? 'ti-robot text-blue-700' : 'ti-shield-lock text-green-700';
            $bgCls   = $isAI ? 'bg-blue-100' : 'bg-green-100';
            $tanggal = date('d M Y, H:i', strtotime($r['created_at']));
        ?>
        <div class="flex items-center gap-4 px-5 py-4 <?= ($no + 1) < $totalRiwayat ? 'border-b border-gray-50' : '' ?>">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 <?= $bgCls ?>">
                <i class="ti <?= $iconCls ?> text-base"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-gray-900 text-sm"><?= htmlspecialchars($r['peminatan_nama']) ?></div>
                <div class="text-xs text-gray-400 truncate">
                    <?php if (isAdmin() && isset($r['user_nama'])): ?>
                    <span class="text-indigo-500 font-medium"><?= htmlspecialchars($r['user_nama']) ?></span> ·
                    <?= htmlspecialchars($r['user_nim'] ?? '-') ?> ·
                    <?php else: ?>
                    <?= htmlspecialchars($r['nama']) ?> · <?= htmlspecialchars($r['nim']) ?> ·
                    <?php endif; ?>
                    <?= htmlspecialchars($r['semester']) ?> · <?= $tanggal ?>
                </div>
            </div>
            <div class="font-bold text-gray-900 text-base ml-auto flex-shrink-0"><?= $skor ?>%</div>
            <a href="hasil.php?id=<?= $r['id'] ?>"
               class="text-xs border border-gray-200 px-3 py-1.5 rounded-lg bg-white text-gray-600 hover:bg-gray-50 flex-shrink-0">
                Detail
            </a>
            <form method="POST" onsubmit="return confirm('Hapus riwayat ini?')">
                <input type="hidden" name="hapus_id" value="<?= $r['id'] ?>">
                <button type="submit"
                        class="text-xs border border-red-100 px-2 py-1.5 rounded-lg bg-white text-red-400 hover:bg-red-50">
                    <i class="ti ti-trash text-sm"></i>
                </button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="text-center">
        <a href="rekomendasi.php"
           class="btn-cyan font-medium text-sm px-6 py-3 rounded-lg inline-flex items-center gap-2">
            <i class="ti ti-refresh"></i> Isi Ulang Rekomendasi
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
