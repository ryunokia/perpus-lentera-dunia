<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<main>
  <section class="view on" id="v-opac">
    <div class="hero short">
      <h1>e-Resources: OPAC</h1>
      <p>Cari koleksi perpustakaan dan cek ketersediaannya secara langsung.</p>
    </div>

    <div class="body">
      <?php
        $dummyBooks = [
            [
                'id'         => 1,
                'judul'      => 'Struktur Data & Algoritma',
                'pengarang'  => 'Rinaldi Munir',
                'kategori'   => 'Algoritma & Struktur Data',
                'tahun'      => 2023,
                'status'     => 'tersedia',
            ],
            [
                'id'         => 2,
                'judul'      => 'Basis Data Lanjut & Optimasi Query',
                'pengarang'  => 'Budi Raharjo',
                'kategori'   => 'Basis Data',
                'tahun'      => 2024,
                'status'     => 'tersedia',
            ],
            [
                'id'         => 3,
                'judul'      => 'Rekayasa Perangkat Lunak Terstruktur',
                'pengarang'  => 'Rosa A. S.',
                'kategori'   => 'Rekayasa Perangkat Lunak',
                'tahun'      => 2022,
                'status'     => 'dipinjam',
            ],
            [
                'id'         => 4,
                'judul'      => 'Jaringan Komputer & Keamanan Siber',
                'pengarang'  => 'Onno W. Purbo',
                'kategori'   => 'Jaringan Komputer',
                'tahun'      => 2023,
                'status'     => 'tersedia',
            ],
            [
                'id'         => 5,
                'judul'      => 'Kecerdasan Buatan & Pembelajaran Mesin',
                'pengarang'  => 'Kusrini',
                'kategori'   => 'Kecerdasan Buatan',
                'tahun'      => 2024,
                'status'     => 'tersedia',
            ],
        ];

        $isDummyMode  = empty($books) && empty($buku);
        $books        = !$isDummyMode ? ($books ?? $buku ?? []) : $dummyBooks;
        $categories   = $categories ?? $kategori ?? [];
        $q            = $q ?? ($_GET['q'] ?? '');
        $selectedCat  = $selectedCat ?? ($_GET['kategori'] ?? '');
        $selectedStat = $selectedStat ?? ($_GET['status'] ?? '');
      ?>

      <div class="alert ok" id="opacNotice" style="display:none" role="status"></div>

      <!-- Form Filter -->
      <form class="card filters" id="opacForm" method="get" action="<?= site_url('books') ?>">
        <div class="f grow">
          <label for="q">Judul / pengarang</label>
          <input id="q" name="q" value="<?= esc($q) ?>" placeholder="Cari judul atau pengarang">
        </div>

        <div class="f">
          <label for="cat">Kategori</label>
          <select id="cat" name="kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $c): ?>
              <?php
                $catId   = is_array($c) ? ($c['id'] ?? $c['nama'] ?? '') : $c;
                $catName = is_array($c) ? ($c['nama'] ?? $c['nama_kategori'] ?? $catId) : $c;
              ?>
              <option value="<?= esc($catId) ?>" <?= (string)$selectedCat === (string)$catId ? 'selected' : '' ?>>
                <?= esc($catName) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="f">
          <label for="stat">Status</label>
          <select id="stat" name="status">
            <option value="">Semua status</option>
            <option value="tersedia" <?= $selectedStat === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="dipinjam" <?= $selectedStat === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
          </select>
        </div>

        <button class="btn" type="submit">Cari</button>
        <a class="btn ghost" href="<?= site_url('books') ?>" id="reset">Reset</a>
      </form>

      <!-- Tabel Hasil Pencarian -->
      <div>
        <div class="row">
          <h2>Hasil pencarian</h2>
          <span class="count num" id="count"><?= count($books) ?> koleksi ditemukan</span>
        </div>

        <div class="tablebox">
          <div class="scroll">
            <table>
              <thead>
                <tr>
                  <th>Judul</th>
                  <th>Kategori</th>
                  <th>Tahun</th>
                  <th>Status</th>
                  <th style="text-align:right">Aksi</th>
                </tr>
              </thead>
              <tbody id="rows">
                <?php foreach ($books as $b): ?>
                  <?php
                    $id        = $b['id'] ?? 0;
                    $judul     = $b['judul'] ?? $b['t'] ?? '-';
                    $pengarang = $b['pengarang'] ?? $b['a'] ?? '-';
                    $kategori  = $b['nama_kategori'] ?? $b['kategori'] ?? $b['c'] ?? '-';
                    $tahun     = $b['tahun_terbit'] ?? $b['tahun'] ?? $b['y'] ?? '-';
                    $stok      = $b['stok'] ?? null;
                    $rawStat   = strtolower((string)($b['status'] ?? $b['s'] ?? ($stok !== null && (int)$stok > 0 ? 'tersedia' : 'dipinjam')));
                    $tersedia  = ($rawStat === 'tersedia' || ($stok !== null && (int)$stok > 0));
                  ?>
                  <tr data-title="<?= esc(strtolower($judul . ' ' . $pengarang)) ?>"
                      data-cat="<?= esc($kategori) ?>"
                      data-stat="<?= $tersedia ? 'tersedia' : 'dipinjam' ?>">
                    <td>
                      <div class="t"><?= esc($judul) ?></div>
                      <div class="s"><?= esc($pengarang) ?></div>
                    </td>
                    <td><?= esc($kategori) ?></td>
                    <td class="num"><?= esc($tahun) ?></td>
                    <td>
                      <?php if ($tersedia): ?>
                        <span class="tag ok status-badge">Tersedia</span>
                      <?php else: ?>
                        <span class="tag bad status-badge">Dipinjam</span>
                      <?php endif; ?>
                    </td>
                    <td style="text-align:right">
                      <?php if ($tersedia): ?>
                        <form method="post" action="<?= site_url('loans/store') ?>" class="pinjam-form" style="display:inline">
                          <?= csrf_field() ?>
                          <input type="hidden" name="book_id" value="<?= esc($id) ?>">
                          <button class="btn xs" type="submit">Pinjam</button>
                        </form>
                      <?php else: ?>
                        <button class="btn xs" disabled>Pinjam</button>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="empty" id="empty" style="<?= count($books) === 0 ? 'display:block' : 'display:none' ?>">
            Tidak ada koleksi yang cocok dengan pencarian Anda.
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
(function () {
  const isDummyMode = <?= $isDummyMode ? 'true' : 'false' ?>;
  const formEl = document.getElementById('opacForm');
  const qEl = document.getElementById('q');
  const catEl = document.getElementById('cat');
  const statEl = document.getElementById('stat');
  const rows = [...document.querySelectorAll('#rows tr')];
  const emptyEl = document.getElementById('empty');
  const countEl = document.getElementById('count');
  const noticeEl = document.getElementById('opacNotice');

  if (!rows.length) return;

  if (catEl && catEl.options.length <= 1) {
    const cats = [...new Set(rows.map(r => r.dataset.cat).filter(Boolean))].sort();
    cats.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c;
      opt.textContent = c;
      catEl.appendChild(opt);
    });
  }

  function filterRows() {
    const q = (qEl ? qEl.value : '').trim().toLowerCase();
    const cat = catEl ? catEl.value : '';
    const stat = statEl ? statEl.value : '';
    let visible = 0;

    rows.forEach(tr => {
      const matchQ = !q || (tr.dataset.title || '').includes(q);
      const matchCat = !cat || tr.dataset.cat === cat;
      const matchStat = !stat || tr.dataset.stat === stat;
      const show = matchQ && matchCat && matchStat;
      tr.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (emptyEl) emptyEl.style.display = visible ? 'none' : 'block';
    if (countEl) countEl.textContent = visible + ' koleksi ditemukan';
  }

  if (formEl && isDummyMode) {
    formEl.addEventListener('submit', function (e) {
      e.preventDefault();
      filterRows();
    });
  }

  [qEl, catEl, statEl].forEach(el => {
    if (!el) return;
    el.addEventListener('input', filterRows);
    el.addEventListener('change', filterRows);
  });

  // Simulasi klik Pinjam saat belum terhubung ke database
  document.querySelectorAll('.pinjam-form').forEach(fm => {
  fm.addEventListener('submit', function (e) {
    e.preventDefault();
    const tr = fm.closest('tr');
    const judul = tr ? (tr.querySelector('.t')?.textContent?.trim() || 'Buku') : 'Buku';
    const badge = tr ? tr.querySelector('.status-badge') : null;
    const btn = fm.querySelector('button[type="submit"]');
    const today = new Date().toISOString().slice(0, 10);
    const dueDate = new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString().slice(0, 10);
    const kategoriText = tr ? (tr.children[1]?.textContent?.trim() || 'Koleksi') : 'Koleksi';

    const pendingKey = 'lentera_pending_loans';
    const existingPending = JSON.parse(localStorage.getItem(pendingKey) || '[]');
    existingPending.unshift({
      judul: judul,
      kode: kategoriText,
      tanggal_pinjam: today,
      jatuh_tempo: dueDate
    });
    localStorage.setItem(pendingKey, JSON.stringify(existingPending));

    if (tr) tr.dataset.stat = 'dipinjam';
    if (badge) {
      badge.textContent = 'Menunggu';
      badge.classList.remove('ok');
      badge.classList.add('wait');
    }
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Diajukan';
    }
    if (noticeEl) {
      noticeEl.textContent = 'Pengajuan peminjaman untuk "' + judul + '" berhasil dikirim dan menunggu persetujuan.';
      noticeEl.style.display = 'block';
    }
    filterRows();
       });
    });
  }
)();
</script>
<?= $this->endSection() ?>

