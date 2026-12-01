-- Database Setup untuk Praktikum 10
-- Nama : Cantika Fitri Hania Nasution
-- NIM  : 312510093
-- Kelas: I252A

CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users untuk Latihan 3 & Integrasi Form-Database
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

INSERT INTO users (nama, email) VALUES
('Cantika Fitri Hania Nasution', 'cantika@example.com');

-- Tabel artikel untuk Tugas Integrasi Utama (Framework Modular CRUD)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(50) NOT NULL DEFAULT 'Umum',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, kategori, isi) VALUES
('Pengenalan PHP OOP', 'Pemrograman', 'Object-Oriented Programming (OOP) memudahkan pengelolaan kode dengan membagi program menjadi class dan object.'),
('Membangun Framework Modular', 'Web Development', 'Struktur modular memisahkan konfigurasi, class library, template tampilan, dan modul fitur agar lebih rapi.');
