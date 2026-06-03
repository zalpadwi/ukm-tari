<?php
require_once 'auth.php';
require_once __DIR__ . '/../includes/db.php';

$msg = '';
$msgType = '';

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'mahasiswa'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $msg = 'Data berhasil dihapus.';
    $msgType = 'green';
}

// UPDATE STATUS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)$_POST['id'];
    $status = $_POST['status'];
    if (in_array($status, ['pending', 'diterima', 'ditolak'])) {
        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'mahasiswa'");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
        $msg = 'Status berhasil diperbarui.';
        $msgType = 'green';
    }
}

// CREATE MAHASISWA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $u = trim($_POST['new_username'] ?? '');
    $e = trim($_POST['new_email'] ?? '');
    $p = $_POST['new_password'] ?? '';
    $j = trim($_POST['new_jurusan'] ?? '');
    $f = trim($_POST['new_fakultas'] ?? '');
    $a = trim($_POST['new_alamat'] ?? '');
    $jk = $_POST['new_jk'] ?? '';

    if ($u && $e && $p && $j && $f && $a && in_array($jk, ['Laki-laki', 'Perempuan'])) {
        $hash = password_hash($p, PASSWORD_BCRYPT);
        $role = 'mahasiswa'; $status = 'pending';
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, jurusan, fakultas, alamat, jenis_kelamin, status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssss", $u, $e, $hash, $role, $j, $f, $a, $jk, $status);
        $stmt->execute() ? ($msg = 'Mahasiswa berhasil ditambahkan.') : ($msg = 'Gagal menambahkan data.');
        $msgType = $stmt->affected_rows > 0 ? 'green' : 'red';
        $stmt->close();
    } else {
        $msg = 'Semua field wajib diisi dengan benar.';
        $msgType = 'red';
    }
}

// Search & Filter
$search = trim($_GET['q'] ?? '');
$filterStatus = $_GET['status'] ?? '';
$where = "WHERE role='mahasiswa'";
$params = [];
$types = '';
if ($search) {
    $where .= " AND (username LIKE ? OR email LIKE ? OR jurusan LIKE ?)";
    $like = "%$search%";
    $params = [$like, $like, $like]; $types = 'sss';
}
if ($filterStatus) {
    $where .= " AND status = ?";
    $params[] = $filterStatus; $types .= 's';
}
$sql = "SELECT * FROM users $where ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$users = $stmt->get_result();
$stmt->close();

