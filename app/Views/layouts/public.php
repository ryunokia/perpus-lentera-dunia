<?php
/**
 * app/Views/layouts/public.php
 * Layout publik Perpustakaan Lentera Dunia (Frontend Dev 1).
 *
 * Hanya tampilan: route, key session, dan section tetap seperti versi sebelumnya.
 * Section yang dipakai view anak:
 *   - content  (wajib)  : <?= $this->extend('layouts/public') ?> ... <?= $this->section('content') ?>
 *   - head     (opsional): CSS tambahan per halaman
 *   - scripts  (opsional): JS tambahan per halaman
 */
$uri        = service('uri')->getSegment(1);
$isLoggedIn = (bool) session()->get('logged_in');

// Menu utama. Ubah URL di sini saja jika nama route berubah.
$navItems = [
    ['label' => 'Beranda',           'url' => site_url('beranda'),   'match' => ['', 'beranda']],
    ['label' => 'Layanan',           'url' => site_url('layanan'),   'match' => ['layanan']],
    ['label' => 'e-Resources: OPAC', 'url' => site_url('books'),     'match' => ['books']],
    ['label' => 'Area Anggota',      'url' => site_url('dashboard'), 'match' => ['dashboard']],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#1E5631">
  <title><?= esc($title ?? 'Beranda') ?> | Perpustakaan Lentera Dunia</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/perpustakaan.css') ?>">
  <?= $this->renderSection('head') ?>
</head>
<body>
  <a class="skip-link" href="#konten">Lewati ke konten</a>

  <header class="top" id="siteTop">
   <a class="brand" href="<?= site_url('beranda') ?>">
  <span class="logo" aria-hidden="true">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
      <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
    </svg>
  </span>
  <span class="brand-text">Perpustakaan</span>
</a>

    <nav class="nav" id="mainNav" aria-label="Menu utama">
      <?php foreach ($navItems as $item): ?>
        <?php $active = in_array($uri, $item['match'], true); ?>
        <a href="<?= $item['url'] ?>"
           class="<?= $active ? 'on' : '' ?>"
           <?= $active ? 'aria-current="page"' : '' ?>><?= esc($item['label']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="top-cta">
      <?php if ($isLoggedIn): ?>
        <a class="btn ghost sm" href="<?= site_url('logout') ?>">Keluar</a>
      <?php else: ?>
        <a class="btn sm" href="<?= site_url('login') ?>">Login</a>
      <?php endif; ?>
    </div>

    <button type="button" class="burger" id="navToggle"
            aria-label="Buka menu" aria-controls="mainNav" aria-expanded="false">&#9776;</button>
  </header>

  <main id="konten">
    <?= $this->renderSection('content') ?>
    <?php
  $alamatPerpus = 'Jl. Jenderal Sudirman, Batang, Jawa Tengah';
  $jamBuka      = 'Senin – Jumat: 08.00 – 16.00 WIB · Sabtu: 08.00 – 12.00 WIB';
  $emailPerpus  = 'perpustakaan@lenteradunia.ac.id';
  $telpPerpus   = '(0285) 123-4567';

  $lat = -6.9078;
  $lng = 109.7347;
  $bbox = ($lng - 0.008) . ',' . ($lat - 0.005) . ',' . ($lng + 0.008) . ',' . ($lat + 0.005);
  $osmEmbedUrl = "https://www.openstreetmap.org/export/embed.html?bbox=" . urlencode($bbox) . "&layer=mapnik&marker=" . $lat . "%2C" . $lng;
  $gmapsUrl    = "https://www.google.com/maps/search/?api=1&query=" . $lat . "," . $lng;
?>

<footer class="site-footer" id="footer-alamat">
  <div class="footer-inner">
    <div class="footer-col footer-brand">
      <a class="brand" href="<?= site_url('beranda') ?>">
        <span class="logo" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
          </svg>
        </span>
        <span class="brand-text">Perpustakaan<small>Lentera Dunia</small></span>
      </a>
      <p class="footer-desc">
        Pusat layanan sirkulasi, katalog OPAC, dan referensi akademik untuk mendukung kegiatan belajar, praktikum, dan riset mahasiswa.
      </p>
      <ul class="footer-meta">
        <li><strong>Alamat:</strong> <?= esc($alamatPerpus) ?></li>
        <li><strong>Jam Layanan:</strong> <span class="num"><?= esc($jamBuka) ?></span></li>
        <li><strong>Kontak:</strong> <span class="num"><?= esc($telpPerpus) ?></span> &middot; <?= esc($emailPerpus) ?></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Navigasi</h4>
      <ul class="footer-links">
        <li><a href="<?= site_url('beranda') ?>">Beranda</a></li>
        <li><a href="<?= site_url('layanan') ?>">Layanan</a></li>
        <li><a href="<?= site_url('books') ?>">e-Resources: OPAC</a></li>
        <li><a href="<?= site_url('dashboard') ?>">Area Anggota</a></li>
      </ul>
    </div>

    <div class="footer-col footer-map-col">
      <div class="footer-map-head">
        <h4>Lokasi Perpustakaan</h4>
        <a href="<?= esc($gmapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="footer-map-link">
          Buka di Maps &rarr;
        </a>
      </div>

      <div class="footer-map-box">
        <iframe
          title="Peta lokasi Perpustakaan Lentera Dunia"
          src="<?= esc($osmEmbedUrl) ?>"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>

  <div class="footer-copy">
    <span>&copy; <?= date('Y') ?> Perpustakaan Lentera Dunia. Semua hak dilindungi.</span>
    <span>Sistem Informasi Peminjaman Buku</span>
  </div>
</footer>

  <script>
  (function () {
    var btn = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (!btn || !nav) return;

    function setOpen(open) {
      nav.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
      btn.innerHTML = open ? '&#10005;' : '&#9776;';
    }

    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      setOpen(!nav.classList.contains('open'));
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) setOpen(false);
    });
    document.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && e.target !== btn) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 760) setOpen(false);
    });
  })();
  </script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>