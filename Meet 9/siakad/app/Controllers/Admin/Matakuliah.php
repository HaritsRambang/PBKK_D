<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MatakuliahModel;
use App\Models\ProdiModel;

class Matakuliah extends BaseController
{
    public function index()
    {
        return view('admin/matakuliah_index', [
            'title' => 'Mata Kuliah | SIAKAD Admin',
            'list'  => (new MatakuliahModel())->withRelasi(),
            'prodi' => (new ProdiModel())->findAll(),
            'dosen' => (new DosenModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'kode'     => 'required|max_length[15]|is_unique[matakuliah.kode]',
            'nama'     => 'required|max_length[120]',
            'prodi_id' => 'required|is_natural_no_zero',
            'dosen_id' => 'required|is_natural_no_zero',
            'sks'      => 'required|integer|greater_than[0]|less_than_equal_to[6]',
            'semester' => 'required|integer|greater_than[0]|less_than_equal_to[8]',
            'kuota'    => 'required|integer|greater_than[0]',
            'jadwal'   => 'required|max_length[80]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MatakuliahModel())->insert([
            'kode'     => strtoupper(trim((string) $this->request->getPost('kode'))),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
            'dosen_id' => (int) $this->request->getPost('dosen_id'),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
            'kuota'    => (int) $this->request->getPost('kuota'),
            'jadwal'   => trim((string) $this->request->getPost('jadwal')),
        ]);

        return redirect()->to('/admin/matakuliah')->with('success', 'Mata kuliah baru berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        try {
            (new MatakuliahModel())->delete($id);
            return redirect()->to('/admin/matakuliah')->with('success', 'Mata kuliah berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/matakuliah')->with('error', 'Mata kuliah tidak bisa dihapus karena sudah diambil di KRS mahasiswa.');
        }
    }
}
