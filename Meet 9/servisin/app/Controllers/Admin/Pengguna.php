<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    public function index()
    {
        return view('admin/pengguna_index', [
            'title' => 'Kelola Pengguna | ServisIN Admin',
            'users' => (new UserModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        (new UserModel())->delete($id);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil dihapus.');
    }
}
