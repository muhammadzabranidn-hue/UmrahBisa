<?php
require __DIR__ . '/../config.php';
$foto = $pdo->query('SELECT judul, gambar FROM galeri ORDER BY id DESC')->fetchAll();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Galeri foto kegiatan dan keberangkatan jamaah Umrah BISA: ziarah, kajian, pelatihan tour leader, dan umrah plus.">
    <meta name="theme-color" content="#0b4f1f">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">

    <!-- Open Graph (pratinjau saat link dibagikan di WhatsApp/Facebook) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="UmrahBISA">
    <meta property="og:title" content="Galeri Umrah - UmrahBISA">
    <meta property="og:description" content="Galeri foto kegiatan dan keberangkatan jamaah Umrah BISA: ziarah, kajian, pelatihan tour leader, dan umrah plus.">
    <!-- Setelah website online, tambahkan gambar pratinjau dengan URL ABSOLUT:
    <meta property="og:image" content="https://DOMAIN-ANDA/assets/img/hero-image.jpg"> -->
    <title>Galeri Umrah - UmrahBISA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/galeri.css">

    <!-- Animasi muncul saat scroll (hanya desktop). Lihat css/reveal.css dan js/reveal.js -->
    <link rel="stylesheet" href="../css/reveal.css">
    <script>(function(w,h){if(!('IntersectionObserver'in w)||!w.matchMedia('(min-width:992px)').matches||w.matchMedia('(prefers-reduced-motion:reduce)').matches)return;h.classList.add('reveal-on');setTimeout(function(){if(!h.classList.contains('reveal-ready'))h.classList.remove('reveal-on')},3000)})(window,document.documentElement)</script>
    <script src="../js/reveal.js" defer></script>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a href="../" class="navbar-brand fw-bold fs-4">
            <img src="../assets/img/LogoUmrahBisa.png" alt="UmrahBISA - Semua BISA Umrah" id="logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false"
            aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-4">
                <li class="nav-item"><a class="nav-link" href="about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="paket-umrah">Paket Umrah</a></li>
                <li class="nav-item"><a class="nav-link" href="haji-khusus">Haji Khusus</a></li>
                <li class="nav-item"><a class="nav-link" href="artikel">Artikel</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar-agen">Daftar Agen</a></li>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="galeri">Galeri</a></li>
            </ul>

            <form class="site-search" action="search" method="get" role="search">
                <label class="visually-hidden" for="site-search">Cari di website</label>
                <input id="site-search" name="q" type="search" placeholder="Cari" required>
                <button type="submit">Cari</button>
            </form>

            <a href="https://wa.me/628159888154" class="btn btn-wa rounded-pill px-4" target="_blank" rel="noopener">
                Chat WhatsApp
            </a>
        </div>
    </div>
</nav>

<main>

<!-- ================= PAGE HEADER ================= -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb page-breadcrumb">
                <li class="breadcrumb-item"><a href="../">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Galeri</li>
            </ol>
        </nav>

        <div class="row align-items-end g-5">
            <div class="col-lg-7">
                <span class="section-label">Galeri Kegiatan</span>
                <h1 class="page-title">Galeri<br>Umrah BISA</h1>
                <p class="section-desc mb-0">
                    Alhamdulillah, Umrah BISA memberangkatkan 4-8 grup per bulan dengan ribuan
                    jamaah yang berangkat setiap tahun. Berikut potret perjalanan dan kegiatan kami.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-item">
                            <strong>4-8</strong>
                            <span>Grup berangkat per bulan</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item">
                            <strong>Ribuan</strong>
                            <span>Jamaah berangkat per tahun</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= GALERI ================= -->
<section class="section pt-0" id="galeri">
    <div class="container">

<?php if (!$foto): ?>
        <p class="text-center text-muted py-5">Belum ada foto di galeri.</p>
<?php endif; ?>
        <div class="galeri-grid" id="galeriGrid">
<?php foreach ($foto as $f): $u = preg_match('~^https?://~', $f['gambar']) ? $f['gambar'] : '../uploads/' . $f['gambar']; ?>
            <figure class="galeri-item">
                <button type="button" class="galeri-link" data-full="<?= e($u) ?>" data-caption="<?= e($f['judul']) ?>" aria-label="Perbesar foto: <?= e($f['judul']) ?>">
                    <img src="<?= e($u) ?>" alt="<?= e($f['judul']) ?>" loading="lazy">
                    <figcaption><?= e($f['judul']) ?></figcaption>
                </button>
            </figure>
<?php endforeach; ?>
        </div>

</div>
</section>

<!-- ================= CTA ================= -->
<section class="section pt-0" id="contact">
<div class="container">
<div class="contact-box">
    <div class="row align-items-center g-5">
        <div class="col-lg-8">
            <span class="section-label section-label-light">Ikut Berangkat</span>
            <h2 class="contact-title">Jadi bagian dari perjalanan berikutnya</h2>
            <p class="contact-desc mb-0">
                Konsultasikan paket dan jadwal keberangkatan Anda bersama tim kami.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="https://wa.me/628159888154?text=Assalamualaikum%20Boleh%20info%20lebih%20lanjut%20untuk%20paket%20umrahnya%3F"
                class="btn btn-umrah btn-lg-custom" target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
    </div>
</div>
</div>
</section>

</main>

<footer class="site-footer">
<div class="container text-center">
<p class="mb-0">&copy; 2026 PT. Alzam Mandiri Wisata. Semua BISA Umrah.</p>
</div>
</footer>

<!-- ================= LIGHTBOX ================= -->
<div class="modal fade" id="lightbox" tabindex="-1" aria-label="Foto galeri" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-xl">
<div class="modal-content lightbox-content">
    <button type="button" class="lightbox-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
    <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Foto sebelumnya">&#8249;</button>
    <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Foto berikutnya">&#8250;</button>
    <img src="" alt="" id="lightboxImg" class="lightbox-img">
    <p class="lightbox-caption" id="lightboxCaption"></p>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/galeri.js"></script>
</body>
</html>
