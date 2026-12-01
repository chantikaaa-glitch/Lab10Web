# Praktikum 10: PHP OOP dan Framework Modular (Lab10Web)

## Identitas Mahasiswa
- **Nama**: Cantika Fitri Hania Nasution
- **NIM**: 312510093
- **Kelas**: I252A
- **Mata Kuliah**: Pemrograman Web
- **Institusi**: Universitas Pelita Bangsa

---

## 1. Deskripsi Project
Repository `Lab10Web` berisi implementasi Praktikum 10 Pemrograman Web mengenai Object-Oriented Programming (OOP) pada PHP serta pembangunan kerangka aplikasi web modular dengan arsitektur Front Controller dan URL Routing.

Project ini mencakup:
1. Implementasi dasar Class, Object, Constructor, Method, dan Visibility (`Mobil` dan `Mahasiswa`).
2. Pembuatan Class Library `Form` untuk menghasilkan elemen form HTML dinamis dengan perlindungan XSS (`htmlspecialchars`).
3. Pembuatan Class Library `Database` berbasis MySQLi dengan Prepared Statement untuk mencegah SQL Injection.
4. Aplikasi CRUD modular (`lab10_php_oop`) yang memisahkan konfigurasi, class library, template layout, modul fitur, dan aturan `.htaccess`.

---

## 2. Kebutuhan Perangkat
- PHP 8.x (dengan ekstensi `mysqli` aktif)
- Web Server Apache (XAMPP / Laragon) dengan `mod_rewrite` aktif, atau PHP Built-in Server
- MySQL / MariaDB
- Visual Studio Code & Web Browser

---

## 3. Struktur Folder
```text
Lab10Web/
├── database.sql                     # Script pembuatan database dan tabel
├── README.md                        # Dokumentasi laporan praktikum
├── latihan/                         # File latihan mandiri per tahapan modul
│   ├── mobil.php                    # Praktik dasar class Mobil
│   ├── latihan1_mahasiswa.php       # Latihan 1: Class Mahasiswa
│   ├── latihan2_form.php            # Latihan 2: Pengembangan Class Form
│   └── latihan3_database.php        # Latihan 3: Pengujian Class Database
└── lab10_php_oop/                   # Aplikasi utama Framework Modular CRUD
    ├── .htaccess                    # Konfigurasi URL rewrite Apache
    ├── config.php                   # Konfigurasi kredensial database
    ├── index.php                    # Front controller & router whitelist
    ├── class/
    │   ├── Database.php             # Class library koneksi & query MySQLi
    │   └── Form.php                 # Class library generator form dinamis
    ├── module/
    │   └── artikel/
    │       ├── index.php            # Halaman daftar artikel (Read)
    │       ├── tambah.php           # Halaman tambah artikel (Create)
    │       ├── ubah.php             # Halaman ubah artikel (Update)
    │       └── hapus.php            # Proses hapus artikel (Delete)
    └── template/
        ├── header.php               # Bagian atas layout dan CSS utama
        ├── sidebar.php              # Navigasi menu samping
        └── footer.php               # Bagian bawah layout
```

---

## 4. Instalasi dan Konfigurasi Database
1. Buka phpMyAdmin atau terminal MySQL, lalu import atau jalankan isi file `database.sql`.
2. Script tersebut akan membuat database `latihan_oop` beserta tabel `users` dan `artikel`.
3. Periksa file `lab10_php_oop/config.php` dan sesuaikan kredensial database lokal jika diperlukan:
   ```php
   $config = [
       "host" => "localhost",
       "username" => "root",
       "password" => "",
       "db_name" => "latihan_oop"
   ];
   ```
4. Salin folder `lab10_php_oop` ke dalam direktori `htdocs` (XAMPP) atau `www` (Laragon), atau jalankan melalui terminal VS Code.

---

## 5. Daftar Route Aplikasi Modular
Aplikasi menggunakan mekanisme whitelist routing pada `lab10_php_oop/index.php`:

| Route | File Modul | Keterangan |
| :--- | :--- | :--- |
| `/artikel/index` | `module/artikel/index.php` | Menampilkan seluruh data artikel |
| `/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel baru |
| `/artikel/ubah` | `module/artikel/ubah.php` | Form edit data artikel berdasarkan ID |
| `/artikel/hapus` | `module/artikel/hapus.php` | Menghapus data artikel berdasarkan ID |
| Route lain (misal `/admin/rahasia`) | `404 Handler` di `index.php` | Menampilkan status HTTP 404 Not Found |

---

## 6. Langkah Pengujian
### A. Menggunakan XAMPP / Laragon (Apache)
1. Pastikan service Apache dan MySQL berjalan.
2. Akses file latihan melalui browser:
   - `http://localhost/Lab10Web/latihan/mobil.php`
   - `http://localhost/Lab10Web/latihan/latihan1_mahasiswa.php`
   - `http://localhost/Lab10Web/latihan/latihan2_form.php`
   - `http://localhost/Lab10Web/latihan/latihan3_database.php`
