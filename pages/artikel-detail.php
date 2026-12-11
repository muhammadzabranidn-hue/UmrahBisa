<?php
require __DIR__ . '/../config.php';
$s = $pdo->prepare("SELECT * FROM artikel WHERE id=? AND status='terbit'");
$s->execute([(int)($_GET['id'] ?? 0)]);
$a = $s->fetch();
if (!$a) http_response_code(404);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Artikel UmrahBISA">
    <meta name="theme-color" content="#0b4f1f">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title><?= $a ? e($a['judul']) : 'Artikel tidak ditemukan' ?> - UmrahBISA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/artikel.css">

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
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="artikel">Artikel</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar-agen">Daftar Agen</a></li>
                <li class="nav-item"><a class="nav-link" href="galeri">Galeri</a></li>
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
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb page-breadcrumb">
                <li class="breadcrumb-item"><a href="../">Home</a></li>
                <li class="breadcrumb-item"><a href="artikel">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page">Baca</li>
            </ol>
        </nav>
        <?php if ($a): ?>
        <span class="section-label"><?= e(implode(' · ', array_filter([$a['kategori'], tglid($a['tanggal']), $a['penulis']]))) ?></span>
        <h1 class="page-title"><?= e($a['judul']) ?></h1>
        <?php else: ?>
        <h1 class="page-title">Artikel tidak ditemukan</h1>
        <?php endif; ?>
    </div>
</section>
<section class="section pt-0">
    <div class="container">
        <?php if ($a): ?>
            <?php if ($a['gambar']): ?><img class="artikel-cover" src="../uploads/<?= e($a['gambar']) ?>" alt=""><?php endif; ?>
            <div class="artikel-content"><?= nl2br(e($a['isi'])) ?></div>
        <?php else: ?>
            <p class="section-desc">Artikel yang kamu cari tidak ada atau belum diterbitkan. <a href="artikel">Kembali ke daftar artikel</a>.</p>
        <?php endif; ?>
    </div>
</section>
</main>

<footer class="site-footer">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 PT. Alzam Mandiri Wisata. Semua BISA Umrah.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
