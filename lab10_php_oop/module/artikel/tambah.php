<?php
$error = "";
$judul = "";
$kategori = "Pemrograman";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "Umum");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $kategori, $isi)) {
                $_SESSION["flash_message"] = "Artikel berhasil ditambahkan.";
                header("Location: " . $baseUrl . "/artikel/index");
                exit;
            } else {
                $error = "Gagal menyimpan artikel ke database.";
            }
        } catch (Throwable $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $judul, true);
$form->addField("kategori", "Kategori", "select", [
    "Pemrograman" => "Pemrograman",
    "Web Development" => "Web Development",
    "Database" => "Database",
    "Umum" => "Umum"
], $kategori, true);
$form->addField("isi", "Isi Artikel", "textarea", [], $isi, true);
?>

<h2>Tambah Artikel</h2>

<?php if ($error !== ""): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p style="margin-top: 14px;"><a href="<?= htmlspecialchars($baseUrl . '/artikel/index', ENT_QUOTES, 'UTF-8') ?>">&laquo; Kembali ke Daftar Artikel</a></p>
