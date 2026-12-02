<?php

namespace App\Controllers;

use App\Models\LoanModel;
use App\Models\BookModel;
use App\Models\UserModel;
use App\Models\FineModel;
use Config\Perpustakaan;

class LoanController extends BaseController
{
    protected LoanModel $loanModel;
    protected BookModel $bookModel;
    protected UserModel $userModel;
    protected FineModel $fineModel;
    protected Perpustakaan $configPerpus;

    public function __construct()
    {
        $this->loanModel    = new LoanModel();
        $this->bookModel    = new BookModel();
        $this->userModel    = new UserModel();
        $this->fineModel    = new FineModel();
        $this->configPerpus = config('Perpustakaan');
    }

    public function index()
    {
        $isAdmin = session()->get('peran') === 'admin';
        $userId  = $isAdmin ? null : (int) session()->get('user_id');

        return view('loans/index', [
            'title'        => $isAdmin ? 'Kelola Peminjaman' : 'Peminjaman Saya',
            'loans'        => $this->loanModel->getLoansWithRelations($userId),
            'overdueLoans' => $this->loanModel->getOverdueLoans($userId, $this->configPerpus->tarifDendaPerHari),
        ]);
    }

    // UC-03a: Pengajuan Peminjaman (Anggota / Admin)
    public function store()
    {
        $isAdmin    = session()->get('peran') === 'admin';
        $penggunaId = $isAdmin && $this->request->getPost('pengguna_id')
            ? (int) $this->request->getPost('pengguna_id')
            : (int) session()->get('user_id');
        $bukuId     = (int) $this->request->getPost('buku_id');

        $user = $this->userModel->find($penggunaId);
        $book = $this->bookModel->find($bukuId);

        if (!$user || !$book) {
            return redirect()->back()->with('error', 'Data anggota atau buku tidak valid.');
        }

        // 1. Validasi stok buku tersedia
        if ($book['stok'] < 1) {
            return redirect()->back()->with('error', 'Peminjaman ditolak: stok buku sedang habis.');
        }

        // 2. Validasi anggota tidak memiliki pinjaman terlambat (UC-03)
        $punyaTerlambat = $this->loanModel
            ->where('pengguna_id', $penggunaId)
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali IS NULL', null, false)
            ->where('jatuh_tempo <', date('Y-m-d'))
            ->countAllResults();

        if ($punyaTerlambat > 0) {
            return redirect()->back()->with('error', 'Peminjaman ditolak: Anda masih memiliki pinjaman yang melewati jatuh tempo.');
        }

        // 3. Validasi batas maksimal jumlah buku sesuai jenis_anggota (Tabel 1.2)
        $aturan      = $this->configPerpus->aturanKeanggotaan[$user['jenis_anggota']] ?? $this->configPerpus->aturanKeanggotaan['s1'];
        $pinjamAktif = $this->loanModel
            ->where('pengguna_id', $penggunaId)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->countAllResults();

        if ($pinjamAktif >= $aturan['max_buku']) {
            return redirect()->back()->with('error', "Peminjaman ditolak: batas maksimal {$aturan['max_buku']} eksemplar untuk anggota {$aturan['label']} telah tercapai.");
        }

        $tglPinjam  = date('Y-m-d');
        $jatuhTempo = date('Y-m-d', strtotime("+{$aturan['masa_pinjam_hari']} days"));

        $this->loanModel->save([
            'pengguna_id'         => $penggunaId,
            'buku_id'             => $bukuId,
            'tanggal_pinjam'      => $tglPinjam,
            'jatuh_tempo'         => $jatuhTempo,
            'jumlah_perpanjangan' => 0,
            'status'              => 'menunggu',
        ]);

        return redirect()->to('/loans')->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.');
    }

