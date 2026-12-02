<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Dashboard Admin - Perpustakaan') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/perpustakaan.css') ?>">
</head>
<body>
  <?php $seg = service('uri')->getSegment(1); ?>

  <div class="app-shell">
    <aside class="sidebar">
      <a class="brand" href="<?= site_url('dashboard') ?>">
        <span class="logo">&#128214;</span>Perpustakaan
      </a>
      <nav class="side-menu">
        <a href="<?= site_url('dashboard') ?>" class="<?= $seg === 'dashboard' ? 'on' : '' ?>">Dashboard</a>
        <a href="<?= site_url('books') ?>" class="<?= $seg === 'books' ? 'on' : '' ?>">Data Buku</a>
        <a href="<?= site_url('categories') ?>" class="<?= $seg === 'categories' ? 'on' : '' ?>">Kategori</a>
        <a href="<?= site_url('loans') ?>" class="<?= $seg === 'loans' ? 'on' : '' ?>">Peminjaman</a>
        <a href="<?= site_url('users') ?>" class="<?= $seg === 'users' ? 'on' : '' ?>">Pengguna</a>
      </nav>
    </aside>

    <div class="main-area">
      <header class="topbar-int">
        <h1><?= esc($page_title ?? 'Dashboard Perpustakaan') ?></h1>
        <div class="user-pill">
          <span><?= esc(session()->get('nama') ?? 'Admin') ?></span>
          <span class="role-badge"><?= ucfirst(esc(session()->get('peran') ?? 'Admin')) ?></span>
          <a class="btn ghost sm" href="<?= site_url('logout') ?>">Keluar</a>
        </div>
      </header>

      <main class="content-int">
        <?= $this->renderSection('content') ?>
      </main>
    </div>
  </div>
</body>
</html>