<?php
// ============================================================
// admin/users.php — Kelola User / Mahasiswa
// ============================================================
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin();
$pageTitle = 'Kelola User';

// ── Aksi POST ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    // Toggle aktif / nonaktif
    if ($aksi === 'toggle_aktif') {
        $uid = (int)$_POST['uid'];
        // Jangan nonaktifkan diri sendiri
        if ($uid !== (int)currentUser()['id']) {
            $conn->query("UPDATE users SET aktif = !aktif WHERE id=$uid");
            $_SESSION['success'] = 'Status user berhasil diubah.';
        }
    }

    // Reset password
    if ($aksi === 'reset_password') {
        $uid     = (int)$_POST['uid'];
        $newPass = trim($_POST['new_password'] ?? '');
        if ($newPass && strlen($newPass) >= 6) {
            $hash = password_hash($newPass, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param('si', $hash, $uid);
            $stmt->execute();
            $_SESSION['success'] = 'Password berhasil direset.';
        } else {
            $_SESSION['error'] = 'Password minimal 6 karakter.';
        }
    }

    // Hapus user
    if ($aksi === 'hapus') {
        $uid = (int)$_POST['uid'];
        if ($uid !== (int)currentUser()['id']) {
            $conn->query("DELETE FROM users WHERE id=$uid");
            $_SESSION['success'] = 'User berhasil dihapus.';
        }
    }

    // Tambah user baru oleh admin
    if ($aksi === 'tambah') {
        $nama     = trim($_POST['nama']     ?? '');
        $nim      = trim($_POST['nim']      ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = in_array($_POST['role'] ?? '', ['user','admin']) ? $_POST['role'] : 'user';

        if ($nama && $nim && strlen($password) >= 6) {
            $check = $conn->prepare("SELECT id FROM users WHERE nim=?");
            $check->bind_param('s', $nim);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $_SESSION['error'] = 'NIM sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("INSERT INTO users (nama, nim, email, password, role) VALUES (?,?,?,?,?)");
                $stmt->bind_param('sssss', $nama, $nim, $email, $hash, $role);
                $stmt->execute();
                $_SESSION['success'] = "Akun {$nama} berhasil ditambahkan.";
            }
        } else {
            $_SESSION['error'] = 'Nama, NIM, dan password (min. 6 karakter) wajib diisi.';
        }
    }

    header('Location: users.php');
    exit;
}

