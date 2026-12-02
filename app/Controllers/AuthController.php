<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $userModel = new UserModel();
        $loginId   = $this->request->getPost('login_id'); // Bisa Email atau NIM
        $password  = $this->request->getPost('kata_sandi');

        $user = $userModel->where('email', $loginId)
                          ->orWhere('nim', $loginId)
                          ->first();

        if ($user && password_verify($password, $user['kata_sandi'])) {
            session()->set([
                'user_id'       => $user['id'],
                'nama'          => $user['nama'],
                'email'         => $user['email'],
                'nim'           => $user['nim'],
                'jenis_anggota' => $user['jenis_anggota'],
                'peran'         => $user['peran'],
                'logged_in'     => true,
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Email/NIM atau kata sandi salah.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'          => 'required|min_length[3]|max_length[100]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'nim'           => 'required|is_unique[users.nim]',
            'jenis_anggota' => 'required|in_list[s1,s1_skripsi,s2,s2_skripsi]',
            'kata_sandi'    => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->save([
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'nim'           => $this->request->getPost('nim'),
            'jenis_anggota' => $this->request->getPost('jenis_anggota'),
            'kata_sandi'    => password_hash($this->request->getPost('kata_sandi'), PASSWORD_DEFAULT),
            'peran'         => 'anggota',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}