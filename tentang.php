<?php
session_start();
require_once 'includes/db.php';
$pageTitle = 'Tentang Sistem';
require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto px-6 py-10">

    <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color:#6366f1">TENTANG</div>
    <h1 class="text-2xl font-bold text-gray-900 mb-1">Tentang Sistem</h1>
    <p class="text-sm text-gray-500 mb-8">Informasi mengenai sistem rekomendasi mata kuliah peminatan ini.</p>

    <!-- Deskripsi Sistem -->
    <div class="card p-6 mb-5">
        <h2 class="font-bold text-gray-900 text-base mb-3">Apa itu Sistem Rekomendasi Peminatan?</h2>
        <p class="text-sm text-gray-600 leading-relaxed mb-3">
            Sistem Rekomendasi Mata Kuliah Peminatan adalah aplikasi berbasis web yang dirancang
            untuk membantu mahasiswa Program Studi Teknik Informatika STT Terpadu Nurul Fikri
            dalam menentukan pilihan peminatan yang paling sesuai dengan minat, kepribadian,
            dan tujuan karir mereka.
        </p>
        <p class="text-sm text-gray-600 leading-relaxed">
            Sistem ini dikembangkan menggunakan pendekatan <strong>User-Centered Design (UCD)</strong>
            yang menempatkan kebutuhan pengguna sebagai dasar utama perancangan. Rekomendasi
            dihasilkan melalui metode <strong>rule-based scoring</strong> berdasarkan jawaban
            kuesioner preferensi mahasiswa.
        </p>
    </div>

    <!-- Metode -->
    <div class="card p-6 mb-5">
        <h2 class="font-bold text-gray-900 text-base mb-4">Metode yang Digunakan</h2>
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs font-bold tracking-widest uppercase mb-2" style="color:#6366f1">Pendekatan</div>
                <div class="font-semibold text-gray-900 text-sm mb-1">User-Centered Design (UCD)</div>
                <div class="text-xs text-gray-500 leading-relaxed">
                    Perancangan sistem didasarkan pada hasil analisis kebutuhan pengguna
                    melalui kuesioner yang disebarkan kepada mahasiswa TI STT Nurul Fikri.
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs font-bold tracking-widest uppercase mb-2" style="color:#6366f1">Algoritma</div>
                <div class="font-semibold text-gray-900 text-sm mb-1">Rule-Based Scoring</div>
                <div class="text-xs text-gray-500 leading-relaxed">
                    Setiap jawaban kuesioner dikalikan bobot per dimensi, dijumlahkan,
                    lalu dinormalisasi ke skala 0–100 untuk menghasilkan skor kecocokan.
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs font-bold tracking-widest uppercase mb-2" style="color:#6366f1">Teknologi</div>
                <div class="font-semibold text-gray-900 text-sm mb-1">PHP Native + MySQL</div>
                <div class="text-xs text-gray-500 leading-relaxed">
                    Dikembangkan menggunakan PHP Native untuk backend dan MySQL
                    sebagai database. Frontend menggunakan HTML, CSS, dan JavaScript.
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-xs font-bold tracking-widest uppercase mb-2" style="color:#6366f1">Pengujian</div>
                <div class="font-semibold text-gray-900 text-sm mb-1">System Usability Scale (SUS)</div>
                <div class="text-xs text-gray-500 leading-relaxed">
                    Sistem diuji menggunakan metode SUS untuk mengukur tingkat
                    kemudahan penggunaan dari perspektif pengguna.
                </div>
            </div>
        </div>
    </div>

    <!-- Dimensi Kuesioner -->
    <div class="card p-6">
        <h2 class="font-bold text-gray-900 text-base mb-2">Dimensi Penilaian Kuesioner</h2>
        <p class="text-sm text-gray-500 mb-4">
            Rekomendasi dihasilkan berdasarkan 4 dimensi penilaian dengan total 10 pernyataan Likert skala 1–5.
        </p>
        <div class="grid grid-cols-2 gap-3">
            <?php
            $dimensiList = $conn->query("SELECT * FROM dimensi ORDER BY urutan");
            $colors    = ['#dbeafe','#ede9fe','#d1fae5','#fef3c7'];
            $txtColors = ['#1d4ed8','#7c3aed','#065f46','#92400e'];
            $i = 0;
            while ($d = $dimensiList->fetch_assoc()):
                $jml = $conn->query("SELECT COUNT(*) as jml FROM pernyataan WHERE dimensi_id={$d['id']}")->fetch_assoc()['jml'];
            ?>
            <div class="border border-gray-100 rounded-lg p-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0"
                     style="background:<?= $colors[$i] ?>;color:<?= $txtColors[$i] ?>">
                    <?= $i+1 ?>
                </div>
                <div>
                    <div class="font-semibold text-gray-900 text-sm"><?= htmlspecialchars($d['nama']) ?></div>
                    <div class="text-xs text-gray-400 mt-0.5"><?= $jml ?> pernyataan</div>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
