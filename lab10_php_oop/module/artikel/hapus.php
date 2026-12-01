<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id > 0) {
    try {
        $db = new Database();
        if ($db->deleteArtikel($id)) {
            $_SESSION["flash_message"] = "Artikel berhasil dihapus.";
        } else {
            $_SESSION["flash_message"] = "Gagal menghapus artikel.";
        }
    } catch (Throwable $e) {
        $_SESSION["flash_message"] = "Terjadi kesalahan: " . $e->getMessage();
    }
}

header("Location: " . $baseUrl . "/artikel/index");
exit;
?>
