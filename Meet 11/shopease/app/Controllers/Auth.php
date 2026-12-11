<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(in_array(session()->get('role'), ['admin', 'operator'], true) ? '/admin/dashboard' : '/pesanan');
        }

        return view('auth/login', ['title' => 'Masuk | ShopEase']);
    }

    public function attemptLogin()
    {
        $identity = $this->postText('identity');
        $password = $this->postText('password', false);
        $user = $identity !== '' && strlen($identity) <= 150
            ? (new UserModel())->findActiveByIdentity($identity)
            : null;

        if (!$user || strlen($password) > 72 || str_contains($password, "\0") || !password_verify($password, $user['password'])) {
            return redirect()->to('/login')->with('identity', $identity)->with('error', 'Email, username lama, atau kata sandi tidak sesuai.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id'  => (int) $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
            'auth_version' => (int) $user['auth_version'],
        ]);

        $tujuan = session()->get('redirect_after_login');
        session()->remove('redirect_after_login');
        if ($user['role'] === 'pembeli' && is_string($tujuan) && str_starts_with($tujuan, base_url())) {
            return redirect()->to((string) $tujuan);
        }

        return redirect()->to(in_array($user['role'], ['admin', 'operator'], true) ? '/admin/dashboard' : '/katalog');
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Daftar Pembeli | ShopEase']);
    }

    public function attemptRegister()
    {
        $fields = [
            'nama' => $this->postText('nama'),
            'username' => $this->postText('username'),
            'email' => strtolower($this->postText('email')),
            'no_hp' => $this->postText('no_hp'),
        ];
        $password = $this->postText('password', false);
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|alpha_numeric|min_length[3]|max_length[50]|is_unique[users.username]',
            'email' => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'no_hp' => 'permit_empty|min_length[9]|max_length[20]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        $this->validateData($fields + ['password' => $password, 'password_confirm' => $this->postText('password_confirm', false)], $rules, [
            'email' => ['is_unique' => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi kata sandi tidak sama.'],
        ]);
        $errors = $this->validator->getErrors();
        if (strlen($password) > 72 || str_contains($password, "\0")) {
            $errors['password'] = 'Kata sandi harus paling banyak 72 byte dan tidak boleh mengandung karakter NUL.';
        }
        if ($errors) {
            return redirect()->to('/register')->with('register_fields', $fields)->with('errors', $errors);
        }

        $fields['no_hp'] = $fields['no_hp'] !== '' ? $fields['no_hp'] : null;
        try {
            $id = (new UserModel())->insert($fields + ['password' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'pembeli']);
        } catch (DatabaseException $e) {
            if ((int) $e->getCode() !== 1062) {
                throw $e;
            }
            $id = false;
        }
        if (!$id) {
            return redirect()->to('/register')->with('register_fields', $fields)->with('error', 'Pendaftaran gagal. Periksa apakah email atau username sudah dipakai.');
        }

        return redirect()->to('/login')->with('success', 'Akun pembeli berhasil dibuat. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda telah keluar.');
    }

    private function postText(string $key, bool $trim = true): string
    {
        $value = $this->request->getPost($key);
        if (!is_string($value)) {
            return '';
        }
        return $trim ? trim($value) : $value;
    }
}
