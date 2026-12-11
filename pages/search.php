<?php
require __DIR__ . '/../config.php';

$q = trim($_GET['q'] ?? '');
$hasil = [];

function tambahHasil(&$hasil, $jenis, $judul, $ringkas, $url) {
    $hasil[] = compact('jenis', 'judul', 'ringkas', 'url');
}

if ($q !== '') {
    $kata = '%' . $q . '%';

    $paket = $pdo->prepare("SELECT id, nama, kategori, deskripsi, fasilitas FROM paket WHERE status='aktif' AND (nama LIKE ? OR kategori LIKE ? OR deskripsi LIKE ? OR fasilitas LIKE ?)");
    $paket->execute([$kata, $kata, $kata, $kata]);
    foreach ($paket->fetchAll() as $p) {
        tambahHasil($hasil, 'Paket Umrah', $p['nama'], $p['deskripsi'] ?: ($p['kategori'] ?: 'Paket umrah aktif'), 'paket-umrah#paket-' . (int)$p['id']);
    }

    $artikel = $pdo->prepare("SELECT id, judul, kategori, isi FROM artikel WHERE status='terbit' AND (judul LIKE ? OR kategori LIKE ? OR isi LIKE ?)");
    $artikel->execute([$kata, $kata, $kata]);
    foreach ($artikel->fetchAll() as $a) {
        tambahHasil($hasil, 'Artikel', $a['judul'], $a['isi'], 'artikel-detail?id=' . (int)$a['id']);
    }

    $halaman = [
        ['Tentang UmrahBISA', 'about.php', 'about'],
        ['Haji Khusus', 'haji-khusus.php', 'haji-khusus'],
        ['Daftar Agen', 'daftar-agen.php', 'daftar-agen'],
        ['Galeri Kegiatan', 'galeri.php', 'galeri'],
        ['Beranda, FAQ, dan Kontak', '../index.php', '../'],
    ];
    foreach ($halaman as [$judul, $file, $url]) {
        $isi = @file_get_contents(__DIR__ . '/' . $file);
        if ($isi !== false) {
            $teks = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($isi), ENT_QUOTES, 'UTF-8')));
            if (stripos($teks, $q) !== false || stripos($judul, $q) !== false) {
                tambahHasil($hasil, 'Halaman', $judul, $teks, $url);
            }
        }
    }
}

function cuplikan($teks, $q) {
    $teks = trim(preg_replace('/\s+/', ' ', strip_tags($teks)));
    $posisi = stripos($teks, $q);
    if ($posisi === false) return mb_strimwidth($teks, 0, 180, '…', 'UTF-8');
    $mulai = max(0, $posisi - 65);
    return ($mulai ? '…' : '') . mb_strimwidth($teks, $mulai, 220, '…', 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <title>Pencarian - UmrahBISA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/base.css">

    <!-- Animasi muncul saat scroll (hanya desktop). Lihat css/reveal.css dan js/reveal.js -->
    <link rel="stylesheet" href="../css/reveal.css">
    <script>(function(w,h){if(!('IntersectionObserver'in w)||!w.matchMedia('(min-width:992px)').matches||w.matchMedia('(prefers-reduced-motion:reduce)').matches)return;h.classList.add('reveal-on');setTimeout(function(){if(!h.classList.contains('reveal-ready'))h.classList.remove('reveal-on')},3000)})(window,document.documentElement)</script>
    <script src="../js/reveal.js" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a href="../" class="navbar-brand fw-bold fs-4"><img src="../assets/img/LogoUmrahBisa.png" alt="UmrahBISA - Semua BISA Umrah" id="logo"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-4">
                <li class="nav-item"><a class="nav-link" href="about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="paket-umrah">Paket Umrah</a></li>
                <li class="nav-item"><a class="nav-link" href="haji-khusus">Haji Khusus</a></li>
                <li class="nav-item"><a class="nav-link" href="artikel">Artikel</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar-agen">Daftar Agen</a></li>
                <li class="nav-item"><a class="nav-link" href="galeri">Galeri</a></li>
            </ul>
            <form class="site-search" action="search" method="get" role="search">
                <label class="visually-hidden" for="site-search">Cari di website</label>
                <input id="site-search" name="q" type="search" value="<?= e($q) ?>" placeholder="Cari di website" required>
                <button type="submit">Cari</button>
            </form>
        </div>
    </div>
</nav>
<main class="section pt-5">
    <div class="container" style="max-width: 900px">
        <span class="section-label">Pencarian</span>
        <h1 class="section-title">Temukan informasi yang Anda butuhkan</h1>
        <form class="search-page-form" action="search" method="get" role="search">
            <label class="visually-hidden" for="search-query">Kata kunci</label>
            <input id="search-query" name="q" type="search" value="<?= e($q) ?>" placeholder="Contoh: paket, visa, agen, harga" required autofocus>
            <button class="btn btn-umrah" type="submit">Cari</button>
        </form>
        <?php if ($q === ''): ?>
            <p class="section-desc mt-4">Masukkan kata kunci untuk mencari paket umrah, artikel, informasi agen, galeri, FAQ, dan halaman lainnya.</p>
        <?php elseif (!$hasil): ?>
            <p class="section-desc mt-4">Tidak ada hasil untuk “<?= e($q) ?>”. Coba gunakan kata kunci yang lebih umum.</p>
        <?php else: ?>
            <p class="section-desc mt-4">Ditemukan <?= count($hasil) ?> hasil untuk “<?= e($q) ?>”.</p>
            <div class="search-results">
                <?php foreach ($hasil as $item): ?>
                    <article class="search-result">
                        <span class="section-label mb-2"><?= e($item['jenis']) ?></span>
                        <h2 class="h4"><a href="<?= e($item['url']) ?>"><?= e($item['judul']) ?></a></h2>
                        <p class="mb-0"><?= e(cuplikan($item['ringkas'], $q)) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
