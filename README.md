# Praktikum 12: Integrasi API dan Web Dinamis (Lab10Web)

## Identitas Mahasiswa
- **Nama**: Cantika Fitri Hania Nasution
- **NIM**: 312510093
- **Kelas**: I252A
- **Mata Kuliah**: Pemrograman Web
- **Institusi**: Universitas Pelita Bangsa

---

## 1. Deskripsi Project
Repository `Lab10Web` merupakan pengembangan lanjutan dari aplikasi PHP OOP modular (Praktikum 10–11) dengan penambahan REST API berbasis JSON serta konsumsi data secara asynchronous menggunakan Fetch API (AJAX)[cite: 8].

Project ini mencakup:
1. Penambahan method publik terenkapsulasi pada `class/Database.php` (`getAllArticles`, `insertArticle`, `updateArticle`, `deleteArticle`) menggunakan MySQLi Prepared Statement[cite: 9, 19].
2. Pembuatan endpoint REST API mandiri (`api/artikel.php`) dengan header `Content-Type: application/json; charset=utf-8` dan kode status HTTP yang sesuai (`200`, `201`, `400`, `401`, `404`, `405`, `500`)[cite: 9, 10, 11].
3. Proteksi sesi login (`$_SESSION['user']`) pada operasi tulis (`POST`, `PUT`, `DELETE`) dengan respons JSON `401 Unauthorized` ketika sesi belum aktif[cite: 10, 16].
4. Halaman demo `module/artikel/api-demo.php` (terdaftar pada whitelist route di `index.php`) dan skrip `assets/js/artikel-api.js` untuk memuat dan mengirim data tanpa *reload* halaman serta merender konten menggunakan `textContent` (anti-XSS)[cite: 12, 13, 14].

---

## 2. Kebutuhan Perangkat
- PHP 8.x (dengan ekstensi `mysqli` dan `session` aktif)
- Web Server Apache (XAMPP / Laragon) dengan `mod_rewrite` aktif
- MySQL / MariaDB
- Visual Studio Code & Web Browser

---

## 3. Struktur Folder
```text
Lab10Web/
├── api/
│   └── artikel.php                  # Endpoint REST API JSON mandiri (GET, POST, PUT, DELETE)
├── assets/
│   └── js/
│       └── artikel-api.js           # Skrip Fetch API client-side & pembaruan DOM
├── lab10_php_oop/                   # Aplikasi utama Framework Modular OOP
│   ├── .htaccess                    # Konfigurasi URL rewrite Apache
│   ├── config.php                   # Konfigurasi kredensial database
│   ├── index.php                    # Front controller & router whitelist
│   ├── class/
│   │   ├── Database.php             # Class library koneksi & method CRUD/API MySQLi
│   │   └── Form.php                 # Class library generator form dinamis
│   ├── module/
│   │   └── artikel/
│   │       ├── api-demo.php         # Halaman demo Fetch API & form tambah artikel
│   │       ├── index.php            # Halaman daftar artikel
│   │       ├── tambah.php           # Halaman tambah artikel
│   │       ├── ubah.php             # Halaman ubah artikel
│   │       └── hapus.php            # Proses hapus artikel
│   └── template/
│       ├── header.php               # Bagian atas layout
│       ├── sidebar.php              # Navigasi menu samping
│       └── footer.php               # Bagian bawah layout
├── latihan/                         # File latihan mandiri
├── database.sql                     # Script pembuatan database dan tabel
└── README.md                        # Dokumentasi repository & spesifikasi API
```[cite: 8, 9, 12, 13]

---

## 4. Instalasi dan Konfigurasi Database
1. Jalankan layanan Apache dan MySQL melalui XAMPP atau Laragon[cite: 18].
2. Buka phpMyAdmin atau terminal MySQL, lalu import atau jalankan isi file `database.sql` agar database dan tabel `artikel` tersedia sesuai konfigurasi pada `config.php`[cite: 17, 18].
3. Periksa file konfigurasi `config.php` dan sesuaikan kredensial database lokal jika diperlukan[cite: 18].
4. Tempatkan project di direktori web server lokal (`http://localhost/Lab10Web/`)[cite: 8, 18].

---

## 5. Spesifikasi Endpoint API & Route
Base URL Endpoint API: `http://localhost/Lab10Web/api/artikel.php`[cite: 18]

| Method & Endpoint / Route | Autentikasi | Request / Parameter | Respons Utama |
| :--- | :--- | :--- | :--- |
| `GET /Lab10Web/api/artikel.php` | Publik (tanpa login) | — | `200 OK`: `{"success":true,"data":[...]}` |
| `POST /Lab10Web/api/artikel.php` | Wajib login (`$_SESSION['user']`) | Header `Content-Type: application/json`, body `{"judul":"...","isi":"..."}` | `201 Created` (berhasil), `400 Bad Request` (input kosong), `401 Unauthorized` (belum login) |
| `PUT /Lab10Web/api/artikel.php?id={id}` | Wajib login (`$_SESSION['user']`) | Query `?id=...`, body JSON `{"judul":"...","isi":"..."}` | `200 OK` (berhasil diperbarui), `400` (ID/input tidak valid), `401` (belum login), `404` (tidak ditemukan) |
| `DELETE /Lab10Web/api/artikel.php?id={id}` | Wajib login (`$_SESSION['user']`) | Query `?id=...` | `200 OK` (berhasil dihapus), `400` (ID tidak valid), `401` (belum login), `404` (tidak ditemukan) |
| Method lain (misalnya `PATCH`) | — | — | `405 Method Not Allowed`: `{"success":false,"message":"Method tidak diizinkan"}` |
| `artikel/api-demo` | Halaman demo (aksi tulis butuh login) | `http://localhost/Lab10Web/lab10_php_oop/index.php/artikel/api-demo` | Antarmuka form & daftar artikel dinamis via Fetch API[cite: 10, 11, 12, 15, 18] |

