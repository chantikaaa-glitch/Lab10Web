<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$error = "";

try {
    $db = new Database();
    $artikel = $db->getArtikelById($id);
} catch (Throwable $e) {
    $artikel = null;
    $error = "Kesalahan koneksi database: " . $e->getMessage();
}

if (!$artikel) {
    echo '<div class="alert alert-danger">Data artikel tidak ditemukan.</div>';
    echo '<a href="' . htmlspecialchars($baseUrl . '/artikel/index', ENT_QUOTES, 'UTF-8') . '" class="btn">Kembali</a>';
    return;
}

$judul = $artikel["judul"];
$kategori = $artikel["kategori"];
$isi = $artikel["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "Umum");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {
        try {
            if ($db->updateArtikel($id, $judul, $kategori, $isi)) {
                $_SESSION["flash_message"] = "Artikel berhasil diperbarui.";
                header("Location: " . $baseUrl . "/artikel/index");
                exit;
            } else {
                $error = "Gagal memperbarui data artikel.";
            }
        } catch (Throwable $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

$form = new Form("", "Perbarui Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $judul, true);
$form->addField("kategori", "Kategori", "select", [
    "Pemrograman" => "Pemrograman",
    "Web Development" => "Web Development",
    "Database" => "Database",
    "Umum" => "Umum"
], $kategori, true);
$form->addField("isi", "Isi Artikel", "textarea", [], $isi, true);
?>

<h2>Ubah Artikel</h2>

<?php if ($error !== ""): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p style="margin-top: 14px;"><a href="<?= htmlspecialchars($baseUrl . '/artikel/index', ENT_QUOTES, 'UTF-8') ?>">&laquo; Kembali ke Daftar Artikel</a></p>
