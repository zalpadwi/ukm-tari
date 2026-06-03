<?php
require_once 'auth.php';
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = (int)($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $jurusan  = trim($_POST['jurusan'] ?? '');
    $fakultas = trim($_POST['fakultas'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $jk       = $_POST['jenis_kelamin'] ?? '';

    if ($id && $username && $email && $jurusan && $fakultas && $alamat && in_array($jk, ['Laki-laki', 'Perempuan'])) {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, jurusan=?, fakultas=?, alamat=?, jenis_kelamin=? WHERE id=? AND role='mahasiswa'");
        $stmt->bind_param("ssssssi", $username, $email, $jurusan, $fakultas, $alamat, $jk, $id);
        $stmt->execute();
        $stmt->close();
    }
}

header('Location: users.php?updated=1');
exit;
?>