---

## 6. Langkah Pengujian
1. **Uji GET JSON Murni**: Buka `http://localhost/Lab10Web/api/artikel.php` langsung di browser dan pastikan respons berupa JSON murni berstatus `200 OK` tanpa tag HTML template[cite: 15].
2. **Uji Tampilan Fetch GET**: Buka `http://localhost/Lab10Web/lab10_php_oop/index.php/artikel/api-demo` dan pastikan `loadArtikel()` merender daftar artikel ke DOM secara dinamis[cite: 15].
3. **Uji POST Tanpa Login (`401`)**: Dalam kondisi belum login, kirim form artikel dan cek di DevTools Network bahwa respons berstatus `401 Unauthorized` dengan pesan gagal login[cite: 10, 16].
4. **Uji Validasi Input Kosong (`400`)**: Dalam kondisi login, kirim judul/isi kosong atau spasi saja (`trim()`) dan pastikan muncul status `400 Bad Request` dengan pesan `Judul dan isi wajib diisi`[cite: 10, 16].
5. **Uji POST Berhasil (`201`) & Database**: Dalam kondisi login, kirim data artikel valid dan pastikan muncul status `201 Created`, daftar artikel di halaman terbarui otomatis, dan data masuk ke tabel `artikel` di phpMyAdmin[cite: 10, 17].
6. **Uji Pengayaan `PUT`, `DELETE`, dan `405`**: Jalankan pengujian `PUT ?id=...` (`200 OK`), `DELETE ?id=...` (`200 OK`), dan `PATCH` (`405 Method Not Allowed`) melalui Console/Network DevTools[cite: 2, 11, 18].

---

## 7. Jawaban Pertanyaan Pemahaman
1. **Perbedaan API dan REST API**: API adalah antarmuka komunikasi umum antarperangkat lunak, sedangkan REST API adalah gaya arsitektur API berbasis HTTP yang berorientasi pada *resource* (URI), bersifat *stateless*, dan memanfaatkan HTTP method standar[cite: 19].
2. **Fungsi endpoint**: URL spesifik (seperti `/Lab10Web/api/artikel.php`) yang menjadi titik masuk bagi *client* untuk mengirim request dan menerima response atas suatu *resource*[cite: 19].
3. **Perbedaan GET, POST, PUT/PATCH, dan DELETE**: `GET` mengambil data; `POST` membuat *resource* baru; `PUT` memperbarui/mengganti *resource* sedangkan `PATCH` memperbarui sebagian atribut *resource*; `DELETE` menghapus *resource*[cite: 19].
4. **Mengapa API sering menggunakan JSON**: Formatnya ringan, mudah dibaca manusia, didukung secara native oleh JavaScript, serta mudah diproses di backend (seperti `json_encode()` dan `json_decode()` di PHP)[cite: 19].
5. **Perbedaan request body JSON dengan form-urlencoded**: `form-urlencoded` mengirim pasangan `key=value` terpisahkan `&` (terbaca lewat `$_POST`), sedangkan JSON mengirim struktur objek dengan header `Content-Type: application/json` (dibaca dari `php://input` lalu di-decode)[cite: 19].
6. **Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch**: `fetch()` tidak otomatis melempar error pada status HTTP `4xx`/`5xx`, sehingga `response.ok` (status `200–299`) diperlukan untuk menangani status gagal dari server[cite: 19].
7. **Fungsi `JSON.stringify()` dan `response.json()`**: `JSON.stringify()` mengonversi objek JS menjadi string JSON untuk dikirim pada request body, sedangkan `response.json()` mem-parsing isi response JSON menjadi objek JS[cite: 19].
8. **Mengapa POST harus divalidasi di server**: Validasi di sisi *client* mudah dilewati (DevTools, curl, Postman), sehingga validasi di server diperlukan untuk menjaga integritas data dan keamanan sistem[cite: 19].
9. **Mengapa API berbasis session cookie perlu mempertimbangkan CSRF**: Browser otomatis menyertakan cookie sesi pada permintaan lintas situs, sehingga perlu perlindungan (seperti CSRF token atau konfigurasi cookie yang sesuai) agar aksi tulis tidak dipalsukan situs pihak ketiga[cite: 19].
10. **Perbedaan status 401, 403, 404, dan 500**: `401 Unauthorized` berarti belum terautentikasi (belum login); `403 Forbidden` berarti sudah terautentikasi tetapi tidak punya hak akses; `404 Not Found` berarti *resource* atau endpoint tidak ditemukan; `500 Internal Server Error` berarti terjadi kesalahan tak terduga di server[cite: 19].

---

## 8. Kendala dan Solusi
- **Kendala**: Respons JSON bercampur dengan tag HTML header/footer template sehingga `response.json()` gagal mem-parsing data
  - **Solusi**: Menempatkan `api/artikel.php` sebagai endpoint mandiri di luar template HTML dan menetapkan `header('Content-Type: application/json; charset=utf-8')`
- **Kendala**: Akses langsung ke properti koneksi pada class `Database` memicu error visibilitas
  - **Solusi**: Menambahkan method publik terenkapsulasi (`getAllArticles`, `insertArticle`, `updateArticle`, `deleteArticle`) di dalam `class/Database.php`
- **Kendala**: Redirect halaman login (`header('Location: ...')`) mengganggu pemanggilan endpoint API saat belum login
  - **Solusi**: Mengembalikan status HTTP `401` beserta payload JSON agar Fetch API dapat menangani error secara terstruktur[cite: 19]