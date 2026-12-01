# UmrahBISA

Website company profile UmrahBISA berbasis PHP dan MySQL. Proyek ini menyediakan informasi paket umrah, artikel, daftar agen, galeri, serta panel admin untuk mengelola paket dan artikel.

## Fitur

- Halaman beranda
- Informasi paket umrah dari database
- Artikel umrah dari database
- Halaman About, Galeri, dan Daftar Agen
- Pencarian global melalui navbar
- Panel admin untuk tambah, edit, dan hapus paket/artikel
- Upload gambar paket dan artikel
- Tampilan responsif dengan Bootstrap 5
- Tombol kontak WhatsApp

## Teknologi

- PHP 8+
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- Bootstrap 5
- MAMP untuk server lokal

## Struktur Folder

```text
FinalProject/
├── admin/                              # Area khusus administrator
│   ├── index.php                       # CRUD paket dan artikel
│   ├── login.php                       # Login atau pembuatan admin pertama
│   └── logout.php                      # Mengakhiri sesi admin
│
├── assets/                             # Aset bawaan website
│   └── img/
│       ├── LogoUmrahBisa.png           # Logo utama website
│       ├── favicon.png                 # Ikon tab browser
│       ├── hero-image.jpg              # Gambar hero beranda
│       └── ...                         # Gambar pendukung lainnya
│
├── css/                                # Seluruh stylesheet website
│   ├── base.css                        # Warna, font, navbar, footer, tombol, pencarian
│   ├── main.css                        # Style khusus halaman beranda
│   ├── about.css                       # Style khusus halaman About
│   ├── artikel.css                     # Style kartu dan detail artikel
│   ├── paket-umrah.css                 # Style halaman paket umrah
│   ├── galeri.css                      # Style grid galeri dan lightbox
│   ├── daftar-agen.css                 # Style halaman daftar agen
│   └── admin.css                       # Style khusus panel admin
│
├── js/                                 # JavaScript sisi browser
│   ├── app.js                          # Pencarian/filter daftar agen
│   └── galeri.js                       # Filter kategori dan lightbox galeri
│
├── pages/                              # Halaman publik selain beranda
│   ├── about.html                      # Profil perusahaan, legalitas, dan kontak
│   ├── artikel.php                     # Daftar artikel dari database
│   ├── artikel-detail.php              # Detail artikel berdasarkan ID
│   ├── paket-umrah.php                 # Daftar paket aktif dari database
│   ├── daftar-agen.html                # Daftar agen dan kontak WhatsApp
│   ├── galeri.html                     # Dokumentasi kegiatan umrah
│   └── search.php                      # Hasil pencarian global website
│
├── uploads/                            # File gambar hasil upload admin
│   ├── .htaccess                       # Mencegah eksekusi file PHP di uploads
│   └── [nama-file-acak].jpg|png|webp   # Gambar paket dan artikel
│
├── .gitignore                          # Daftar file/folder yang tidak di-push ke Git
├── config.php                          # Koneksi database dan fungsi PHP bersama
├── database-hosting.sql                # Struktur tabel dan data awal database
└── index.php                           # Beranda; paket dan artikel unggulan
```

## Menjalankan di Localhost dengan MAMP

### 1. Letakkan proyek di folder MAMP

Salin folder proyek ke:

```text
/Applications/MAMP/htdocs/FinalProject
```

Pastikan struktur foldernya seperti ini:

```text
/Applications/MAMP/htdocs/FinalProject/index.php
```

### 2. Jalankan MAMP

Buka aplikasi MAMP, lalu klik tombol **Start**. Pastikan Apache dan MySQL sudah berjalan.

### 3. Buat dan impor database

Buka phpMyAdmin:

```text
http://localhost:8888/phpMyAdmin/
```

Buat database baru dengan nama:

```text
umrahbisa_db
```

Pilih database tersebut, buka menu **Import**, lalu pilih file:

```text
database-hosting.sql
```

### 4. Atur koneksi database

Buka file `config.php`, lalu gunakan konfigurasi MAMP berikut:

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

> Port bawaan MAMP umumnya: web `8888` dan MySQL `8889`.

### 5. Buka website

Halaman utama:

```text
http://localhost:8888/FinalProject/
```

Panel admin:

```text
http://localhost:8888/FinalProject/admin/login.php
```

Saat pertama kali membuka halaman admin dan belum ada akun, buat akun admin pertama melalui halaman login.

## Fitur Pencarian

Kolom pencarian tersedia di navbar seluruh halaman publik.

Pencarian dapat menemukan:

- Paket umrah aktif
- Artikel yang telah diterbitkan
- Informasi About
- Daftar agen
- Galeri
- Beranda, FAQ, dan kontak

Halaman hasil pencarian berada di `pages/search.php`.

## Catatan Keamanan

- Jangan mengunggah `config.php` ke repository publik jika sudah berisi kredensial database produksi.
- Simpan `.htaccess` pada folder `uploads/` agar file PHP tidak dapat dijalankan dari folder upload.
- Ganti nomor WhatsApp pada `config.php` bila diperlukan.

## Author

Dibuat sebagai proyek website UmrahBISA.
