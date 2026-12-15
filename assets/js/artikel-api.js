async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    if (!container) return;

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/Lab10Web/api/artikel.php');
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const kategori = document.createElement('small');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            kategori.textContent = artikel.kategori ? `Kategori: ${artikel.kategori}` : '';
            isi.textContent = artikel.isi;

            item.append(judul);
            if (artikel.kategori) {
                item.append(kategori);
            }
            item.append(isi);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const kategoriEl = document.getElementById('kategori');
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            kategori: kategoriEl ? kategoriEl.value.trim() : 'Umum',
            isi: document.getElementById('isi').value.trim()
        };

        const pesan = document.getElementById('pesan-api');
        pesan.textContent = 'Mengirim data...';

        try {
            const response = await fetch('/Lab10Web/api/artikel.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });
});
