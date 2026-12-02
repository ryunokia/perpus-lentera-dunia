<?php

namespace App\Controllers;

use App\Models\FineModel;

class FineController extends BaseController
{
    public function index()
    {
        $fineModel = new FineModel();
        $userId    = session()->get('peran') === 'admin' ? null : session()->get('user_id');

        return view('fines/index', [
            'title' => 'Data Denda Keterlambatan',
            'fines' => $fineModel->getFinesDetail($userId),
        ]);
    }

    public function pay($id)
    {
        $fineModel = new FineModel();
        $fineModel->update($id, ['status_bayar' => 'lunas']);

        return redirect()->to('/fines')->with('success', 'Status denda diperbarui menjadi LUNAS.');
    }
}