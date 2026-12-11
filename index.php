<?php
require __DIR__ . '/config.php';
$kartu = $pdo->query("SELECT * FROM paket WHERE status='aktif' ORDER BY unggulan DESC, berangkat IS NULL, berangkat, id DESC LIMIT 3")->fetchAll();
$hero = ($kartu && $kartu[0]['unggulan']) ? $kartu[0] : null;
if (count($kartu) === 3 && $kartu[0]['unggulan']) { [$kartu[0], $kartu[1]] = [$kartu[1], $kartu[0]]; } // unggulan di tengah
$artikelBaru = $pdo->query("SELECT id,judul,kategori,tanggal,gambar,LEFT(isi,120) ringkas FROM artikel WHERE status='terbit' ORDER BY tanggal DESC, id DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="UmrahBISA by PT. Alzam Mandiri Wisata, travel umrah berijin resmi. Lihat paket umrah, daftar agen, dan konsultasi lewat WhatsApp.">
    <meta name="theme-color" content="#0b4f1f">
    <link rel="icon" type="image/png" href="assets/img/favicon.png">

    <!-- Open Graph (pratinjau saat link dibagikan di WhatsApp/Facebook) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="UmrahBISA">
    <meta property="og:title" content="UmrahBISA - Semua BISA Umrah">
    <meta property="og:description" content="UmrahBISA by PT. Alzam Mandiri Wisata, travel umrah berijin resmi. Lihat paket umrah, daftar agen, dan konsultasi lewat WhatsApp.">
    <!-- Setelah website online, tambahkan gambar pratinjau dengan URL ABSOLUT:
    <meta property="og:image" content="https://DOMAIN-ANDA/assets/img/hero-image.jpg"> -->
    <title>UmrahBISA - Semua BISA Umrah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/artikel.css">

    <!-- Animasi muncul saat scroll (hanya desktop). Lihat css/reveal.css dan js/reveal.js -->
    <link rel="stylesheet" href="css/reveal.css">
    <script>(function(w,h){if(!('IntersectionObserver'in w)||!w.matchMedia('(min-width:992px)').matches||w.matchMedia('(prefers-reduced-motion:reduce)').matches)return;h.classList.add('reveal-on');setTimeout(function(){if(!h.classList.contains('reveal-ready'))h.classList.remove('reveal-on')},3000)})(window,document.documentElement)</script>
    <script src="js/reveal.js" defer></script>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a href="#" class="navbar-brand fw-bold fs-4">
            <img src="assets/img/LogoUmrahBisa.png" alt="UmrahBISA - Semua BISA Umrah" id="logo">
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

<!-- ================= 1. HERO ================= -->
<section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 hero-text">
                <h1 class="hero-title">Semua<br>Bisa Umrah<br>Insya Allah</h1>
                <p class="hero-desc">
                    Alhamdulillah PT. Alzam Mandiri Wisata merupakan travel umrah berijin resmi
                    yang berdiri sejak 2020 dan mendapatkan ijin penyelenggaraan umrah pertama
                    kalinya pada tahun 2022.
                </p>
                <a href="#paket" class="btn btn-umrah">Lihat Paket Umrah</a>
            </div>

            <div class="col-lg-6 hero-visual position-relative">
                <img src="assets/img/hero-image.jpg" alt="Jamaah umrah di Masjidil Haram" class="hero-img img-fluid">

                <?php if ($hero): ?>
                <div class="package-card">
                    <small class="package-label">Paket Unggulan</small>
                    <h2 class="package-title"><?= e($hero['nama']) ?></h2>
                    <?php if ($hero['harga']): ?><p class="package-price"><?= e(number_format($hero['harga'], 0, ',', '.')) ?><small>/person</small></p><?php endif; ?>
                    <?php if ($hero['catatan']): ?><p class="package-note mb-0"><?= e($hero['catatan']) ?></p><?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- ================= 2. ABOUT ================= -->
<section class="section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <!-- Ganti dengan foto asli -->
                <img class="about-img img-placeholder" alt="Jamaah Umrah BISA di perjalanan umrah plus Turki" loading="lazy" src="assets/img/turki.jpg">
            </div>

            <div class="col-lg-7">
                <span class="section-label">Tentang Kami</span>
                <h2 class="section-title">Perjalanan ibadah yang nyaman, amanah, dan terpercaya</h2>
                <p class="section-desc">
                    PT. Alzam Mandiri Wisata hadir untuk membantu siapa saja yang ingin
                    menunaikan ibadah umrah dengan tenang. Kami berijin resmi dan berkomitmen
                    memberikan pelayanan terbaik dari keberangkatan hingga kembali ke tanah air.
                </p>

                <div class="row g-3 about-stats">
                    <div class="col-sm-4">
                        <div class="stat-item">
                            <strong>2020</strong>
                            <span>Mulai berdiri</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="stat-item">
                            <strong>2022</strong>
                            <span>Ijin penyelenggaraan umrah</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="stat-item">
                            <strong>Resmi</strong>
                            <span>Travel umrah berijin</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= 3. PAKET UMRAH ================= -->
<section class="section section-alt" id="paket">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Paket Umrah</span>
            <h2 class="section-title mx-auto">Pilih paket yang sesuai dengan kebutuhan Anda</h2>
        </div>

        <div class="row g-4 align-items-stretch">
            <?php if (!$kartu): ?><p class="text-center section-desc">Paket umrah akan segera hadir. Hubungi kami lewat WhatsApp untuk info terbaru.</p><?php endif; ?>
            <?php foreach ($kartu as $p): $u = (int)$p['unggulan']; ?>
            <div class="col-lg-4 col-md-6">
                <article class="umrah-card <?= $u ? 'umrah-card-featured' : '' ?> h-100">
                    <?php if ($u): ?><span class="umrah-badge">Paket Unggulan</span>
                    <?php elseif ($p['kategori']): ?><small class="package-label"><?= e($p['kategori']) ?></small><?php endif; ?>
                    <h3 class="umrah-card-title"><?= e($p['nama']) ?></h3>
                    <p class="umrah-card-price"><?= $p['harga'] ? e(number_format($p['harga'], 0, ',', '.')) . '<small>/person</small>' : 'Hubungi kami' ?></p>
                    <ul class="umrah-card-list">
                        <?php if ($p['catatan']): ?><li><?= e($p['catatan']) ?></li><?php endif; ?>
                        <?php foreach (baris($p['fasilitas']) as $x): ?><li><?= e($x) ?></li><?php endforeach; ?>
                    </ul>
                    <a href="<?= e(wa('Halo, saya tertarik ' . $p['nama'])) ?>" class="btn btn-umrah w-100" target="_blank" rel="noopener">Pesan Sekarang</a>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
         <div class="text-center mt-5"><a href="paket-umrah" class="btn btn-umrah">Lihat semua paket umrah</a></div>
    </div>
</section>

<?php if ($artikelBaru): ?>
<!-- ================= ARTIKEL ================= -->
<section class="section" id="artikel">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Artikel</span>
            <h2 class="section-title mx-auto">Informasi dan tips seputar umrah</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($artikelBaru as $a) echo kartuArtikel($a, 'uploads/', ''); ?>
        </div>
        <div class="text-center mt-5"><a href="artikel" class="btn btn-umrah">Lihat semua artikel</a></div>
    </div>
</section>
<?php endif; ?>

<!-- ================= 4. FAQ ================= -->
<section class="section" id="faq">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-4">
                <span class="section-label">FAQ</span>
                <h2 class="section-title">Pertanyaan yang sering diajukan</h2>
                <p class="section-desc">
                    Belum menemukan jawaban yang Anda cari? Hubungi kami langsung melalui WhatsApp.
                </p>
            </div>

            <div class="col-lg-8">
                <div class="accordion faq-accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                Apakah UmrahBISA berijin resmi?
                            </button>
                        </h3>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya. PT. Alzam Mandiri Wisata berdiri sejak 2020 dan mendapatkan ijin
                                penyelenggaraan umrah pertama kalinya pada tahun 2022.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                Berapa DP untuk mendaftar?
                            </button>
                        </h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Untuk paket Umrah I'tikaf Akhir Ramadhan 2027, DP sebesar Rp5.000.000 dan
                                pelunasan paling lambat H-60 sebelum keberangkatan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                Dokumen apa saja yang harus disiapkan?
                            </button>
                        </h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Paspor dengan masa berlaku minimal 7 bulan, pas foto, KTP, dan Kartu Keluarga.
                                Tim kami akan memandu kelengkapan dokumen lainnya.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                Apakah ada pembimbing selama perjalanan?
                            </button>
                        </h3>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Setiap rombongan didampingi muthawif yang membimbing ibadah dari awal hingga akhir.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                Bagaimana cara mendaftar?
                            </button>
                        </h3>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Klik tombol Chat WhatsApp, pilih paket yang diinginkan, lalu tim kami
                                akan membantu proses pendaftaran sampai selesai.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= 5. CONTACT ================= -->
<section class="section pt-0" id="contact">
    <div class="container">
        <div class="contact-box">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <span class="section-label section-label-light">Contact</span>
                    <h2 class="contact-title">Siap berangkat umrah bersama kami?</h2>
                    <p class="contact-desc">
                        Konsultasikan paket dan jadwal keberangkatan Anda. Tim kami siap membantu.
                    </p>
                    <a href="https://wa.me/628159888154" class="btn btn-umrah btn-lg-custom" target="_blank" rel="noopener">
                        Chat WhatsApp Sekarang
                    </a>
                </div>

                <div class="col-lg-6">
                    <ul class="contact-list">
                        <li>
                            <span>WhatsApp</span>
                            <a href="https://wa.me/08159888154" target="_blank" rel="noopener">+62 8159888154 (Kak Afifah)</a>
                        </li>
                        
                        <li>
                            <span>WhatsApp</span>
                            <a href="https://wa.me/08151678154" target="_blank" rel="noopener">+62 8151678154 (Kak Islah)</a>
                        </li>
                        
                        <li>
                            <span>Email</span>
                            <a href="mailto:alzam@bisa.id">alzam@bisa.id</a>
                        </li>
                        <li>
                            <span>Alamat</span>
                            <p>Alamat kantor PT. Alzam Mandiri Wisata</p>
                        </li>
                        <li>
                            <span>Jam Operasional</span>
                            <p>Senin - Sabtu, 08.00 - 17.00</p>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>

</main>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 PT. Alzam Mandiri Wisata. Semua BISA Umrah.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