// ── Ambil daftar user ─────────────────────────────────────
$search = trim($_GET['q'] ?? '');
if ($search) {
    $s = $conn->real_escape_string($search);
    $users = $conn->query("
        SELECT u.*, COUNT(hr.id) AS total_rek
        FROM users u
        LEFT JOIN hasil_rekomendasi hr ON u.id = hr.user_id
        WHERE u.nama LIKE '%$s%' OR u.nim LIKE '%$s%'
        GROUP BY u.id ORDER BY u.created_at DESC
    ");
} else {
    $users = $conn->query("
        SELECT u.*, COUNT(hr.id) AS total_rek
        FROM users u
        LEFT JOIN hasil_rekomendasi hr ON u.id = hr.user_id
        GROUP BY u.id ORDER BY u.created_at DESC
    ");
}

require_once '../includes/header_admin.php';
?>

<div class="max-w-6xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color:#f59e0b">ADMINISTRATOR</div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola User</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar seluruh akun yang terdaftar di sistem.</p>
        </div>
        <a href="index.php" class="text-xs border border-gray-200 px-3 py-1.5 rounded-lg bg-white text-gray-600 hover:bg-gray-50">
            <i class="ti ti-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <!-- Form Tambah User -->
    <div class="card p-5 mb-6">
        <div class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
            <i class="ti ti-user-plus text-indigo-500"></i> Tambah Akun Baru
        </div>
        <form method="POST" class="grid grid-cols-6 gap-3 items-end">
            <input type="hidden" name="aksi" value="tambah">
            <div class="col-span-2">
                <label class="text-xs font-semibold text-gray-600 block mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" placeholder="Nama lengkap"
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm w-full focus:outline-none focus:border-indigo-400">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600 block mb-1">NIM *</label>
                <input type="text" name="nim" placeholder="NIM"
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm w-full focus:outline-none focus:border-indigo-400">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600 block mb-1">Password *</label>
                <input type="text" name="password" placeholder="Min. 6 karakter"
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm w-full focus:outline-none focus:border-indigo-400">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600 block mb-1">Role</label>
                <select name="role" class="border border-gray-200 rounded-lg px-3 py-2 text-sm w-full focus:outline-none">
                    <option value="user">Mahasiswa</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <button type="submit"
                        class="btn-cyan w-full font-medium text-sm py-2 rounded-lg flex items-center justify-center gap-1">
                    <i class="ti ti-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>

    <!-- Search & Tabel User -->
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
            <form method="GET" class="flex gap-2 flex-1">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
                       placeholder="Cari nama atau NIM..."
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm flex-1 focus:outline-none focus:border-indigo-400">
                <button type="submit" class="btn-cyan text-sm px-4 py-2 rounded-lg">Cari</button>
                <?php if ($search): ?>
                <a href="users.php" class="border border-gray-200 text-sm px-4 py-2 rounded-lg bg-white text-gray-600 hover:bg-gray-50">Reset</a>
                <?php endif; ?>
            </form>
            <div class="text-xs text-gray-400"><?= $users->num_rows ?> akun ditemukan</div>
        </div>

        <?php if ($users->num_rows === 0): ?>
        <div class="p-10 text-center text-gray-400 text-sm">Tidak ada user ditemukan.</div>
        <?php else: ?>
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Nama / NIM</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Role</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Rekomendasi</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Status</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Terdaftar</th>
                    <th class="text-left text-xs text-gray-400 font-medium px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $me = (int)currentUser()['id']; while ($u = $users->fetch_assoc()): ?>
            <tr class="border-t border-gray-50 hover:bg-gray-50 transition" id="row-<?= $u['id'] ?>">
                <td class="px-5 py-3">
                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($u['nama']) ?></div>
                    <div class="text-xs text-gray-400"><?= htmlspecialchars($u['nim']) ?></div>
                </td>
                <td class="px-5 py-3">
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 <?= $u['role']==='admin' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' ?>">
                        <?= $u['role']==='admin' ? 'Admin' : 'Mahasiswa' ?>
                    </span>
                </td>
                <td class="px-5 py-3 text-sm text-gray-600"><?= $u['total_rek'] ?> kali</td>
                <td class="px-5 py-3">
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 <?= $u['aktif'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' ?>">
                        <?= $u['aktif'] ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                </td>
                <td class="px-5 py-3 text-xs text-gray-400"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <?php if ($u['id'] !== $me): ?>
                        <!-- Toggle aktif -->
                        <form method="POST">
                            <input type="hidden" name="aksi" value="toggle_aktif">
                            <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                            <button type="submit"
                                    class="text-xs border px-2 py-1 rounded-lg
                                           <?= $u['aktif'] ? 'border-red-100 text-red-500 hover:bg-red-50' : 'border-green-100 text-green-600 hover:bg-green-50' ?>">
                                <?= $u['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </button>
                        </form>
                        <!-- Reset password -->
                        <button onclick="showResetForm(<?= $u['id'] ?>)"
                                class="text-xs border border-gray-200 px-2 py-1 rounded-lg text-gray-600 hover:bg-gray-50">
                            Reset PW
                        </button>
                        <!-- Hapus -->
                        <form method="POST" onsubmit="return confirm('Hapus user <?= htmlspecialchars($u['nama']) ?>? Semua riwayatnya akan terputus.')">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                            <button type="submit"
                                    class="text-xs border border-red-100 px-2 py-1 rounded-lg text-red-400 hover:bg-red-50">
                                <i class="ti ti-trash"></i>
                            </button>
                        </form>
                        <?php else: ?>
                        <span class="text-xs text-gray-300">Akun Anda</span>
                        <?php endif; ?>
                    </div>
                    <!-- Inline reset password form -->
                    <div id="reset-<?= $u['id'] ?>" class="hidden mt-2">
                        <form method="POST" class="flex gap-2">
                            <input type="hidden" name="aksi" value="reset_password">
                            <input type="hidden" name="uid" value="<?= $u['id'] ?>">
                            <input type="text" name="new_password" placeholder="Password baru"
                                   class="border border-gray-200 rounded-lg px-2 py-1 text-xs focus:outline-none focus:border-indigo-400 w-32">
                            <button type="submit" class="btn-cyan text-xs px-2 py-1 rounded-lg">Simpan</button>
                            <button type="button" onclick="showResetForm(<?= $u['id'] ?>)"
                                    class="text-xs text-gray-400 hover:text-gray-600">Batal</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
function showResetForm(uid) {
    const el = document.getElementById('reset-' + uid);
    el.classList.toggle('hidden');
}
</script>

<?php require_once '../includes/footer.php'; ?>
