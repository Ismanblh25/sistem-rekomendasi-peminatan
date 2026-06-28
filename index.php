<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Beranda';
require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="hero-gradient px-8 py-14">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">

        <!-- KIRI -->
        <div>

            <div class="inline-flex items-center gap-2 border text-xs font-semibold px-3 py-1 rounded-full mb-5"
                 style="border-color:rgba(99,102,241,0.5);color:#a5b4fc">
                ✦ SISTEM BERBASIS PREFERENSI
            </div>

            <h1 class="text-4xl font-bold text-white leading-tight mb-4" style="max-width:600px">
                Temukan Peminatan TI
                <span style="color:#38bdf8"> yang</span><br>
                <span style="color:#a78bfa">Tepat</span> untukmu
            </h1>

            <p class="text-sm leading-relaxed mb-7"
               style="color:#94a3b8;max-width:500px">
                Sistem rekomendasi cerdas berbasis kuesioner untuk membantu mahasiswa
                Teknik Informatika STT Terpadu Nurul Fikri menemukan peminatan yang
                paling sesuai dengan minat dan tujuan karir.
            </p>

            <div class="flex gap-3">
                <a href="rekomendasi.php"
                   class="btn-cyan font-semibold text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2">
                    <i class="ti ti-arrow-right"></i> Mulai Rekomendasi
                </a>

                <a href="info.php"
                   class="text-white border text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2"
                   style="border-color:rgba(241,245,249,0.3)">
                    Lihat Info Peminatan
                </a>
            </div>

        </div>
<!-- KANAN IMAGE -->
<div class="flex justify-center items-center">
    <img src="assets/hero.png"
     alt="Hero"
     class="w-full max-w-sm opacity-90"
     style="filter: drop-shadow(0 0 40px rgba(56,189,248,.35));">
</div>

    </div>
</section>

<!-- CARA KERJA -->
<section class="max-w-6xl mx-auto px-6 py-12">
    <div class="text-center mb-8">
        <div class="text-xs font-bold tracking-widest uppercase mb-2" style="color:#6366f1">CARA KERJA</div>
        <h2 class="text-2xl font-bold text-gray-900">3 Langkah Mudah</h2>
        <p class="text-sm text-gray-500 mt-2">Ikuti langkah berikut untuk mendapatkan rekomendasi peminatan yang akurat</p>
    </div>
    <div class="grid grid-cols-3 gap-5">
        <div class="card p-6 text-center">
            <div class="w-11 h-11 rounded-full flex items-center justify-center text-base font-bold mx-auto mb-3"
                 style="background:#dbeafe;color:#1d4ed8">1</div>
            <div class="font-semibold text-gray-900 mb-2">Isi Profil</div>
            <div class="text-xs text-gray-500 leading-relaxed">Cukup masukkan nama, NIM, dan semester kamu — hanya 3 data saja.</div>
        </div>
        <div class="card p-6 text-center">
            <div class="w-11 h-11 rounded-full flex items-center justify-center text-base font-bold mx-auto mb-3"
                 style="background:#ede9fe;color:#7c3aed">2</div>
            <div class="font-semibold text-gray-900 mb-2">Jawab Kuesioner</div>
            <div class="text-xs text-gray-500 leading-relaxed">Jawab 10 pernyataan Likert sesuai minat dan preferensimu. Tidak ada jawaban salah.</div>
        </div>
        <div class="card p-6 text-center">
            <div class="w-11 h-11 rounded-full flex items-center justify-center text-base font-bold mx-auto mb-3"
                 style="background:#d1fae5;color:#065f46">3</div>
            <div class="font-semibold text-gray-900 mb-2">Lihat Hasil</div>
            <div class="text-xs text-gray-500 leading-relaxed">Sistem memberikan rekomendasi lengkap dengan skor, mata kuliah, dan prospek karir.</div>
        </div>
    </div>
    <div class="text-center mt-8">
        <a href="rekomendasi.php"
           class="btn-cyan font-semibold text-sm px-6 py-3 rounded-lg inline-flex items-center gap-2">
            <i class="ti ti-player-play"></i> Mulai Sekarang
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
