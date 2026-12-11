<?php
require __DIR__ . '/../config.php';
$paket = $pdo->query("SELECT * FROM paket WHERE status='aktif' ORDER BY unggulan DESC, berangkat IS NULL, berangkat, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Brosur paket umrah aktif UmrahBISA beserta cara mendaftar dan kontak customer service.">
    <meta name="theme-color" content="#0b4f1f">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">

    <!-- Open Graph (pratinjau saat link dibagikan di WhatsApp/Facebook) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="UmrahBISA">
    <meta property="og:title" content="Paket Umrah - UmrahBISA">
    <meta property="og:description" content="Brosur paket umrah aktif UmrahBISA beserta cara mendaftar dan kontak customer service.">
    <!-- Setelah website online, tambahkan gambar pratinjau dengan URL ABSOLUT:
    <meta property="og:image" content="https://DOMAIN-ANDA/assets/img/hero-image.jpg"> -->
    <title>Paket Umrah - UmrahBISA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/paket-umrah.css">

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
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="paket-umrah">Paket Umrah</a></li>
                <li class="nav-item"><a class="nav-link" href="haji-khusus">Haji Khusus</a></li>
                <li class="nav-item"><a class="nav-link" href="artikel">Artikel</a></li>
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

<!-- ================= PAGE HEADER ================= -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb page-breadcrumb">
                <li class="breadcrumb-item"><a href="../">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Paket Umrah</li>
            </ol>
        </nav>

        <span class="section-label">Paket Umrah</span>
        <h1 class="page-title">Paket Umrah<br>Hemat &amp; Terpercaya</h1>
        <p class="section-desc mb-0">
            Selamat datang di Umrah BISA! Kami menyediakan layanan travel umrah dengan
            paket hemat yang terjangkau dan berkualitas. Dengan pengalaman kami, Anda bisa
            beribadah dengan tenang dan nyaman. Yuk, rencanakan perjalanan ibadah Anda bersama kami.
        </p>
    </div>
</section>

<?php if (!$paket): ?>
<section class="section pt-0"><div class="container"><p class="section-desc">Belum ada paket aktif saat ini. Hubungi customer service kami untuk info terbaru.</p></div></section>
<?php endif; ?>
<?php foreach ($paket as $p):
    $meta = array_filter([
        'Harga' => $p['harga'] ? rp($p['harga']) . ($p['catatan'] ? ' (' . $p['catatan'] . ')' : '') : ($p['catatan'] ?: ''),
        'Durasi' => $p['durasi'] ? $p['durasi'] . ' hari' : '',
        'Berangkat' => tglid($p['berangkat']),
        'Maskapai' => $p['maskapai'],
        'Hotel Makkah' => $p['hotel_makkah'],
        'Hotel Madinah' => $p['hotel_madinah'],
        'Sisa seat' => $p['kuota'] ? $p['kuota'] . ' seat' : '',
    ]);
    $img = $p['gambar'] ? '../uploads/' . $p['gambar'] : '';
?>
<!-- ================= PAKET AKTIF (dari database) ================= -->
<section class="section pt-0" id="paket-<?= (int)$p['id'] ?>">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-2 order-lg-1">
                <span class="section-label"><?= e($p['kategori'] ?: 'Paket Aktif') ?></span>
                <h2 class="section-title"><?= e($p['nama']) ?></h2>
                <?php if ($p['deskripsi']): ?><p class="section-desc"><?= nl2br(e($p['deskripsi'])) ?></p><?php endif; ?>
                <?php if ($meta): ?><ul class="paket-meta"><?php foreach ($meta as $k => $v): ?><li><strong><?= e($k) ?></strong><span><?= e($v) ?></span></li><?php endforeach; ?></ul><?php endif; ?>
                <?php if ($f = baris($p['fasilitas'])): ?><ul class="paket-fasilitas"><?php foreach ($f as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php endif; ?>
                <div class="brochure-actions">
                    <a href="<?= e(wa('Assalamualaikum, saya tertarik dengan paket ' . $p['nama'] . '. Boleh info lebih lanjut?')) ?>" class="btn btn-umrah btn-lg-custom" target="_blank" rel="noopener">Daftar via WhatsApp</a>
                    <?php if ($img): ?><a href="<?= e($img) ?>" class="brochure-link" target="_blank" rel="noopener">Lihat brosur ukuran penuh</a><?php endif; ?>
                </div>
            </div>
            <?php if ($img): ?>
            <div class="col-lg-6 order-1 order-lg-2">
                <figure class="brochure-card"><img src="<?= e($img) ?>" alt="Brosur <?= e($p['nama']) ?>" class="brochure-img" loading="lazy"></figure>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- ================= PROMO & KONTAK ================= -->
<section class="section section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="stat-item brochure-info">
                    <strong>Promo Umrah</strong>
                    <span>Ingin tahu promo umrah murah dan hemat? Bergabung di grup WhatsApp kami untuk mendapat info terbaru.</span>
                    <a href="https://chat.whatsapp.com/GuyQHExJx3Q3IzrisYeFny" class="btn btn-umrah" target="_blank" rel="noopener">Gabung Grup WhatsApp</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="stat-item brochure-info">
                    <strong>Hubungi Customer Service</strong>
                    <span>Tanyakan jadwal, harga, dan ketersediaan seat langsung ke tim kami.</span>
                    <div class="brochure-cs">
                        <a href="https://wa.me/628159888154?text=Assalamualaikum%20Boleh%20info%20lebih%20lanjut%20untuk%20paket%20umrahnya%3F" class="btn btn-wa rounded-pill px-4" target="_blank" rel="noopener">CS 1</a>
                        <a href="https://wa.me/628151678154?text=Assalamualaikum..%20Boleh%20info%20lebih%20lanjut%20untuk%20paket%20umrahnya%3F" class="btn btn-wa rounded-pill px-4" target="_blank" rel="noopener">CS 2</a>
                    </div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
