<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="hero">
  <h1>Cari buku, cek ketersediaan, pinjam dari mana saja.</h1>
  <p>Katalog online perpustakaan menampilkan status setiap buku: tersedia di rak atau sedang dipinjam.</p>
  <form class="search" method="get" action="<?= site_url('katalog') ?>">
    <input type="text" name="q" placeholder="Cari judul, pengarang, atau kategori" value="<?= esc($keyword ?? '') ?>">
    <select name="kategori">
      <option value="">Semua kategori</option>
      <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $kat): ?>
          <option value="<?= esc($kat['id']) ?>"><?= esc($kat['nama']) ?></option>
        <?php endforeach; ?>
      <?php endif; ?>
    </select>
    <button type="submit" class="btn">Cari</button>
  </form>
</div>

<div class="body-wrap">
  <div class="grid4">
    <div class="card stat">
      <b class="num"><?= number_format($total_buku ?? 0, 0, ',', '.') ?></b>
      <span>Buku</span>
    </div>
    <div class="card stat">
      <b class="num"><?= number_format($total_referensi ?? 0, 0, ',', '.') ?></b>
      <span>Referensi</span>
    </div>
    <div class="card stat">
      <b class="num"><?= number_format($total_tugas_akhir ?? 0, 0, ',', '.') ?></b>
      <span>Tugas Akhir</span>
    </div>
    <div class="card stat">
      <b class="num"><?= number_format($anggota_terdaftar ?? 0, 0, ',', '.') ?></b>
      <span>Anggota</span>
    </div>
  </div>

  <div id="layanan">
    <div class="row-head">
      <h2>Layanan</h2>
    </div>
    <div class="grid3">
      <a class="card svc" href="<?= site_url('katalog') ?>">
        <span class="ico">&#128269;</span>
        <div>
          <h3>Katalog OPAC</h3>
          <p>Cari koleksi berdasarkan judul, pengarang, atau kategori.</p>
        </div>
      </a>
      <a class="card svc" href="<?= site_url('katalog') ?>">
        <span class="ico">&#128218;</span>
        <div>
          <h3>Peminjaman</h3>
          <p>Ajukan peminjaman buku yang tersedia, lalu tunggu persetujuan pustakawan.</p>
        </div>
      </a>
      <a class="card svc" href="<?= site_url('anggota/dashboard') ?>">
        <span class="ico">&#128100;</span>
        <div>
          <h3>Area Anggota</h3>
          <p>Pantau pinjaman aktif, jatuh tempo, perpanjangan, dan denda.</p>
        </div>
      </a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>