    // UC-03b & UC-03d: Admin Menyetujui Peminjaman -> Stok Berkurang Otomatis
    public function approve(int $id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $loan = $this->loanModel->find($id);
        if (!$loan || $loan['status'] !== 'menunggu') {
            return redirect()->back()->with('error', 'Status peminjaman tidak valid.');
        }

        $book = $this->bookModel->find($loan['buku_id']);
        if (!$book || $book['stok'] < 1) {
            return redirect()->back()->with('error', 'Gagal menyetujui: stok buku sudah habis.');
        }

        $user       = $this->userModel->find($loan['pengguna_id']);
        $aturan     = $this->configPerpus->aturanKeanggotaan[$user['jenis_anggota']];
        $tglPinjam  = date('Y-m-d');
        $jatuhTempo = date('Y-m-d', strtotime("+{$aturan['masa_pinjam_hari']} days"));

        // Update status & jatuh tempo dihitung sejak tanggal disetujui
        $this->loanModel->update($id, [
            'tanggal_pinjam' => $tglPinjam,
            'jatuh_tempo'    => $jatuhTempo,
            'status'         => 'dipinjam',
        ]);

        // Kurangi stok buku secara atomik
        $this->bookModel->update($book['id'], [
            'stok' => $book['stok'] - 1,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan transaksi database.');
        }

        return redirect()->to('/loans')->with('success', 'Peminjaman disetujui dan stok buku otomatis berkurang.');
    }

    public function reject(int $id)
    {
        $this->loanModel->update($id, ['status' => 'ditolak']);
        return redirect()->to('/loans')->with('success', 'Pengajuan peminjaman ditolak.');
    }

    // UC-03e: Perpanjang Pinjaman (Maksimal 1 kali, khusus S.1 & S.2 sesuai Tabel 1.2)
    public function extend(int $id)
    {
        $loan = $this->loanModel->find($id);
        if (!$loan || $loan['status'] !== 'dipinjam') {
            return redirect()->back()->with('error', 'Hanya buku yang sedang dipinjam yang dapat diperpanjang.');
        }

        $user   = $this->userModel->find($loan['pengguna_id']);
        $aturan = $this->configPerpus->aturanKeanggotaan[$user['jenis_anggota']];

        if (!$aturan['bisa_perpanjang']) {
            return redirect()->back()->with('error', "Keanggotaan {$aturan['label']} tidak memiliki fasilitas perpanjangan.");
        }

        if ($loan['jumlah_perpanjangan'] >= 1) {
            return redirect()->back()->with('error', 'Perpanjangan hanya dapat dilakukan maksimal 1 kali.');
        }

        if (date('Y-m-d') > $loan['jatuh_tempo']) {
            return redirect()->back()->with('error', 'Buku yang sudah melewati jatuh tempo tidak dapat diperpanjang.');
        }

        $jatuhTempoBaru = date('Y-m-d', strtotime($loan['jatuh_tempo'] . " +{$aturan['hari_perpanjang']} days"));

        $this->loanModel->update($id, [
            'jatuh_tempo'         => $jatuhTempoBaru,
            'jumlah_perpanjangan' => $loan['jumlah_perpanjangan'] + 1,
        ]);

        return redirect()->to('/loans')->with('success', "Masa peminjaman berhasil diperpanjang {$aturan['hari_perpanjang']} hari hingga {$jatuhTempoBaru}.");
    }

    // UC-03c & UC-03d: Catat Pengembalian -> Stok Bertambah & Hitung Denda Otomatis
    public function returnBook(int $id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $loan = $this->loanModel->find($id);
        if (!$loan || $loan['status'] !== 'dipinjam') {
            return redirect()->back()->with('error', 'Transaksi peminjaman tidak valid atau sudah dikembalikan.');
        }

        $book       = $this->bookModel->find($loan['buku_id']);
        $tglKembali = date('Y-m-d');

        // 1. Update status peminjaman
        $this->loanModel->update($id, [
            'tanggal_kembali' => $tglKembali,
            'status'          => 'dikembalikan',
        ]);

        // 2. Tambah stok buku kembali
        $this->bookModel->update($book['id'], [
            'stok' => $book['stok'] + 1,
        ]);

        // 3. Hitung denda otomatis jika tanggal_kembali > jatuh_tempo
        $pesanDenda = '';
        if (strtotime($tglKembali) > strtotime($loan['jatuh_tempo'])) {
            $hariTerlambat = (int) floor((strtotime($tglKembali) - strtotime($loan['jatuh_tempo'])) / 86400);
            $jumlahDenda   = $hariTerlambat * $this->configPerpus->tarifDendaPerHari;

            $this->fineModel->save([
                'peminjaman_id'  => $id,
                'hari_terlambat' => $hariTerlambat,
                'jumlah_denda'   => $jumlahDenda,
                'status_bayar'   => 'belum',
            ]);

            $pesanDenda = " Terlambat {$hariTerlambat} hari dengan denda Rp" . number_format($jumlahDenda, 0, ',', '.') . '.';
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memproses pengembalian buku.');
        }

        return redirect()->to('/loans')->with('success', 'Pengembalian buku tercatat dan stok otomatis bertambah.' . $pesanDenda);
    }
}