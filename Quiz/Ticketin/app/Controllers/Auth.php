<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login(): string
    {
        return view('auth/login', ['title' => 'Masuk — TIKETIN']);
    }

    public function attemptLogin()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user = db_connect()->table('users u')
            ->select('u.id, u.name, u.email, u.password, u.status, r.role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $email)
            ->get()->getRowArray();

        if ($user === null || $user['status'] !== 'active' || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak cocok.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id' => (int) $user['id'],
            'name'    => $user['name'],
            'email'   => $user['email'],
            'role'    => $user['role_name'],
        ]);

        return redirect()->to($user['role_name'] === 'admin' ? site_url('admin') : site_url('/'));
    }

    public function register(): string
    {
        return view('auth/register', ['title' => 'Buat akun — TIKETIN']);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'                  => 'required|min_length[2]|max_length[100]',
            'email'                 => 'required|valid_email|max_length[190]|is_unique[users.email]',
            'password'              => 'required|min_length[8]|max_length[72]',
            'password_confirmation' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = db_connect()->table('roles')->where('role_name', 'customer')->get()->getRowArray();
        if ($role === null) {
            throw new \RuntimeException('Role customer belum tersedia. Jalankan migration dan seeder terlebih dahulu.');
        }

        db_connect()->table('users')->insert([
            'role_id'    => $role['id'],
            'name'       => trim((string) $this->request->getPost('name')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'     => 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('login'))->with('success', 'Akun siap digunakan. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('/'))->with('success', 'Kamu sudah keluar.');
    }
}
