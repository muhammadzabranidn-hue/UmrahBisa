<div align="center">

# 🕋 UmrahBISA - Web Company Profile & Management System

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-orange.svg)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

*Platform web company profile dan manajemen travel umrah yang dibangun dengan arsitektur modular, aman, dan responsif.*

</div>

---

## 📖 Daftar Isi
- [Tentang Proyek](#-tentang-proyek)
- [Arsitektur & Teknologi](#-arsitektur--teknologi)
- [Struktur Direktori](#-struktur-direktori)
- [Fitur Utama](#-fitur-utama)
- [Panduan Instalasi (Lokal)](#-panduan-instalasi-lokal)
- [Konfigurasi Database](#-konfigurasi-database)
- [Keamanan & Praktik Terbaik](#-keamanan--praktik-terbaik)
- [Troubleshooting](#-troubleshooting)
- [Kontributor](#-kontributor)

---

## 🚀 Tentang Proyek

**UmrahBISA** adalah solusi web komprehensif yang dirancang khusus untuk agen travel umrah. Sistem ini tidak hanya berfungsi sebagai *company profile* yang elegan bagi calon jemaah, tetapi juga dilengkapi dengan **Panel Admin** yang intuitif untuk mengelola konten dinamis seperti paket perjalanan, artikel edukasi, galeri dokumentasi, hingga informasi jaringan agen resmi secara *real-time*.

---

## 🛠 Arsitektur & Teknologi

Proyek ini dikembangkan menggunakan teknologi standar industri tanpa *framework* berat (Vanilla PHP dengan pendekatan OOP/Procedural bersih) untuk performa yang optimal dan ringan.

* **Backend:** PHP 8+ (PDO for secure database abstraction)
* **Database:** MySQL / MariaDB (charset `utf8mb4`)
* **Frontend Framework:** Bootstrap 5, HTML5, CSS3
* **Interactive Scripting:** Vanilla JavaScript (ES6+)
* **Local Server Environment:** MAMP / XAMPP / Laragon

---

## 📂 Struktur Direktori

```text
FinalProject/
├── admin/                              # Modul Administrator (Protected Area)
│   ├── index.php                       # Dashboard CRUD (Paket & Artikel)
│   ├── login.php                       # Autentikasi & Auto-Bootstrap Admin Pertama
│   └── logout.php                      # Sesi Penghancur / Logout
│
├── assets/                             # Sumber Daya Global (Images, Favicon)
│   └── img/
│       ├── LogoUmrahBisa.png
│       ├── hero-image.jpg
│       └── ...
│
├── css/                                # Modular Stylesheets
│   ├── base.css                        # Variabel Global, Navbar, Footer, Tombol
│   ├── main.css                        # Styling Beranda (Home)
│   ├── about.css                       # Styling Profil & Legalitas
│   ├── artikel.css                     # Styling Kartu & Halaman Detail Artikel
│   ├── paket-umrah.css                 # Styling Katalog Paket Umrah
│   ├── galeri.css                      # Grid & Lightbox Galeri
│   ├── daftar-agen.css                 # Direktori Agen & Kontak
│   └── admin.css                       # Styling Panel Admin Dashboard
│
├── js/                                 # Logika Sisi Klien (Frontend Scripts)
│   ├── app.js                          # Filter & Pencarian Daftar Agen
│   └── galeri.js                       # Filter Kategori & Lightbox Interaktif
│
├── pages/                              # Halaman Publik (Sub-direktori)
│   ├── about.html                      # Profil Perusahaan & Kontak
│   ├── artikel.php                     # Feed Artikel Dinamis
│   ├── artikel-detail.php              # Halaman Baca Artikel Berdasarkan ID
│   ├── paket-umrah.php                 # Katalog Paket Umrah Aktif
│   ├── daftar-agen.html                # Direktori Kontak Agen & Integrasi WhatsApp
│   ├── galeri.html                     # Dokumentasi Galeri Jemaah
│   └── search.php                      # Mesin Pencari Global Website
│
├── uploads/                            # Direktori Unggahan Media (Gambar Paket/Artikel)
│   └── .htaccess                       # Security Rule: Blokir Eksekusi Script PHP
│
├── .gitignore                          # Daftar pengecualian kontrol versi
├── config.php                          # Konfigurasi Koneksi PDO & Fungsi Global
├── database-hosting.sql                # Skema Database & Data Dummy Awal
└── index.php                           # Landing Page Utama (Highlight Paket & Artikel)
```

---

## 🌟 Fitur Utama

### 👤 Sisi Publik (Jemaah / Pengunjung)
* **Katalog Paket Umrah:** Menampilkan pilihan paket (Reguler/Plus) lengkap dengan fasilitas, harga, dan tombol aksi langsung ke WhatsApp.
* **Pusat Artikel & Edukasi:** Panduan manasik, tips perjalanan, dan berita seputar umrah.
* **Galeri Dokumentasi:** Foto kegiatan keberangkatan dan kepulangan jemaah dengan fitur filter kategori dan *lightbox*.
* **Direktori Agen Resmi:** Daftar agen di berbagai kota untuk memudahkan calon jemaah berkonsultasi secara langsung.
* **Pencarian Global (*Global Search*):** Mencari konten secara instan ke seluruh database (paket, artikel, halaman informasi, dan FAQ).

### 🛠 Sisi Administrator (Dashboard)
* **Manajemen Paket Umrah:** Tambah, edit, ubah status aktif/non-aktif, dan hapus paket beserta gambar.
* **Manajemen Artikel:** Publikasi artikel baru, sunting konten, dan hapus artikel usang.
* **Keamanan Akses:** Sistem login berbasis *password hashing* (`password_hash` & `password_verify`) untuk melindungi panel admin.

---

## ⚙️ Panduan Instalasi (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda menggunakan **MAMP**:

### 1. Kloning atau Salin Proyek
Pindahkan folder proyek Anda ke direktori *document root* MAMP:
```bash
# Contoh untuk macOS (MAMP)
cp -r FinalProject /Applications/MAMP/htdocs/FinalProject
```

### 2. Nyalakan Server Lokal
* Buka aplikasi **MAMP**.
* Klik tombol **Start Servers**. Pastikan indikator **Apache** dan **MySQL** menyala hijau.

### 3. Konfigurasi Database
1. Buka browser dan akses phpMyAdmin:
   `http://localhost:8888/phpMyAdmin/`
2. Buat database baru dengan nama:
   ```sql
   CREATE DATABASE umrahbisa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Pilih database `umrahbisa_db`, pilih tab **Import**, lalu unggah file `database-hosting.sql` yang ada di root direktori proyek.

### 4. Sesuaikan Konfigurasi Koneksi
Buka file `config.php` di root folder, pastikan kredensial database sesuai dengan server lokal Anda (port default MAMP: `8889` untuk MySQL):

```php
<?php
$pdo = new PDO(
    'mysql:host=localhost;port=8889;dbname=umrahbisa_db;charset=utf8mb4',
    'root',
    'root',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

const WA = '628159888154'; // Nomor WhatsApp Admin Utama
```

### 5. Jalankan Aplikasi
* Halaman Utama (Frontend): `http://localhost:8888/FinalProject/`
* Panel Admin (Backend): `http://localhost:8888/FinalProject/admin/login.php`
  *(Catatan: Jika belum ada akun admin di database, sistem akan mengarahkan Anda untuk membuat akun admin pertama saat pertama kali membuka halaman login).*

---

## 🔒 Keamanan & Praktik Terbaik

1. **Prepared Statements (PDO):** Seluruh query database menggunakan parameter binding untuk mencegah celah *SQL Injection*.
2. **Password Hashing:** Kata sandi admin disimpan menggunakan algoritma enkripsi modern (`Bcrypt` via PHP `password_hash`).
3. **Upload Sanitization & Restriction:** Folder `uploads/` dilengkapi file `.htaccess` khusus untuk mencegah peretas mengunggah dan mengeksekusi *webshell* berbasis PHP.
4. **Environment Separation:** Pastikan untuk tidak mengunggah file `config.php` asli yang berisi kredensial sensitif saat melakukan *deployment* ke server produksi (gunakan file `.env` atau *sample config*).

---

## 🐛 Troubleshooting

* **Error Koneksi Database (`SQLSTATE[HY000] [2002] Connection refused`)**: 
  Pastikan layanan MySQL di MAMP sudah aktif, dan perhatikan kembali nomor port database Anda (apakah `3306` atau port khusus MAMP `8889`).
* **Gambar Upload Gagal Ditampilkan**: 
  Pastikan folder `uploads/` memiliki izin (*permission*) tulis yang benar (`chmod 755` atau `777` di lingkungan server lokal jika diperlukan).

---

## 👨‍💻 Kontributor

Dikembangkan sebagai proyek profesional **UmrahBISA**. 

---
<div align="center">
  <sub>Dibuat dengan ❤️ untuk kemudahan perjalanan ibadah jemaah.</sub>
</div>
