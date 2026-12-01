<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\ProdiModel;
use App\Models\UserModel;

class Dosen extends BaseController
{
    public function index()
    {
        return view('admin/dosen_index', [
            'title' => 'Data Dosen | SIAKAD Admin',
            'list'  => (new DosenModel())->withProdi(),
            'prodi' => (new ProdiModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nidn'     => 'required|max_length[20]|is_unique[dosen.nidn]',
            'username' => 'required|alpha_numeric|max_length[50]|is_unique[users.username]',
            'nama'     => 'required|max_length[100]',
            'prodi_id' => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transStart();

        $userModel = new UserModel();
        $userModel->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => trim((string) $this->request->getPost('username')),
            'password' => password_hash('dosen123', PASSWORD_DEFAULT),
            'role'     => 'dosen',
        ]);

        (new DosenModel())->insert([
            'user_id'  => (int) $userModel->getInsertID(),
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'nidn'     => trim((string) $this->request->getPost('nidn')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'keahlian' => trim((string) $this->request->getPost('keahlian')),
        ]);

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data dosen.');
        }

        return redirect()->to('/admin/dosen')->with('success', 'Dosen berhasil ditambahkan (password awal: dosen123).');
    }

    public function delete(int $id)
    {
        $dosen = (new DosenModel())->find($id);
        if (! $dosen) {
            return redirect()->to('/admin/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }
        try {
            (new UserModel())->delete((int) $dosen['user_id']);
            return redirect()->to('/admin/dosen')->with('success', 'Data dosen dan akun berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/dosen')->with('error', 'Dosen masih mengampu mata kuliah aktif.');
        }
    }
}
