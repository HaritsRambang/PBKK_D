<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LayananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Layanan extends BaseController
{
    public function index()
    {
        $model  = new LayananModel();
        $q      = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $model->like('nama_layanan', $q)->orLike('kategori', $q);
        }

        return view('admin/layanan_index', [
            'title'  => 'Kelola Layanan | ServisIN Admin',
            'daftar' => $model->orderBy('id', 'DESC')->findAll(),
            'q'      => $q,
        ]);
    }

    public function create()
    {
        return view('admin/layanan_form', [
            'title'   => 'Tambah Layanan | ServisIN Admin',
            'layanan' => null,
        ]);
    }

    public function store()
    {
        $model = new LayananModel();
        $data  = [
            'nama_layanan' => trim((string) $this->request->getPost('nama_layanan')),
            'kategori'     => (string) $this->request->getPost('kategori'),
            'harga'        => (int) $this->request->getPost('harga'),
            'estimasi_jam' => (string) $this->request->getPost('estimasi_jam'),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
            'is_aktif'     => $this->request->getPost('is_aktif') ? 1 : 0,
        ];

        $file = $this->request->getFile('foto');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $this->validate(['foto' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]'])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $folder = FCPATH . 'uploads/layanan';
            if (! is_dir($folder)) {
                mkdir($folder, 0775, true);
            }
            $namaFoto = $file->getRandomName();
            $file->move($folder, $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $data['slug'] = $model->generateSlug($data['nama_layanan']);

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to('/admin/layanan')->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $layanan = (new LayananModel())->find($id);
        if ($layanan === null) {
            throw new PageNotFoundException('Layanan tidak ditemukan.');
        }

        return view('admin/layanan_form', [
            'title'   => 'Ubah Layanan | ServisIN Admin',
            'layanan' => $layanan,
        ]);
    }

    public function update(int $id)
    {
        $model   = new LayananModel();
        $layanan = $model->find($id);
        if ($layanan === null) {
            throw new PageNotFoundException('Layanan tidak ditemukan.');
        }

        $data = [
            'nama_layanan' => trim((string) $this->request->getPost('nama_layanan')),
            'kategori'     => (string) $this->request->getPost('kategori'),
            'harga'        => (int) $this->request->getPost('harga'),
            'estimasi_jam' => (string) $this->request->getPost('estimasi_jam'),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
            'is_aktif'     => $this->request->getPost('is_aktif') ? 1 : 0,
        ];

        $file     = $this->request->getFile('foto');
        $fotoBaru = null;
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $this->validate(['foto' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]'])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $folder = FCPATH . 'uploads/layanan';
            if (! is_dir($folder)) {
                mkdir($folder, 0775, true);
            }
            $fotoBaru = $file->getRandomName();
            $file->move($folder, $fotoBaru);
            $data['foto'] = $fotoBaru;
        }

        $data['slug'] = $model->generateSlug($data['nama_layanan'], $id);

        if (! $model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        if ($fotoBaru !== null && ! empty($layanan['foto']) && is_file(FCPATH . 'uploads/layanan/' . $layanan['foto'])) {
            @unlink(FCPATH . 'uploads/layanan/' . $layanan['foto']);
        }

        return redirect()->to('/admin/layanan')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model   = new LayananModel();
        $layanan = $model->find($id);
        if ($layanan === null) {
            throw new PageNotFoundException('Layanan tidak ditemukan.');
        }

        try {
            $model->delete($id);
            if (! empty($layanan['foto']) && is_file(FCPATH . 'uploads/layanan/' . $layanan['foto'])) {
                @unlink(FCPATH . 'uploads/layanan/' . $layanan['foto']);
            }
            return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/layanan')->with('error', 'Layanan tidak dapat dihapus karena masih digunakan pada riwayat booking.');
        }
    }
}