3. Akses aplikasi modular utama (pastikan folder `lab10_php_oop` berada di `htdocs/lab10_php_oop`):
   - `http://localhost/lab10_php_oop/artikel/index`
   - `http://localhost/lab10_php_oop/artikel/tambah`
   - `http://localhost/lab10_php_oop/admin/rahasia` (pengujian halaman 404)

### B. Menggunakan PHP Built-in Server di Terminal VS Code
1. Buka folder `lab10_php_oop` di terminal VS Code:
   ```bash
   cd lab10_php_oop
   php -S localhost:8080 index.php
   ```
2. Buka browser dan akses `http://localhost:8080/artikel/index`.

---

## 7. Jawaban Pertanyaan Pemahaman
1. **Perbedaan class dan object**: Class adalah cetak biru (blueprint) yang mendefinisikan struktur data (property) dan perilaku (method), sedangkan object adalah instance nyata yang dibuat dari class tersebut menggunakan keyword `new`. Contoh: `Mobil` adalah class, sedangkan `$mobilA = new Mobil()` adalah object.
2. **Fungsi constructor**: `__construct()` adalah method khusus yang otomatis dijalankan saat sebuah object pertama kali diinstansiasi (`new`). Fungsinya untuk menginisialisasi nilai awal property atau menyiapkan koneksi.
3. **Perbedaan public, private, dan protected**: `public` dapat diakses dari mana saja (luar maupun dalam class); `private` hanya dapat diakses dari dalam class yang mendeklarasikannya; `protected` dapat diakses dari dalam class itu sendiri serta class turunannya (inheritance).
4. **Fungsi `$this`**: Merujuk pada instance object yang sedang aktif saat method dipanggil, digunakan untuk mengakses property atau method milik object tersebut.
5. **Mengapa class library tidak langsung menghasilkan halaman**: Karena file class library hanya berisi deklarasi cetak biru kode (class dan method) agar dapat dipakai ulang (reusable) oleh berbagai halaman aplikasi melalui `require_once`.
6. **Alur penggunaan class Form**: Muat file dengan `require_once`, buat object `new Form($action, $submit)`, tambahkan field melalui `addField()`, lalu panggil `displayForm()` untuk merender tag HTML `<form>`.
7. **Tanggung jawab class Database**: Mengelola koneksi ke server MySQL/MariaDB serta menyediakan method terstruktur untuk menjalankan query dan operasi CRUD secara aman.
8. **Mengapa konfigurasi dipisahkan dari class Database**: Agar kredensial database (host, username, password, nama database) mudah diubah sesuai lingkungan server tanpa memodifikasi logika kode di dalam class, serta meningkatkan keamanan.
9. **Perbedaan module dan template**: `module` berisi logika dan konten spesifik tiap fitur (seperti daftar, tambah, ubah artikel), sedangkan `template` berisi komponen antarmuka bersama yang membungkus halaman (header, sidebar, footer).
10. **Fungsi `index.php` sebagai front controller**: Menjadi satu-satunya titik masuk (entry point) permintaan aplikasi yang bertugas memuat class library, memproses URL routing, dan menyusun template serta modul yang sesuai.
11. **Cara `.htaccess` meneruskan URL ke `index.php`**: Dengan aturan `RewriteCond` (mengecek jika request bukan file atau direktori fisik) dan `RewriteRule ^(.*)$ index.php/$1 [QSA,L]`, Apache mengalihkan seluruh path URL ke `index.php` sebagai `PATH_INFO`.
12. **Mengapa router perlu whitelist route**: Untuk mencegah kerentanan Local File Inclusion (LFI) atau akses ke file sistem yang tidak sah apabila user memanipulasi URL secara langsung.
13. **Risiko SQL injection dan peran prepared statement**: SQL injection terjadi ketika input user digabungkan langsung ke string query sehingga dapat memanipulasi perintah SQL. Prepared statement memisahkan struktur perintah SQL dari data parameter (`?` dan `bind_param`), sehingga input selalu diperlakukan sebagai data literal, bukan kode SQL.
14. **Alur request browser hingga konten modul ditampilkan**: Browser mengirim request URL -> Apache memproses `.htaccess` dan meneruskan ke `index.php` -> `index.php` memuat class library dan mencocokkan route pada whitelist -> `header.php` dan `sidebar.php` dimuat -> file `module` dijalankan (menggunakan `Database` / `Form`) -> `footer.php` menutup halaman -> hasil HTML dikirim kembali ke browser.

---

## 8. Kendala dan Solusi
- **Kendala**: URL bersih seperti `/lab10_php_oop/artikel/index` menghasilkan error 404 dari server Apache.
  - **Solusi**: Mengaktifkan modul `mod_rewrite` pada konfigurasi Apache (`httpd.conf`), memastikan `AllowOverride All` aktif pada direktori docroot, dan menyesuaikan `RewriteBase /lab10_php_oop/` pada file `.htaccess`.
- **Kendala**: Error `Class "Database" not found` saat membuka halaman modul.
  - **Solusi**: Menggunakan `require_once __DIR__ . "/class/Database.php";` di `index.php` agar path file selalu akurat relatif terhadap lokasi front controller.
