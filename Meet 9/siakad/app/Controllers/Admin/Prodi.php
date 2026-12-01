<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdiModel;

class Prodi extends BaseController
{
    public function index()
    {
        return view('admin/prodi_index', [
            'title' => 'Program Studi | SIAKAD Admin',
            'list'  => (new ProdiModel())->orderBy('kode', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['kode' => 'required|max_length[10]|is_unique[prodi.kode]', 'nama' => 'required|max_length[100]', 'fakultas' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ProdiModel())->insert([
            'kode'     => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'fakultas' => trim((string) $this->request->getPost('fakultas')),
        ]);

        return redirect()->to('/admin/prodi')->with('success', 'Program studi baru berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        try {
            (new ProdiModel())->delete($id);
            return redirect()->to('/admin/prodi')->with('success', 'Program studi berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/prodi')->with('error', 'Program studi masih digunakan oleh data dosen, mahasiswa, atau mata kuliah.');
        }
    }
}
