<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Perpustakaan') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/perpustakaan.css') ?>">
</head>
<body>
  <?php $uri = service('uri')->getSegment(1); ?>

  <header class="top">
    <a class="brand" href="<?= site_url('/') ?>">
      <span class="logo">&#128214;</span>Perpustakaan
    </a>

    <nav class="nav" id="mainNav">
      <a href="<?= site_url('/') ?>" class="<?= $uri === '' ? 'on' : '' ?>">Beranda</a>
      <a href="<?= site_url('/#layanan') ?>">Layanan</a>
      <a href="<?= site_url('books') ?>" class="<?= $uri === 'books' ? 'on' : '' ?>">e-Resources: OPAC</a>
      <a href="<?= site_url('dashboard') ?>" class="<?= $uri === 'dashboard' ? 'on' : '' ?>">Area Anggota</a>
    </nav>

    <div class="top-cta">
      <?php if (session()->get('logged_in')): ?>
        <a class="btn ghost sm" href="<?= site_url('logout') ?>">Keluar</a>
      <?php else: ?>
        <a class="btn sm" href="<?= site_url('login') ?>">Login</a>
      <?php endif; ?>
    </div>

    <button type="button" class="burger" onclick="document.getElementById('mainNav').classList.toggle('open')" aria-label="Menu">&#9776;</button>
  </header>

  <?= $this->renderSection('content') ?>

</body>
</html>