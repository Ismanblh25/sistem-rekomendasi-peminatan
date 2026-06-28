<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Wajib login
requireLogin();

$pageTitle = 'Rekomendasi';
$user = currentUser();

// ── Ambil data dimensi & pernyataan ──────────────────────────
$dimensiResult  = $conn->query("SELECT * FROM dimensi ORDER BY urutan");
$dimensiArr     = [];
while ($d = $dimensiResult->fetch_assoc()) $dimensiArr[] = $d;

$pernyataanResult = $conn->query("
    SELECT p.*, d.nama AS nama_dimensi, d.id AS dim_id
    FROM pernyataan p
    JOIN dimensi d ON p.dimensi_id = d.id
    ORDER BY p.dimensi_id, p.urutan
");
$pernyataanPerDimensi = [];
$semuaPernyataan      = [];
while ($p = $pernyataanResult->fetch_assoc()) {
    $pernyataanPerDimensi[$p['dim_id']][] = $p;
    $semuaPernyataan[$p['id']] = $p;
}

// ── Handle POST ───────────────────────────────────────────────
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nama & NIM diambil dari session (user yang login)
    $nama     = $user['nama'];
    $nim      = $user['nim'];
    $semester = trim($_POST['semester'] ?? '');
    $jawaban  = $_POST['jawaban']       ?? [];

    if (!$semester) $errors[] = 'Semester wajib dipilih.';

    foreach ($semuaPernyataan as $pid => $p) {
        if (!isset($jawaban[$pid]) || !in_array($jawaban[$pid], ['1','2','3','4','5'])) {
            $errors[] = 'Semua pernyataan kuesioner wajib dijawab.';
            break;
        }
    }

    if (empty($errors)) {

        // ================================================================
        // LOGIKA RULE-BASED SCORING — Langkah 2, 3, 4, 5
        // ================================================================

        // Langkah 2: Akumulasi skor mentah per peminatan
        $rawAI    = 0;
        $rawCyber = 0;

        // Langkah 3: Akumulasi skor maksimum teoritis (global)
        $maxAI    = 0;
        $maxCyber = 0;

        // Untuk breakdown per dimensi
        $bdRawAI    = [];   // skor mentah AI per dimensi
        $bdRawCyber = [];   // skor mentah Cyber per dimensi
        $bdMaxAI    = [];   // skor maks AI per dimensi
        $bdMaxCyber = [];   // skor maks Cyber per dimensi

        foreach ($jawaban as $pid => $nilai) {
            $nilai = (int)$nilai;
            if (!isset($semuaPernyataan[$pid])) continue;

            $p       = $semuaPernyataan[$pid];
            $dimNama = $p['nama_dimensi'];
            $bAI     = (float)$p['bobot_ai'];
            $bCyber  = (float)$p['bobot_cyber'];

            // Langkah 2: jawaban × bobot, diakumulasi
            $rawAI    += $nilai * $bAI;
            $rawCyber += $nilai * $bCyber;

            // Langkah 3: skor maksimum = 5 × bobot masing-masing peminatan
            // (penyebut normalisasi TERPISAH per peminatan)
            $maxAI    += 5 * $bAI;
            $maxCyber += 5 * $bCyber;

            // Breakdown per dimensi
            $bdRawAI[$dimNama]    = ($bdRawAI[$dimNama]    ?? 0) + ($nilai * $bAI);
            $bdRawCyber[$dimNama] = ($bdRawCyber[$dimNama] ?? 0) + ($nilai * $bCyber);
            $bdMaxAI[$dimNama]    = ($bdMaxAI[$dimNama]    ?? 0) + (5 * $bAI);
            $bdMaxCyber[$dimNama] = ($bdMaxCyber[$dimNama] ?? 0) + (5 * $bCyber);
        }

        // Langkah 4: Normalisasi ke 0–100
        // Skor Akhir (%) = (Σ Jawaban × Bobot) / (Σ 5 × Bobot) × 100
        $skorAI100    = $maxAI    > 0 ? round(($rawAI    / $maxAI)    * 100, 1) : 0;
        $skorCyber100 = $maxCyber > 0 ? round(($rawCyber / $maxCyber) * 100, 1) : 0;

        // Normalisasi breakdown per dimensi (terpisah per peminatan)
        $bdAI    = [];
        $bdCyber = [];
        foreach ($bdRawAI as $dim => $val) {
            $bdAI[$dim]    = $bdMaxAI[$dim]    > 0 ? round(($val                / $bdMaxAI[$dim])    * 100) : 0;
            $bdCyber[$dim] = $bdMaxCyber[$dim] > 0 ? round(($bdRawCyber[$dim]  / $bdMaxCyber[$dim]) * 100) : 0;
        }

        // Langkah 5: Tentukan rekomendasi
        // AI jika skor_ai > skor_cyber, sebaliknya CYBER
        $rekKode = $skorAI100 > $skorCyber100 ? 'AI' : 'CYBER';
        $rekRow  = $conn->query("SELECT id FROM peminatan WHERE kode = '$rekKode'")->fetch_assoc();

        // Simpan ke database
        $namaEsc     = $conn->real_escape_string($nama);
        $nimEsc      = $conn->real_escape_string($nim);
        $semesterEsc = $conn->real_escape_string($semester);
        $rekId       = (int)$rekRow['id'];
        $bdJson      = $conn->real_escape_string(json_encode(['ai' => $bdAI, 'cyber' => $bdCyber]));
        $jawJson     = $conn->real_escape_string(json_encode($jawaban));
        $userId      = (int)$user['id'];

        $conn->query("
            INSERT INTO hasil_rekomendasi
                (user_id, nama, nim, semester, peminatan_id, skor_ai, skor_cyber, skor_dimensi, jawaban, created_at)
            VALUES
                ($userId,'$namaEsc','$nimEsc','$semesterEsc',$rekId,
                 $skorAI100,$skorCyber100,'$bdJson','$jawJson',NOW())
        ");
        $newId = $conn->insert_id;

        header("Location: hasil.php?id=$newId");
        exit;
    }
}

require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto px-6 py-10">
    <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color:#6366f1">FORM KUESIONER</div>
    <h1 class="text-2xl font-bold text-gray-900 mb-1">Sistem Rekomendasi Peminatan</h1>
    <p class="text-sm text-gray-500 mb-7">Jawab setiap pernyataan dengan jujur untuk mendapatkan rekomendasi yang akurat.</p>

    <?php if (!empty($errors)): ?>
    <div class="alert-error mb-4 flex items-start gap-2">
        <i class="ti ti-alert-circle mt-0.5 flex-shrink-0"></i>
        <ul class="list-disc ml-3">
            <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- STEPPER -->
    <div class="flex items-center mb-8" id="stepper">
        <?php foreach (['Profil','Kuesioner','Konfirmasi'] as $i => $lbl): ?>
        <div class="flex flex-col items-center gap-1">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold
                        <?= $i===0 ? 'stepper-active' : 'stepper-idle' ?>"
                 id="sc<?= $i+1 ?>">
                <?= $i+1 ?>
            </div>
            <span class="text-xs font-medium <?= $i===0 ? 'text-gray-700' : 'text-gray-400' ?>"
                  id="sl<?= $i+1 ?>"><?= $lbl ?></span>
        </div>
        <?php if ($i < 2): ?>
        <div class="stepper-line mx-2" id="ln<?= $i+1 ?>"></div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <form action="rekomendasi.php" method="POST" id="form-rek">

        <!-- STEP 1: PROFIL -->
        <div id="step1">
            <div class="card p-6 mb-4">
                <h2 class="text-base font-bold text-gray-900 mb-1">Data Profil</h2>
                <p class="text-xs text-gray-500 mb-5">Data diambil otomatis dari akun kamu. Pilih semester untuk memulai.</p>
                <div class="grid grid-cols-3 gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-gray-700">Nama Lengkap</label>
                        <div class="border border-gray-100 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-600">
                            <?= htmlspecialchars($user['nama']) ?>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-gray-700">NIM</label>
                        <div class="border border-gray-100 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-600">
                            <?= htmlspecialchars($user['nim']) ?>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-gray-700">Semester <span class="text-red-500">*</span></label>
                        <select name="semester" id="semester"
                                class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-400">
                            <option value="">Pilih semester</option>
                            <?php foreach (['Semester 3','Semester 4','Semester 5','Semester 6'] as $s): ?>
                            <option value="<?= $s ?>" <?= (($_POST['semester'] ?? '') === $s) ? 'selected' : '' ?>>
                                <?= $s ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="goStep(2)"
                        class="btn-cyan font-medium text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2">
                    Lanjut ke Kuesioner <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- STEP 2: KUESIONER -->
        <div id="step2" class="hidden">
            <div class="card p-6 mb-4">
                <h2 class="text-base font-bold text-gray-900 mb-1">Kuesioner Preferensi</h2>
                <p class="text-xs text-gray-500 mb-5">
                    Pilih jawaban yang paling sesuai dengan dirimu.
                    (1 = Sangat Tidak Setuju &nbsp;·&nbsp; 5 = Sangat Setuju)
                </p>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th class="text-left text-xs text-gray-400 font-normal pb-3 pr-4" style="width:52%">Pernyataan</th>
                                <?php for ($n=1;$n<=5;$n++): ?>
                                <th class="text-center text-xs text-gray-400 font-normal pb-3 w-12"><?= $n ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dimensiArr as $dim):
                                $pid_list = $pernyataanPerDimensi[$dim['id']] ?? [];
                                if (empty($pid_list)) continue;
                            ?>
                            <tr>
                                <td colspan="6" class="pt-4 pb-1">
                                    <span class="dim-header"><?= htmlspecialchars($dim['nama']) ?></span>
                                </td>
                            </tr>
                            <?php foreach ($pid_list as $p): ?>
                            <tr class="border-t border-gray-50">
                                <td class="py-3 pr-4 text-sm text-gray-700 leading-snug">
                                    <?= htmlspecialchars($p['teks']) ?>
                                </td>
                                <?php for ($n=1;$n<=5;$n++): ?>
                                <td class="text-center py-3">
                                    <input type="radio"
                                           name="jawaban[<?= $p['id'] ?>]"
                                           value="<?= $n ?>"
                                           class="w-4 h-4 cursor-pointer"
                                           <?= (isset($_POST['jawaban'][$p['id']]) && $_POST['jawaban'][$p['id']] == $n) ? 'checked' : '' ?>>
                                </td>
                                <?php endfor; ?>
                            </tr>
                            <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex justify-between">
                <button type="button" onclick="goStep(1)"
                        class="bg-white border border-gray-200 text-gray-600 text-sm px-4 py-2.5 rounded-lg">
                    Kembali
                </button>
                <button type="button" onclick="validateAndNext()"
                        class="btn-cyan font-medium text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2">
                    Proses Rekomendasi <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- STEP 3: KONFIRMASI -->
        <div id="step3" class="hidden">
            <div class="card p-6 mb-4">
                <h2 class="text-base font-bold text-gray-900 mb-1">Konfirmasi Data</h2>
                <p class="text-xs text-gray-500 mb-5">Pastikan data dan jawaban kamu sudah benar sebelum diproses.</p>
                <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600 mb-3 space-y-1">
                    <div><span class="font-medium text-gray-800">Nama:</span> <?= htmlspecialchars($user['nama']) ?></div>
                    <div><span class="font-medium text-gray-800">NIM:</span> <?= htmlspecialchars($user['nim']) ?></div>
                    <div><span class="font-medium text-gray-800">Semester:</span> <span id="k-sem">—</span></div>
                </div>
                <p class="text-xs text-gray-500 flex items-center gap-1">
                    <i class="ti ti-check-circle text-green-500"></i>
                    Semua pernyataan kuesioner sudah dijawab.
                </p>
            </div>
            <div class="flex justify-between">
                <button type="button" onclick="goStep(2)"
                        class="bg-white border border-gray-200 text-gray-600 text-sm px-4 py-2.5 rounded-lg">
                    Kembali
                </button>
                <button type="submit"
                        class="font-medium text-sm px-5 py-2.5 rounded-lg inline-flex items-center gap-2 text-white"
                        style="background:#0f172a">
                    <i class="ti ti-send"></i> Kirim & Lihat Hasil
                </button>
            </div>
        </div>

    </form>
