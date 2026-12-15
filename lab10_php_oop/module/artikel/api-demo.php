<h2>Demo REST API & Fetch Artikel</h2>

<form id="form-artikel">
    <div style="margin-bottom: 10px;">
        <label for="judul">Judul</label><br>
        <input type="text" id="judul" required style="width: 100%; max-width: 500px; padding: 6px;">
    </div>

    <div style="margin-bottom: 10px;">
        <label for="kategori">Kategori</label><br>
        <input type="text" id="kategori" value="Umum" style="width: 100%; max-width: 500px; padding: 6px;">
    </div>

    <div style="margin-bottom: 10px;">
        <label for="isi">Isi</label><br>
        <textarea id="isi" rows="4" required style="width: 100%; max-width: 500px; padding: 6px;"></textarea>
    </div>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-api" aria-live="polite" style="font-weight: bold; margin-top: 10px;"></p>

<hr>

<h3>Daftar Artikel dari API</h3>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>
