<?php
require_once __DIR__ . '/../lab10_php_oop/class/Database.php';

$pesan = "";

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tambah"])) {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");
        if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = $db->insertUser($nama, $email) ? "User berhasil ditambahkan." : "Gagal menambahkan user.";
        } else {
            $pesan = "Input nama atau email tidak valid.";
        }
    }

    if (isset($_GET["hapus"])) {
        $id = (int)$_GET["hapus"];
        $pesan = $db->deleteUser($id) ? "User berhasil dihapus." : "Gagal menghapus user.";
    }

    $users = $db->getAllUsers();
} catch (Throwable $e) {
    $pesan = "Error: " . $e->getMessage();
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 3 - Uji Class Database</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; max-width: 650px; margin-top: 14px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Pengujian Class Database (Latihan 3)</h2>
    <p>Status: <strong><?= htmlspecialchars($pesan ?: "Koneksi database berhasil.", ENT_QUOTES, "UTF-8") ?></strong></p>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit" name="tambah">Tambah User</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u["id"] ?></td>
                    <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><a href="?hapus=<?= (int)$u["id"] ?>" onclick="return confirm('Hapus user ini?')">Hapus</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
