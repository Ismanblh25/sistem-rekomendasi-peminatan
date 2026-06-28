<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Info Peminatan';

$peminatan    = $conn->query("SELECT * FROM peminatan ORDER BY id");
$mataKuliah   = [];
$prospekKarir = [];

$mkResult = $conn->query("SELECT * FROM mata_kuliah ORDER BY peminatan_id, id");
while ($row = $mkResult->fetch_assoc()) {
    $mataKuliah[$row['peminatan_id']][] = $row;
}

$pkResult = $conn->query("SELECT * FROM prospek_karir ORDER BY peminatan_id, id");
while ($row = $pkResult->fetch_assoc()) {
    $prospekKarir[$row['peminatan_id']][] = $row;
}

require_once 'includes/header.php';
?>

<div class="max-w-6xl mx-auto px-6 py-10">
    <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color:#6366f1">DETAIL KURIKULUM</div>
    <h1 class="text-2xl font-bold text-gray-900 mb-1">Informasi Peminatan</h1>
    <p class="text-sm text-gray-500 mb-6">Kenali lebih dalam mata kuliah dan topik yang akan kamu pelajari di setiap peminatan.</p>

    <!-- TAB BUTTONS -->
    <div class="flex gap-2 mb-6">
        <?php
        $peminatanArr = [];
        $peminatan->data_seek(0);
        while ($p = $peminatan->fetch_assoc()):
            $peminatanArr[] = $p;
            $icon = $p['kode'] === 'CYBER' ? 'ti-shield-lock' : 'ti-robot';
            $isFirst = count($peminatanArr) === 1;
        ?>
        <button onclick="switchTab('<?= $p['id'] ?>')"
                id="tab-btn-<?= $p['id'] ?>"
                class="tab-btn px-4 py-2 rounded-lg text-sm font-medium border transition flex items-center gap-2
                       <?= $isFirst ? 'tab-active' : 'tab-inactive' ?>">
            <i class="ti <?= $icon ?>"></i> <?= htmlspecialchars($p['nama']) ?>
        </button>
        <?php endwhile; ?>
    </div>

    <!-- TAB CONTENT -->
    <?php foreach ($peminatanArr as $idx => $p):
        $pid  = $p['id'];
        $icon = $p['kode'] === 'CYBER' ? 'ti-shield-lock' : 'ti-robot';
    ?>
    <div id="tab-<?= $pid ?>" <?= $idx > 0 ? 'class="hidden"' : '' ?>>
        <!-- Hero dark card -->
        <div class="rounded-xl p-5 mb-5 text-white" style="background:#0f172a">
            <div class="flex items-center gap-2 mb-2 text-base font-bold">
                <i class="ti <?= $icon ?>"></i>
                <?= htmlspecialchars($p['nama']) ?>
            </div>
            <p class="text-sm leading-relaxed" style="color:#94a3b8">
                <?= htmlspecialchars($p['deskripsi']) ?>
            </p>
        </div>

        <!-- Mata Kuliah Grid -->
        <div class="grid grid-cols-3 gap-4 mb-5">
            <?php foreach ($mataKuliah[$pid] ?? [] as $mk): ?>
            <div class="card p-4">
                <span class="text-2xl mb-3 block"><?= $mk['emoji'] ?></span>
                <div class="font-semibold text-gray-900 text-sm mb-1"><?= htmlspecialchars($mk['nama']) ?></div>
                <p class="text-xs text-gray-500 leading-relaxed"><?= htmlspecialchars($mk['deskripsi']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Prospek Karir -->
        <div class="bg-gray-50 rounded-xl p-4">
            <div class="text-xs font-bold tracking-widest uppercase mb-3" style="color:#6366f1">PROSPEK KARIR</div>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($prospekKarir[$pid] ?? [] as $pk): ?>
                <span class="chip text-xs px-3 py-1.5"><?= htmlspecialchars($pk['nama']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="mt-8 text-center">
        <a href="rekomendasi.php"
           class="btn-cyan font-semibold text-sm px-6 py-3 rounded-lg inline-flex items-center gap-2">
            <i class="ti ti-player-play"></i> Mulai Rekomendasi Sekarang
        </a>
    </div>
</div>

<script>
const tabIds = <?= json_encode(array_column($peminatanArr, 'id')) ?>;
function switchTab(id) {
    tabIds.forEach(pid => {
        document.getElementById('tab-'+pid).classList.toggle('hidden', String(pid) !== String(id));
        const btn = document.getElementById('tab-btn-'+pid);
        btn.classList.toggle('tab-active',   String(pid) === String(id));
        btn.classList.toggle('tab-inactive', String(pid) !== String(id));
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
