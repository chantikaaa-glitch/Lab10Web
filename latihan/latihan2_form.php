<?php
require_once __DIR__ . '/../lab10_php_oop/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], "Cantika Fitri Hania Nasution", true);
$form->addField("email", "Email", "text", [], "", true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], "", true);
$form->addField("pass", "Password", "password", [], "", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], "P", true);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], "Islam", true);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
], ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Bekasi, Jawa Barat", true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Form Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; line-height: 1.6; }
        table { border-collapse: collapse; margin-top: 12px; }
        td { padding: 8px 10px; vertical-align: top; }
        .result-box { margin-top: 20px; padding: 14px; background: #f4f6f8; border: 1px solid #d0d7de; }
    </style>
</head>
<body>
    <h2>Form Input Mahasiswa (Latihan 2)</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <div class="result-box">
            <h3>Data Hasil Input (Escaped HTML):</h3>
            <ul>
                <li><strong>Nama:</strong> <?= htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Email:</strong> <?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Tanggal Lahir:</strong> <?= htmlspecialchars($_POST["tgl_lahir"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($_POST["jenis_kelamin"] ?? "-", ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Agama:</strong> <?= htmlspecialchars($_POST["agama"] ?? "-", ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Hobi:</strong>
                    <?php
                    $hobi = $_POST["hobi"] ?? [];
                    echo !empty($hobi) ? htmlspecialchars(implode(", ", (array)$hobi), ENT_QUOTES, "UTF-8") : "-";
                    ?>
                </li>
                <li><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($_POST["alamat"] ?? "", ENT_QUOTES, "UTF-8")) ?></li>
            </ul>
        </div>
    <?php endif; ?>
</body>
</html>
