<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\ProdiModel;
use App\Models\UserModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        return view('admin/mahasiswa_index', [
            'title' => 'Data Mahasiswa | SIAKAD Admin',
            'list'  => (new MahasiswaModel())->withRelasi(),
        ]);
    }

    public function create()
    {
        return view('admin/mahasiswa_form', [
            'title' => 'Tambah Mahasiswa | SIAKAD Admin',
            'prodi' => (new ProdiModel())->findAll(),
            'dosen' => (new DosenModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nim'      => 'required|max_length[20]|is_unique[mahasiswa.nim]|is_unique[users.username]',
            'nama'     => 'required|max_length[100]',
            'prodi_id' => 'required|is_natural_no_zero',
            'angkatan' => 'required|integer|greater_than[2015]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nim  = trim((string) $this->request->getPost('nim'));
        $nama = trim((string) $this->request->getPost('nama'));
        $wali = $this->request->getPost('dosen_wali_id');

        $db = db_connect();
        $db->transStart();

        $userModel = new UserModel();
        $userModel->insert([
            'nama'     => $nama,
            'username' => $nim,
            'password' => password_hash($nim, PASSWORD_DEFAULT),
            'role'     => 'mahasiswa',
        ]);

        (new MahasiswaModel())->insert([
            'user_id'       => (int) $userModel->getInsertID(),
            'prodi_id'      => (int) $this->request->getPost('prodi_id'),
            'dosen_wali_id' => $wali ? (int) $wali : null,
            'nim'           => $nim,
            'nama'          => $nama,
            'angkatan'      => (int) $this->request->getPost('angkatan'),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
        ]);

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Transaksi gagal. Data mahasiswa batal disimpan.');
        }

        return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa ' . $nama . ' berhasil ditambahkan (login & password awal: ' . $nim . ').');
    }

    public function delete(int $id)
    {
        $mhs = (new MahasiswaModel())->find($id);
        if (! $mhs) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }
        (new UserModel())->delete((int) $mhs['user_id']);

        return redirect()->to('/admin/mahasiswa')->with('success', 'Data mahasiswa beserta akun berhasil dihapus.');
    }
}
