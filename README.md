<div align="center">

# 🕋 UmrahBISA

**Web Company Profile & Content Management System**  
*Dikembangkan untuk PT. Alzam Mandiri Wisata*

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL / MariaDB](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)

</div>

---

## 📖 Daftar Isi
- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Stack Teknologi](#-stack-teknologi)
- [Struktur Direktori](#-struktur-direktori)
- [Panduan Instalasi Lokal (MAMP)](#-panduan-instalasi-lokal-mamp)
- [Pencarian Global](#-pencarian-global)
- [Keamanan & Deployment](#-keamanan--deployment)
- [Troubleshooting](#-troubleshooting)

---

## 🚀 Tentang Proyek

**UmrahBISA** adalah solusi web komprehensif untuk agen travel umrah yang menyajikan informasi lengkap seputar paket umrah, program Haji Khusus, artikel edukasi, galeri kegiatan, hingga direktori agen resmi. Dilengkapi dengan **Panel Admin** berbasis PHP dan MySQL yang intuitif, platform ini memungkinkan pengelolaan konten digital (paket, artikel, dan galeri) secara dinamis, cepat, dan efisien.

---

## 🌟 Fitur Utama

### 👤 Sisi Publik (Pengunjung & Jemaah)
* **Beranda Interaktif:** Menampilkan highlight paket unggulan dan artikel terbaru.
* **Katalog Paket Umrah:** Informasi detail paket umrah aktif langsung dari database.
* **Program Haji Khusus:** Halaman khusus berisi informasi program, fasilitas, persyaratan, dan pilihan paket.
* **Pusat Artikel & Edukasi:** Artikel informatif dengan halaman baca detail berdasarkan ID.
* **Galeri Dokumentasi:** Dokumentasi kegiatan lengkap dengan fitur *lightbox* (didukung *fallback* data statis).
* **Direktori Agen Resmi:** Daftar lengkap agen beserta integrasi tombol kontak WhatsApp.
* **Pencarian Global (*Global Search*):** Mesin pencari di *navbar* untuk menemukan paket aktif, artikel terbit, dan konten halaman publik secara instan.
* **Desain Responsif:** Tampilan optimal di berbagai perangkat menggunakan Bootstrap 5 dan *custom CSS*.

### 🛠 Sisi Administrator (Dashboard)
* **Autentikasi Aman:** Sistem login dengan *password hashing* dan pembuatan akun admin pertama secara otomatis saat basis data kosong.
* **Manajemen Konten (CRUD):** Kelola paket umrah, artikel, dan galeri dengan mudah.
* **Manajemen Status:** Atur status publikasi (paket: `aktif`/`draft`, artikel: `terbit`/`draft`).
* **Unggah Media Aman:** Mendukung format JPG, PNG, atau WebP hingga 2 MB.
* **Proteksi Keamanan:** Dilengkapi pencegahan CSRF untuk setiap aksi perubahan data.

---

## 🛠 Stack Teknologi

* **Backend:** PHP 8+ dengan PDO (PHP Data Objects)
* **Database:** MySQL / MariaDB
* **Frontend:** HTML5, CSS3, Vanilla JavaScript, Bootstrap 5.3 (via CDN)
* **Typography:** Google Fonts (Plus Jakarta Sans)
* **Local Server:** MAMP / XAMPP / Laragon

---

## 📂 Struktur Direktori

```text
FinalProject/
├── admin/                               # Panel Administrasi (Protected)
│   ├── index.php                        # Dashboard CRUD (Paket, Artikel, Galeri)
│   ├── login.php                        # Autentikasi & Bootstrap Admin Pertama
│   └── logout.php                       # Penghancur Sesi / Logout
│
├── assets/
│   ├── bootstrap/                       # Salinan aset Bootstrap lokal
│   └── img/
│       ├── LogoUmrahBisa.png            # Logo utama
│       ├── favicon.png                  # Ikon tab browser
│       └── hero-image.jpg               # Gambar utama beranda
│
├── css/                                 # Modular Stylesheets
│   ├── base.css                         # Gaya global, navbar, tombol, pencarian
│   ├── main.css                         # Beranda
│   ├── about.css                        # Halaman Tentang Perusahaan
│   ├── artikel.css                      # Halaman Artikel & Detail
│   ├── paket-umrah.css                  # Katalog Paket Umrah
│   ├── haji-khusus.css                  # Halaman Haji Khusus
│   ├── galeri.css                       # Galeri & Lightbox
│   ├── daftar-agen.css                  # Direktori Agen
│   └── admin.css                        # Panel Admin
│
├── js/                                  # Client-side Scripts
│   ├── app.js                           # Filter & Pencarian Agen
│   └── galeri.js                        # Filter Kategori & Lightbox Galeri
│
├── pages/                               # Halaman Publik
│   ├── about.html                       # Profil, Legalitas, & Kontak
│   ├── paket-umrah.php                  # Paket Umrah Aktif
│   ├── haji-khusus.html                 # Informasi Haji Khusus
│   ├── artikel.php                      # Daftar Artikel Terbit
│   ├── artikel-detail.php               # Detail Artikel
│   ├── galeri.php                       # Galeri (Database/Fallback)
│   ├── daftar-agen.html                 # Direktori Agen
│   └── search.php                       # Hasil Pencarian Global
│
├── uploads/                             # Direktori Media Upload
│   └── .htaccess                        # Pencegahan Eksekusi PHP di Folder Upload
│
├── .gitignore                           # Konfigurasi pengecualian Git
├── config.php                           # Konfigurasi Koneksi PDO & Fungsi Global
├── database-hosting.sql                 # Skema Database & Data Awal
└── index.php                            # Beranda Utama

```

---

## ⚙️ Panduan Instalasi Lokal (MAMP)

### 1. Salin Proyek

Pindahkan folder `FinalProject` ke direktori *document root* MAMP Anda:

```text
/Applications/MAMP/htdocs/FinalProject

```

Pastikan file beranda utama berada di:

```text
/Applications/MAMP/htdocs/FinalProject/index.php

```

### 2. Nyalakan Server

Buka aplikasi **MAMP**, lalu klik **Start Servers** (pastikan Apache dan MySQL berjalan).

### 3. Konfigurasi Database

1. Akses **phpMyAdmin** melalui browser:
`http://localhost:8888/phpMyAdmin/`
2. Buat database baru dengan nama: `umrahbisa_db`
3. Pilih database tersebut, buka tab **Import**, lalu unggah file `database-hosting.sql`.

### 4. Buat Tabel Galeri Tambahan

Jalankan query SQL berikut di phpMyAdmin untuk memastikan tabel galeri tersedia:

```sql
CREATE TABLE IF NOT EXISTS galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  gambar VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

```

### 5. Atur Koneksi Database

Sesuaikan konfigurasi pada berkas `config.php` dengan pengaturan standar MAMP Anda:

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

const WA = '628159888154';

```

*(Catatan: Port default MAMP adalah `8888` untuk web dan `8889` untuk MySQL).*

### 6. Akses Aplikasi

| Akses | URL |
| --- | --- |
| **Website Publik** | `http://localhost:8888/FinalProject/` |
| **Panel Admin** | `http://localhost:8888/FinalProject/admin/login.php` |

---

## 🔍 Pencarian Global

Pencarian global terintegrasi pada *navbar* seluruh halaman publik dengan mencakup:

* Paket umrah berstatus `aktif`
* Artikel berstatus `terbit`
* Konten teks pada halaman About, Haji Khusus, Daftar Agen, Galeri, Beranda, FAQ, dan Kontak.

---

## 🔒 Keamanan & Deployment

* **Kredensial Sensitif:** Jangan pernah mengunggah berkas `config.php` yang berisi informasi produksi ke repository publik.
* **Izin Direktori:** Pastikan direktori `uploads/` memiliki hak akses tulis (*write permission*) bagi server, dengan tetap mempertahankan berkas `.htaccess` di dalamnya.
* **Konfigurasi Produksi:** Ganti *placeholder* sandi database sesuai dengan lingkungan server hosting Anda.
* **Koneksi Internet:** Karena beberapa aset grafis dan kerangka Bootstrap dimuat via CDN, pastikan server terhubung ke internet.

---

## 🐛 Troubleshooting

| Masalah | Solusi |
| --- | --- |
| **Error `Not Found` di MAMP** | Pastikan direktori file sudah tepat di `/Applications/MAMP/htdocs/FinalProject/index.php`. |
| **Gagal Koneksi Database** | Periksa kembali nama database, *username*, *password*, serta port MySQL (`8889` untuk MAMP). |
| **Error Tabel Galeri Tidak Ditemukan** | Jalankan perintah SQL `CREATE TABLE galeri` pada langkah instalasi nomor 4. |
| **Unggah Gambar Gagal** | Periksa izin tulis pada folder `uploads/` dan pastikan ukuran berkas tidak melebihi 2 MB. |

---

<div align="center">
  <sub>Dibuat dengan ❤️ untuk kemudahan perjalanan ibadah jemaah.</sub>
</div>
