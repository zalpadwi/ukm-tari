<?php
$pageTitle = 'Pendaftaran Anggota — UKM Tari';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $jurusan  = trim($_POST['jurusan'] ?? '');
    $fakultas = trim($_POST['fakultas'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $jk       = $_POST['jenis_kelamin'] ?? '';

    // Validasi
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (strlen($username) < 3) $errors[] = 'Username minimal 3 karakter.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if (empty($jurusan))  $errors[] = 'Jurusan wajib diisi.';
    if (empty($fakultas)) $errors[] = 'Fakultas wajib diisi.';
    if (empty($alamat))   $errors[] = 'Alamat wajib diisi.';
    if (!in_array($jk, ['Laki-laki', 'Perempuan'])) $errors[] = 'Jenis kelamin tidak valid.';

    if (empty($errors)) {
        // Cek duplikat email/username
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email atau username sudah terdaftar.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $role = 'mahasiswa';
        $status = 'pending';
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, jurusan, fakultas, alamat, jenis_kelamin, status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssss", $username, $email, $hash, $role, $jurusan, $fakultas, $alamat, $jk, $status);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
        $stmt->close();
    }
}
?>

<!-- Page Hero -->
<section style="background: var(--green-primary);" class="py-14 text-center text-white">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="font-display font-bold text-4xl mb-3">Formulir <span class="text-yellow-200">Pendaftaran</span></h1>
        <p class="text-white/75">Isi data diri kamu dengan benar. Pendaftaran akan diverifikasi oleh admin.</p>
    </div>
</section>

<section style="background: var(--cream);" class="py-16">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 rounded-2xl p-8 text-center">
            <div class="text-5xl mb-4">✅</div>
            <h2 class="font-display font-bold text-2xl mb-2" style="color: var(--green-primary);">Pendaftaran Terkirim!</h2>
            <p class="text-gray-500">Data kamu telah kami terima dan sedang menunggu verifikasi admin. Kami akan menghubungi kamu segera.</p>
            <a href="/index.php" class="btn-primary inline-block mt-6 px-8 py-3 rounded-full font-semibold">Kembali ke Beranda</a>
        </div>

        <?php else: ?>

        <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            <p class="font-semibold text-red-700 text-sm mb-1">Terdapat kesalahan:</p>
            <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl shadow-sm border border-green-50 p-8">
            <form method="POST" action="">
                <h2 class="font-semibold text-lg mb-6" style="color: var(--green-primary);">Informasi Akun</h2>

                <div class="space-y-5 mb-8">
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="contoh@email.com"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                    </div>
                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="username_kamu"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                    </div>
                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                    </div>
                </div>

                <h2 class="font-semibold text-lg mb-6" style="color: var(--green-primary);">Data Diri</h2>
                <div class="space-y-5">
                    <!-- Jurusan & Fakultas -->
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Jurusan <span class="text-red-500">*</span></label>
                            <input type="text" name="jurusan" value="<?= htmlspecialchars($_POST['jurusan'] ?? '') ?>" placeholder="Sistem Informasi"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Fakultas <span class="text-red-500">*</span></label>
                            <input type="text" name="fakultas" value="<?= htmlspecialchars($_POST['fakultas'] ?? '') ?>" placeholder="Ilmu Komputer"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                        </div>
                    </div>
                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition bg-white">
                            <option value="">— Pilih —</option>
                            <option value="Laki-laki" <?= (($_POST['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= (($_POST['jenis_kelamin'] ?? '') === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <!-- Alamat -->
                    <div>
                        <label class="block text-sm font-medium mb-1.5" style="color: var(--text-primary);">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="3" placeholder="Jl. ... No. ..., Kota, Provinsi"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition resize-none"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full mt-8 py-4 rounded-xl font-semibold text-base shadow-md">
                    Kirim Pendaftaran →
                </button>
                <p class="text-center text-xs text-gray-400 mt-3">Pendaftaran akan diverifikasi oleh admin dalam 1–3 hari kerja.</p>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
