<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>
<div class="row-head">
  <h2>Ringkasan Akun (<?= esc(session()->get('nama') ?? 'Anggota') ?>)</h2>
</div>

<div class="grid3">
  <div class="card stat">
    <span>Pinjaman Aktif</span>
    <b class="num"><?= esc($pinjaman_aktif ?? '0 / 4') ?></b>
  </div>
  <div class="card stat">
    <span>Jatuh Tempo Terdekat</span>
    <b class="num"><?= esc($jatuh_tempo_terdekat ?? '-') ?></b>
  </div>
  <div class="card stat">
    <span>Total Denda</span>
    <b class="num">Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></b>
  </div>
</div>

<div class="card" style="font-size: 14px; color: var(--muted); line-height: 1.6;">
  <strong style="color: var(--text);">Catatan Sirkulasi:</strong>
  Perpanjangan pinjaman hanya dapat dilakukan <strong>1 kali (7 hari)</strong> sebelum tanggal jatuh tempo. Denda keterlambatan dihitung otomatis sebesar <strong>Rp 1.000 / hari / eksemplar</strong>.
</div>
<?= $this->endSection() ?>