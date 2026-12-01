<?php

namespace App\Controllers;

use App\Models\LayananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Layanan extends BaseController
{
    public function index()
    {
        $model    = new LayananModel();
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = trim((string) $this->request->getGet('kategori'));

        $model->where('is_aktif', 1);

        if ($q !== '') {
            $model->groupStart()
                ->like('nama_layanan', $q)
                ->orLike('deskripsi', $q)
                ->groupEnd();
        }
        if ($kategori !== '') {
            $model->where('kategori', $kategori);
        }

        $daftar = $model->orderBy('nama_layanan', 'ASC')->paginate(6, 'layanan');

        return view('layanan/index', [
            'title'    => 'Daftar Layanan Servis | ServisIN',
            'daftar'   => $daftar,
            'pager'    => $model->pager,
            'q'        => $q,
            'kategori' => $kategori,
        ]);
    }

    public function detail(string $slug)
    {
        $layanan = (new LayananModel())->where('slug', $slug)->where('is_aktif', 1)->first();

        if ($layanan === null) {
            throw new PageNotFoundException('Layanan "' . $slug . '" tidak ditemukan.');
        }

        return view('layanan/detail', [
            'title'   => $layanan['nama_layanan'] . ' | ServisIN',
            'layanan' => $layanan,
        ]);
    }
}
