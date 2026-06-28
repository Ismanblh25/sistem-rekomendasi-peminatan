<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: rekomendasi.php'); exit; }

$stmt = $conn->prepare("
    SELECT hr.*, p.nama AS peminatan_nama, p.kode
    FROM hasil_rekomendasi hr
    JOIN peminatan p ON hr.peminatan_id = p.id
    WHERE hr.id = ?
");
$stmt->bind_param('i', $id);
$stmt->execute();
$hasil = $stmt->get_result()->fetch_assoc();
if (!$hasil) { header('Location: riwayat.php'); exit; }

$lawanKode = $hasil['kode'] === 'AI' ? 'CYBER' : 'AI';
$lawan     = $conn->query("SELECT * FROM peminatan WHERE kode='$lawanKode'")->fetch_assoc();

$pid      = (int)$hasil['peminatan_id'];
$mkResult = $conn->query("SELECT * FROM mata_kuliah WHERE peminatan_id=$pid");
$pkResult = $conn->query("SELECT * FROM prospek_karir WHERE peminatan_id=$pid");

$skorDimensi = json_decode($hasil['skor_dimensi'], true);

// PERBAIKAN: ambil skor AI dan Cyber dua-duanya
$bdAI    = $skorDimensi['ai']    ?? [];
$bdCyber = $skorDimensi['cyber'] ?? [];

$skorUtama = $hasil['kode'] === 'AI' ? round($hasil['skor_ai'])    : round($hasil['skor_cyber']);
$skorLawan = $hasil['kode'] === 'AI' ? round($hasil['skor_cyber']) : round($hasil['skor_ai']);
$selisih   = abs($skorUtama - $skorLawan);

$pageTitle = 'Hasil Rekomendasi';
require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto px-6 py-10">

    <!-- STEPPER selesai -->
    <div class="flex items-center mb-8">
        <?php foreach (['Profil','Kuesioner','Konfirmasi'] as $i => $lbl): ?>
        <div class="flex flex-col items-center gap-1">
            <div class="stepper-done w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold">
                <i class="ti ti-check text-sm"></i>
            </div>
            <span class="text-xs font-medium text-gray-700"><?= $lbl ?></span>
        </div>
        <?php if ($i < 2): ?>
        <div class="stepper-line stepper-line-done mx-2"></div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- KARTU HASIL UTAMA -->
    <div class="card p-6 mb-4">
        <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full mb-3"
              style="background:#dbeafe;color:#1d4ed8">Peminatan yang Direkomendasikan</span>
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    <?= htmlspecialchars($hasil['peminatan_nama']) ?>
                </h2>
                <p class="text-sm text-gray-500 leading-relaxed" style="max-width:420px">
                    Berdasarkan jawaban kuesionermu, kamu memiliki ketertarikan lebih kuat pada peminatan
                    <strong><?= htmlspecialchars($hasil['peminatan_nama']) ?></strong>.
                    Skor kecocokanmu <?= $selisih ?> poin lebih tinggi dari peminatan lainnya.
                </p>
            </div>
            <div class="w-20 h-20 rounded-full border-4 border-gray-900 flex flex-col items-center justify-center flex-shrink-0">
                <span class="text-xl font-bold text-gray-900 leading-none"><?= $skorUtama ?>%</span>
                <span class="text-xs text-gray-400 mt-0.5">Kecocokan</span>
            </div>
        </div>

        <!-- Perbandingan -->
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div class="card p-4 win-card">
                <div class="flex items-center gap-2 text-sm font-semibold text-gray-900 mb-2">
                    <i class="ti ti-<?= $hasil['kode']==='AI' ? 'robot' : 'shield-lock' ?> text-base"></i>
                    <?= htmlspecialchars($hasil['peminatan_nama']) ?>
                </div>
                <div class="text-2xl font-bold text-gray-900"><?= $skorUtama ?>%</div>
                <div class="progress-bar my-2">
                    <div class="progress-fill" style="width:<?= $skorUtama ?>%"></div>
                </div>
                <span class="text-xs text-gray-400">Sangat direkomendasikan</span>
            </div>
            <div class="card p-4">
                <div class="flex items-center gap-2 text-sm font-semibold text-gray-900 mb-2">
                    <i class="ti ti-<?= $lawanKode==='AI' ? 'robot' : 'shield-lock' ?> text-base"></i>
                    <?= htmlspecialchars($lawan['nama']) ?>
                </div>
                <div class="text-2xl font-bold text-gray-400"><?= $skorLawan ?>%</div>
                <div class="progress-bar my-2">
                    <div class="progress-fill" style="width:<?= $skorLawan ?>%;background:#94a3b8"></div>
                </div>
                <span class="text-xs text-gray-400">Alternatif</span>
            </div>
        </div>

        <!-- Penjelasan algoritma -->
        <div class="bg-gray-50 border-l-4 border-indigo-400 rounded-r-lg p-3 text-xs text-gray-500 leading-relaxed">
            <strong class="text-gray-700">Cara sistem menghitung:</strong>
            Skor dihitung dari bobot jawaban per dimensi menggunakan logika <em>rule-based scoring</em>.
            Setiap jawaban (1–5) dikalikan bobot dimensi masing-masing peminatan, kemudian
            dinormalisasi ke skala 0–100.
        </div>
    </div>

    <!-- BREAKDOWN SKOR: AI dan Cyber berdampingan -->
    <?php if (!empty($bdAI) || !empty($bdCyber)): ?>
    <div class="card p-6 mb-4">
        <h3 class="font-bold text-gray-900 mb-1">Breakdown Skor per Dimensi</h3>
        <p class="text-xs text-gray-400 mb-4">Perbandingan skor kamu di setiap dimensi untuk kedua peminatan</p>
        <div class="flex flex-col gap-3">
            <?php
            $semuaDimensi = array_unique(array_merge(array_keys($bdAI), array_keys($bdCyber)));
            foreach ($semuaDimensi as $dim):
                $sAI    = $bdAI[$dim]    ?? 0;
                $sCyber = $bdCyber[$dim] ?? 0;
            ?>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs font-semibold text-gray-700 mb-3"><?= htmlspecialchars($dim) ?></div>
                <!-- Baris AI -->
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-xs text-gray-500 flex-shrink-0" style="width:170px">
                        <i class="ti ti-robot" style="color:#1d4ed8"></i> Artificial Intelligence
                    </span>
                    <div class="flex-1 progress-bar">
                        <div class="progress-fill" style="width:<?= $sAI ?>%;background:#1d4ed8"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-900 flex-shrink-0 text-right" style="width:52px">
                        <?= $sAI ?>/100
                    </span>
                </div>
                <!-- Baris Cyber -->
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500 flex-shrink-0" style="width:170px">
                        <i class="ti ti-shield-lock" style="color:#065f46"></i> Cyber Security
                    </span>
                    <div class="flex-1 progress-bar">
                        <div class="progress-fill" style="width:<?= $sCyber ?>%;background:#065f46"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-900 flex-shrink-0 text-right" style="width:52px">
                        <?= $sCyber ?>/100
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- MATA KULIAH -->
    <div class="card p-6 mb-4">
        <h3 class="font-bold text-gray-900 mb-4">Mata Kuliah yang Direkomendasikan</h3>
        <div class="grid grid-cols-2 gap-3">
            <?php while ($mk = $mkResult->fetch_assoc()): ?>
            <div class="border border-gray-100 rounded-lg p-3 flex items-start gap-3">
                <span class="text-xl flex-shrink-0"><?= $mk['emoji'] ?></span>
                <div>
                    <div class="font-semibold text-gray-900 text-sm"><?= htmlspecialchars($mk['nama']) ?></div>
                    <div class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?= htmlspecialchars($mk['deskripsi']) ?></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- PROSPEK KARIR -->
    <div class="card p-6 mb-6">
        <h3 class="font-bold text-gray-900 mb-3">Prospek Karir</h3>
        <div class="flex flex-wrap gap-2">
            <?php while ($pk = $pkResult->fetch_assoc()): ?>
            <span class="chip text-xs px-3 py-1.5"><?= htmlspecialchars($pk['nama']) ?></span>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- TOMBOL -->
    <div class="flex justify-between">
        <a href="rekomendasi.php"
           class="bg-white border border-gray-200 text-gray-600 text-sm px-4 py-2.5 rounded-lg inline-flex items-center gap-2">
            <i class="ti ti-refresh"></i> Coba Ulang
        </a>
        <div class="flex gap-2">
            <a href="riwayat.php"
               class="bg-white border border-gray-200 text-gray-600 text-sm px-4 py-2.5 rounded-lg inline-flex items-center gap-2">
                <i class="ti ti-history"></i> Lihat Riwayat
            </a>
            <a href="info.php"
               class="btn-cyan font-medium text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2">
                Info Peminatan <i class="ti ti-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