</div>

<script>
const totalPernyataan = <?= count($semuaPernyataan) ?>;

function goStep(n) {
    [1,2,3].forEach(i => {
        document.getElementById('step'+i).classList.toggle('hidden', i !== n);
        const sc = document.getElementById('sc'+i);
        sc.className = 'w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold '
            + (i < n ? 'stepper-done' : i === n ? 'stepper-active' : 'stepper-idle');
        document.getElementById('sl'+i).className =
            'text-xs font-medium ' + (i <= n ? 'text-gray-700' : 'text-gray-400');
        if (i < 3) {
            document.getElementById('ln'+i).className =
                'stepper-line mx-2 ' + (i < n ? 'stepper-line-done' : '');
        }
    });
    window.scrollTo({top: 0, behavior: 'smooth'});
}

function validateAndNext() {
    const semester = document.getElementById('semester').value;
    if (!semester) {
        alert('Mohon pilih semester terlebih dahulu.');
        goStep(1); return;
    }
    const names = new Set(
        [...document.querySelectorAll('input[type=radio]')].map(r => r.name)
    );
    for (let name of names) {
        if (!document.querySelector(`input[name="${name}"]:checked`)) {
            alert('Mohon jawab semua pernyataan kuesioner sebelum melanjutkan.');
            return;
        }
    }
    document.getElementById('k-sem').textContent = semester;
    goStep(3);
}
</script>

<?php require_once 'includes/footer.php'; ?>
