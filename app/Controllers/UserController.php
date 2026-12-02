<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('users/index', [
            'title' => 'Manajemen Pengguna',
            'users' => $this->userModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('users/create', ['title' => 'Tambah Pengguna']);
    }

    public function store()
    {
        $rules = [
            'nama'          => 'required|min_length[3]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'nim'           => 'required|is_unique[users.nim]',
            'kata_sandi'    => 'required|min_length[6]',
            'jenis_anggota' => 'required|in_list[s1,s1_skripsi,s2,s2_skripsi]',
            'peran'         => 'required|in_list[anggota,admin]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'nim'           => $this->request->getPost('nim'),
            'kata_sandi'    => password_hash($this->request->getPost('kata_sandi'), PASSWORD_DEFAULT),
            'jenis_anggota' => $this->request->getPost('jenis_anggota'),
            'peran'         => $this->request->getPost('peran'),
        ]);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('users/edit', [
            'title' => 'Edit Pengguna',
            'user'  => $this->userModel->find($id),
        ]);
    }

    public function update($id)
    {
        $rules = [
            'nama'          => 'required|min_length[3]',
            'email'         => "required|valid_email|is_unique[users.email,id,{$id}]",
            'nim'           => "required|is_unique[users.nim,id,{$id}]",
            'jenis_anggota' => 'required|in_list[s1,s1_skripsi,s2,s2_skripsi]',
            'peran'         => 'required|in_list[anggota,admin]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'nim'           => $this->request->getPost('nim'),
            'jenis_anggota' => $this->request->getPost('jenis_anggota'),
            'peran'         => $this->request->getPost('peran'),
        ];

        if ($this->request->getPost('kata_sandi')) {
            $data['kata_sandi'] = password_hash($this->request->getPost('kata_sandi'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        return redirect()->to('/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}