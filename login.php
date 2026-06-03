<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ? AND role = 'admin'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($id, $hash);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $username;
            header('Location: index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
        $stmt->close();
    } else {
        $error = 'Semua field wajib diisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — UKM Tari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #F1F8E9; }
        .font-display { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-4" style="background: #1B5E20;">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h1 class="font-display font-bold text-3xl" style="color: #1B5E20;">Admin Panel</h1>
            <p class="text-gray-400 text-sm mt-1">UKM Tari — Himpunan Mahasiswa</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-green-100 p-8">
            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-5 text-red-600 text-sm"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium mb-1.5 text-gray-700">Username</label>
                        <input type="text" name="username" placeholder="admin" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5 text-gray-700">Password</label>
                        <input type="password" name="password" placeholder="••••••••" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition">
                    </div>
                </div>
                <button type="submit" class="w-full mt-6 py-3.5 rounded-xl font-semibold text-white shadow-md transition hover:-translate-y-0.5" style="background: #1B5E20;">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
        <p class="text-center mt-4 text-xs text-gray-400">
            <a href="/index.php" class="hover:text-green-700">← Kembali ke website</a>
        </p>
    </div>
</body>
</html>
