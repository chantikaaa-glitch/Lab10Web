<?php
$pesan = $_SESSION["flash_message"] ?? "";
unset($_SESSION["flash_message"]);

try {
    $db = new Database();
    $daftarArtikel = $db->getAllArtikel();
} catch (Throwable $e) {
    $daftarArtikel = [];
    $pesan = "Gagal memuat data: " . $e->getMessage();
}
?>

<h2>Daftar Artikel</h2>

<?php if ($pesan !== ""): ?>
    <div class="alert alert-success"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<a href="<?= htmlspecialchars($baseUrl . '/artikel/tambah', ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">+ Tambah Artikel</a>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 50px;">No</th>
            <th>Judul</th>
            <th style="width: 150px;">Kategori</th>
            <th>Isi Ringkas</th>
            <th style="width: 150px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($daftarArtikel)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">Belum ada data artikel.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($daftarArtikel as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($row["isi"], 0, 90, "..."), ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="<?= htmlspecialchars($baseUrl . '/artikel/ubah?id=' . (int)$row['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-warning">Ubah</a>
                        <a href="<?= htmlspecialchars($baseUrl . '/artikel/hapus?id=' . (int)$row['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
