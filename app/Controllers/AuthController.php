<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // Batas percobaan login: 5 kali per 60 detik untuk setiap kombinasi IP + ID login
    private const LOGIN_MAX_ATTEMPTS = 5;
    private const LOGIN_WINDOW       = 60;

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $rules = [
            'login_id'   => 'required|max_length[100]',
            'kata_sandi' => 'required',
        ];
        $messages = [
            'login_id'   => ['required' => 'ID anggota (NIM) wajib diisi.'],
            'kata_sandi' => ['required' => 'Kata sandi wajib diisi.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $loginId  = trim((string) $this->request->getPost('login_id')); // NIM (atau email)
        $password = (string) $this->request->getPost('kata_sandi');

        // Pembatasan percobaan login (anti brute-force)
        $throttleKey = 'login_' . md5($this->request->getIPAddress() . '|' . strtolower($loginId));
        if (!service('throttler')->check($throttleKey, self::LOGIN_MAX_ATTEMPTS, self::LOGIN_WINDOW)) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.');
        }

        $userModel = new UserModel();
        // KODE BENAR
        $user = $userModel->groupStart()
                            ->where('email', $loginId)
                            ->orWhere('nim', $loginId)
                            ->groupEnd()
                            ->first();

        // password_verify tetap dijalankan walau akun tidak ada,
        // supaya waktu respons tidak membocorkan keberadaan akun.
        $hash  = $user['kata_sandi'] ?? '$2y$10$ke/Y9yB62GqigIXYyL.CduQ2HYQKZWVaT52P8gb6RZNR5wCuVcpTe';
        $valid = password_verify($password, $hash);

        if ($user && $valid) {
            // Cegah session fixation: ganti ID session setelah login berhasil
            session()->regenerate(true);

            session()->set([
                'user_id'       => $user['id'],
                'nama'          => $user['nama'],
                'email'         => $user['email'],
                'nim'           => $user['nim'],
                'jenis_anggota' => $user['jenis_anggota'],
                'peran'         => $user['peran'],
                'logged_in'     => true,
            ]);

            // Perbarui hash jika algoritma default PHP sudah berubah
            if (password_needs_rehash($user['kata_sandi'], PASSWORD_DEFAULT)) {
                $userModel->update($user['id'], ['kata_sandi' => password_hash($password, PASSWORD_DEFAULT)]);
            }

            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Email/NIM atau kata sandi salah.');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function attemptRegister()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $rules = [
            'nama'          => 'required|min_length[3]|max_length[100]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'nim'           => 'required|is_unique[users.nim]',
            'jenis_anggota' => 'required|in_list[s1,s1_skripsi,s2,s2_tesis]',
            'kata_sandi'    => 'required|min_length[6]',
        ];
        $messages = [
            'nama'          => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email'         => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'nim'           => [
                'required'    => 'ID anggota (NIM) wajib diisi.',
                'regex_match' => 'NIM hanya boleh berisi huruf, angka, titik, dan strip.',
                'is_unique'   => 'ID anggota (NIM) sudah terdaftar.',
            ],
            'jenis_anggota' => [
                'required' => 'Jenis keanggotaan wajib dipilih.',
                'in_list'  => 'Jenis keanggotaan tidak valid.',
            ],
            'kata_sandi'    => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 6 karakter.',
            ],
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