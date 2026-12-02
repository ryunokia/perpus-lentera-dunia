<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = (new UserModel())->find($session->get('user_id'));

        // Akun sudah dihapus dari database -> session tidak lagi valid.
        if (!$user) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Sesi tidak valid. Silakan login kembali.');
        }

        // Sinkronkan data session dengan database (mis. peran diubah admin).
        $session->set([
            'nama'          => $user['nama'],
            'email'         => $user['email'],
            'nim'           => $user['nim'],
            'jenis_anggota' => $user['jenis_anggota'],
            'peran'         => $user['peran'],
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Halaman terproteksi tidak boleh disimpan cache browser,
        // supaya tombol "Back" setelah logout tidak menampilkan halaman lama.
        return $response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache');
    }
}