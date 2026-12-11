<?php
namespace App\Controllers;

use App\Models\UserModel;

class Akun extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));
        if (!$user) return redirect()->to('/login');
        return view('auth/akun', ['title' => 'Keamanan Akun | ShopEase', 'user' => $user]);
    }

    public function password()
    {
        $model = new UserModel();
        $user = $model->find((int) session()->get('user_id'));
        $current = $this->request->getPost('password_lama');
        if (!$user || !is_string($current) || strlen($current) > 72 || str_contains($current, "\0")
            || !password_verify($current, $user['password'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }
        $new = $this->request->getPost('password_baru');
        if (!is_string($new) || strlen($new) > 72 || str_contains($new, "\0")
            || !$this->validate(['password_baru' => 'required|min_length[8]', 'konfirmasi' => 'required|matches[password_baru]'])) {
            return redirect()->back()->with('error', 'Kata sandi baru minimal 8 karakter dan konfirmasinya harus sama.');
        }
        if (password_verify($new, $user['password'])) return redirect()->back()->with('error', 'Gunakan kata sandi yang berbeda.');
        if (!$model->changePassword($user, $new)) {
            return redirect()->to('/akun')->with('error', 'Kata sandi belum diperbarui. Silakan coba lagi.');
        }
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Kata sandi diperbarui. Silakan masuk kembali.');
    }
}
