<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;
use App\Models\LoanModel;
use App\Models\UserModel;
use App\Models\FineModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookModel     = new BookModel();
        $categoryModel = new CategoryModel();
        $loanModel     = new LoanModel();
        $userModel     = new UserModel();
        $fineModel     = new FineModel();

        if (session()->get('peran') !== 'admin') {
            $userId = (int) session()->get('user_id');
            $member = $userModel->find($userId) ?? [
                'nama'          => session()->get('nama'),
                'nim'           => session()->get('nim'),
                'jenis_anggota' => session()->get('jenis_anggota'),
            ];
            $loans = $loanModel->getLoansWithRelations($userId);

            $activeLoans  = [];
            $pendingLoans = [];
            $historyLoans = [];
            $totalDenda   = 0;
            $terlambat    = 0;
            $jatuhTempoTerdekat = null;
            $today = date('Y-m-d');

            foreach ($loans as $loan) {
                if (($loan['status_bayar'] ?? null) === 'belum') {
                    $totalDenda += (int) ($loan['jumlah_denda'] ?? 0);
                }

                if ($loan['status'] === 'dipinjam') {
                    $loan['terlambat'] = $loan['jatuh_tempo'] < $today;
                    if ($loan['terlambat']) {
                        $terlambat++;
                    }
                    $activeLoans[] = $loan;

                    if ($jatuhTempoTerdekat === null || $loan['jatuh_tempo'] < $jatuhTempoTerdekat) {
                        $jatuhTempoTerdekat = $loan['jatuh_tempo'];
                    }
                } elseif ($loan['status'] === 'menunggu') {
                    $pendingLoans[] = $loan;
                } else {
                    $historyLoans[] = $loan;
                }
            }

            $configPerpus = config('Perpustakaan');
            $jenisAnggota = $member['jenis_anggota'] ?? 's1';
            $aturan = $configPerpus->aturanKeanggotaan[$jenisAnggota]
                ?? $configPerpus->aturanKeanggotaan['s1'];

            return view('dashboard/index', [
                'title'                 => 'Area Anggota',
                'member'                => $member,
                'active_loans'          => $activeLoans,
                'pending_loans'         => $pendingLoans,
                'history_loans'         => $historyLoans,
                'pinjaman_aktif_count'  => count($activeLoans),
                'kuota_maks'            => $aturan['max_buku'],
                'jatuh_tempo_terdekat'  => $jatuhTempoTerdekat ?? '-',
                'total_denda'           => $totalDenda,
                'terlambat_count'       => $terlambat,
            ]);
        }

        $data = [
            'title'          => 'Dashboard Perpustakaan',
            'total_books'    => $bookModel->countAll(),
            'total_category' => $categoryModel->countAll(),
            'total_users'    => $userModel->where('peran', 'anggota')->countAllResults(),
            'active_loans'   => $loanModel->where('status', 'dipinjam')->countAllResults(),
            'unpaid_fines'   => $fineModel->where('status_bayar', 'belum')->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}