$statusColors = [
    'pending'  => 'bg-yellow-100 text-yellow-700',
    'diterima' => 'bg-green-100 text-green-700',
    'ditolak'  => 'bg-red-100 text-red-700',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User — Admin UKM Tari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #F1F8E9; }
        .font-display { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>
<!-- Admin Navbar -->
<nav style="background: #1B5E20;" class="shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="index.php" class="font-display font-bold text-white text-lg">UKM Tari</a>
            <span class="text-white/40 text-sm">/ Manajemen User</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-white/70 text-sm hidden sm:block">👤 <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="index.php" class="text-white/80 hover:text-white text-sm font-medium">Dashboard</a>
            <a href="logout.php" class="bg-white/10 hover:bg-white/20 text-white text-sm px-4 py-1.5 rounded-full transition">Keluar</a>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display font-bold text-2xl" style="color: #1B5E20;">Manajemen User</h1>
        <button onclick="document.getElementById('modalCreate').classList.remove('hidden')"
            class="text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow hover:-translate-y-0.5 transition" style="background: #1B5E20;">
            + Tambah Mahasiswa
        </button>
    </div>

    <?php if ($msg): ?>
    <div class="bg-<?= $msgType ?>-50 border border-<?= $msgType ?>-200 text-<?= $msgType ?>-700 rounded-xl px-5 py-3 mb-5 text-sm">
        <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari username, email, jurusan..."
            class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
        <select name="status" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-green-400">
            <option value="">Semua Status</option>
            <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="diterima" <?= $filterStatus === 'diterima' ? 'selected' : '' ?>>Diterima</option>
            <option value="ditolak" <?= $filterStatus === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
        </select>
        <button type="submit" class="text-white px-6 py-2.5 rounded-xl text-sm font-semibold" style="background: #1B5E20;">Cari</button>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-green-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr style="background: #F9FBF9;" class="text-xs uppercase text-gray-400 font-medium">
                    <th class="px-5 py-3 text-left">No</th>
                    <th class="px-5 py-3 text-left">Username</th>
                    <th class="px-5 py-3 text-left">Email</th>
                    <th class="px-5 py-3 text-left">Jurusan / Fakultas</th>
                    <th class="px-5 py-3 text-left">JK</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $i = 1; while ($u = $users->fetch_assoc()): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400"><?= $i++ ?></td>
                    <td class="px-5 py-3 font-medium text-gray-800"><?= htmlspecialchars($u['username']) ?></td>
                    <td class="px-5 py-3 text-gray-500"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="px-5 py-3 text-gray-500"><?= htmlspecialchars($u['jurusan']) ?> / <?= htmlspecialchars($u['fakultas']) ?></td>
                    <td class="px-5 py-3 text-gray-500"><?= htmlspecialchars($u['jenis_kelamin']) ?></td>
                    <td class="px-5 py-3">
                        <form method="POST" class="flex items-center gap-1">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <select name="status" class="border border-gray-200 rounded-lg px-2 py-1 text-xs bg-white focus:outline-none">
                                <option value="pending"  <?= $u['status'] === 'pending'  ? 'selected' : '' ?>>Pending</option>
                                <option value="diterima" <?= $u['status'] === 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                <option value="ditolak"  <?= $u['status'] === 'ditolak'  ? 'selected' : '' ?>>Ditolak</option>
                            </select>
                            <button type="submit" name="update_status" class="bg-green-100 text-green-700 px-2 py-1 rounded-lg text-xs hover:bg-green-200 transition">✓</button>
                        </form>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex gap-2">
                            <button onclick="openEdit(<?= htmlspecialchars(json_encode($u)) ?>)"
                                class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-xs hover:bg-blue-100 transition">Edit</button>
                            <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Yakin hapus data ini?')"
                                class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-xs hover:bg-red-100 transition">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Create -->
<div id="modalCreate" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-display font-bold text-xl" style="color: #1B5E20;">Tambah Mahasiswa</h2>
            <button onclick="document.getElementById('modalCreate').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" class="space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Username</label>
                    <input type="text" name="new_username" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="new_email" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Password</label>
                    <input type="password" name="new_password" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jenis Kelamin</label>
                    <select name="new_jk" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-green-400">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jurusan</label>
                    <input type="text" name="new_jurusan" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Fakultas</label>
                    <input type="text" name="new_fakultas" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                <textarea name="new_alamat" rows="2" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400 resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" name="create_user" class="flex-1 text-white py-3 rounded-xl font-semibold text-sm" style="background: #1B5E20;">Simpan</button>
                <button type="button" onclick="document.getElementById('modalCreate').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-display font-bold text-xl" style="color: #1B5E20;">Edit Data Mahasiswa</h2>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" action="update_user.php" class="space-y-4">
            <input type="hidden" name="id" id="edit_id">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Username</label>
                    <input type="text" name="username" id="edit_username" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" id="edit_jurusan" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Fakultas</label>
                    <input type="text" name="fakultas" id="edit_fakultas" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="edit_jk" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-green-400">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                <textarea name="alamat" id="edit_alamat" rows="2" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400 resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 text-white py-3 rounded-xl font-semibold text-sm" style="background: #1B5E20;">Simpan Perubahan</button>
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-semibold text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(u) {
    document.getElementById('edit_id').value = u.id;
    document.getElementById('edit_username').value = u.username;
    document.getElementById('edit_email').value = u.email;
    document.getElementById('edit_jurusan').value = u.jurusan;
    document.getElementById('edit_fakultas').value = u.fakultas;
    document.getElementById('edit_jk').value = u.jenis_kelamin;
    document.getElementById('edit_alamat').value = u.alamat;
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>
</body>
</html>
