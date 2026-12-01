<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    public function index()
    {
        return view('admin/kategori_index', [
            'title' => 'Kategori Produk | KopiLoka Admin',
            'list'  => (new KategoriModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['nama' => 'required|min_length[3]|max_length[80]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama'));
        (new KategoriModel())->insert([
            'nama' => $nama,
            'slug' => url_title($nama, '-', true) . '-' . random_int(10, 99),
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori produk ditambahkan.');
    }

    public function delete(int $id)
    {
        try {
            (new KategoriModel())->delete($id);
            return redirect()->to('/admin/kategori')->with('success', 'Kategori dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori masih dipakai oleh produk aktif.');
        }
    }
}
