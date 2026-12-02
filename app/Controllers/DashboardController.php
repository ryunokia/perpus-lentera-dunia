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