/* =====================================================
   ANIMASI MUNCUL SAAT SCROLL  (pasangan dari css/reveal.css)

   Tugas file ini:
   - Mengamati elemen pada daftar SELECTOR memakai IntersectionObserver
     (browser yang memberi tahu saat elemen masuk layar, jadi tidak ada
     event "scroll" yang dipanggil terus-menerus).
   - Memunculkan elemen dengan jeda bertahap agar tampil satu per satu.
   - Menjaga animasi tetap lancar: elemen yang sudah terlewat atau terlalu
     banyak dalam satu waktu langsung ditampilkan tanpa animasi.

   Skrip di <head> halaman yang menentukan apakah fitur ini aktif
   (class "reveal-on" pada <html>). Jika tidak aktif, file ini tidak
   melakukan apa-apa.
   ===================================================== */
   (function () {
    'use strict';

    var root = document.documentElement;
    if (!root.classList.contains('reveal-on')) return;

    // Daftar ini harus SAMA dengan daftar di css/reveal.css
    var SELECTOR = [
        '.hero-title', '.hero-desc', '.hero-text > .btn', '.package-card',
        '.page-breadcrumb', '.page-title',
        '.section-label:not(.section-label-light)', '.section-title', '.section-desc',
        '.stat-item',
        '.umrah-card', '.artikel-card', '.accordion-item', '.contact-box',
        '.service-card', '.doc-card', '.legal-card',
        '.agent-card',
        '.hk-promo', '.hk-prose', '.hk-benefit', '.hk-paket', '.hk-syarat li', '.hk-timeline li', '.hk-catatan',
        '.step-card', '.step-closing', '.guide-heading', '.guide-card',
        '.brochure-card', '.paket-meta', '.paket-fasilitas', '.brochure-actions',
        '.galeri-item',
        '.search-page-form', '.search-result',
        '.artikel-cover', '.artikel-content'
    ].join(',');

    var STEP = 90;          // jeda antar elemen (ms)
    var MAX_STEP = 7;       // jeda terbesar = 7 x 90 = 630 ms, supaya elemen ke-20 tidak menunggu lama
    var MAX_ANIMATED = 12;  // maksimal elemen beranimasi dalam satu gelombang; sisanya langsung tampil
    var MAX_ACTIVE = 16;    // maksimal animasi yang berjalan BERSAMAAN (kunci agar scroll cepat tetap mulus)
    var DURATION = 550;     // harus sama dengan durasi transisi di reveal.css
    var active = 0;         // jumlah animasi yang sedang berjalan

    var observer = null;

    // Lepaskan semua gaya animasi dari elemen (kembali ke tampilan normal)
    function finish(el) {
        el.classList.add('rv-done');
        el.style.removeProperty('--rv-delay');
    }

    // Munculkan elemen dengan animasi, lalu bersihkan setelah selesai
    function show(el, delay) {
        var timer;
        function end(e) {
            if (e && e.target !== el) return;   // abaikan transisi milik elemen anak
            clearTimeout(timer);
            el.removeEventListener('transitionend', end);
            active--;
            finish(el);
        }
        active++;
        el.style.setProperty('--rv-delay', delay + 'ms');
        el.classList.add('rv-in');
        el.addEventListener('transitionend', end);
        timer = setTimeout(end, DURATION + delay + 250);   // jaga-jaga jika transitionend tidak datang
    }

    function onIntersect(entries) {
        var fresh = [];

        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                fresh.push(entry);
            } else if (entry.boundingClientRect.bottom <= 0) {
                // Sudah terlewat di atas layar (scroll cepat, lompat ke #anchor, reload di tengah halaman)
                observer.unobserve(entry.target);
                finish(entry.target);
            }
        });
        if (!fresh.length) return;

        // Urutkan dari atas ke bawah, lalu kiri ke kanan, supaya muncul berurutan
        fresh.sort(function (a, b) {
            var A = a.boundingClientRect, B = b.boundingClientRect;
            return (Math.round(A.top / 40) - Math.round(B.top / 40)) || (A.left - B.left);
        });

        // Sisa "jatah" animasi: saat scroll sangat cepat, jatah habis dan elemen baru
        // langsung tampil tanpa animasi, sehingga browser tidak kewalahan.
        var quota = Math.min(MAX_ANIMATED, Math.max(0, MAX_ACTIVE - active));

        fresh.forEach(function (entry, i) {
            observer.unobserve(entry.target);
            if (i >= quota) finish(entry.target);
            else show(entry.target, Math.min(i, MAX_STEP) * STEP);
        });
    }

    // Matikan semuanya jika layar mengecil ke ukuran HP/tablet
    function stop(items) {
        if (observer) observer.disconnect();
        items.forEach(finish);
        root.classList.remove('reveal-on');
    }

    function init() {
        var items = Array.prototype.slice.call(document.querySelectorAll(SELECTOR));

        observer = new IntersectionObserver(onIntersect, {
            rootMargin: '0px 0px -8% 0px',   // mulai animasi sedikit sebelum elemen menyentuh dasar layar
            threshold: 0
        });
        items.forEach(function (el) { observer.observe(el); });

        var desktop = window.matchMedia('(min-width: 992px)');
        var onChange = function (e) { if (!e.matches) stop(items); };
        if (desktop.addEventListener) desktop.addEventListener('change', onChange);
        else if (desktop.addListener) desktop.addListener(onChange);

        // Memberi tahu skrip pengaman di <head> bahwa file ini berjalan normal
        root.classList.add('reveal-ready');
    }

    // Jika ada error apa pun, jangan sampai konten tetap tersembunyi
    try { init(); } catch (err) { root.classList.remove('reveal-on'); }
})();
