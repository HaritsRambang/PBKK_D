<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard');
        }

        return view('auth/login', ['title' => 'Masuk | ServisIN']);
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan kata sandi wajib diisi.');
        }

        $user = (new UserModel())->findByUsername($username);
        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau kata sandi tidak sesuai.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id'  => (int) $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);

        $tujuan = session()->get('redirect_after_login');
        session()->remove('redirect_after_login');

        if ($tujuan && str_starts_with((string) $tujuan, base_url())) {
            return redirect()->to((string) $tujuan);
        }

        return redirect()->to($user['role'] === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/pelanggan/dashboard');
        }

        return view('auth/register', ['title' => 'Daftar Akun Pelanggan | ServisIN']);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|alpha_numeric|min_length[3]|max_length[50]|is_unique[users.username]',
            'no_hp'    => 'required|min_length[9]|max_length[20]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'no_hp'    => trim((string) $this->request->getPost('no_hp')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'pelanggan',
        ]);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil. Silakan masuk dengan akun baru Anda.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda telah keluar dari sesi.');
    }
}
