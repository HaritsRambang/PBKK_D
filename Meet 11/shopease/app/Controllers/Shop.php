<?php

namespace App\Controllers;

use App\Models\FavoriteModel;
use App\Models\KategoriModel;
use App\Models\OrderModel;
use App\Models\ProdukModel;
use App\Models\ReviewModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Shop extends BaseController
{
    public function home()
    {
        $produkModel = new ProdukModel();
        $unggulan    = $produkModel->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->where('produk.is_aktif', 1)
            ->orderBy('produk.id', 'DESC')
            ->findAll(6);

        $favIds = session()->get('user_id')
            ? (new FavoriteModel())->idsByUser((int) session()->get('user_id'))
            : [];

        return view('shop/home', [
            'title'         => 'ShopEase | Belajar, Bekerja, Berkarya',
            'unggulan'      => $unggulan,
            'terlaris' => (new ProdukModel())->terlaris(),
            'totalProduk'   => $produkModel->where('is_aktif', 1)->countAllResults(),
            'totalFavorit'  => (new FavoriteModel())->countAllResults(),
            'totalPesanan'  => (new OrderModel())->countAllResults(),
            'ulasanTerbaru' => (new ReviewModel())->terbaru(3),
            'kategoriList'  => (new KategoriModel())->findAll(),
            'favIds'        => $favIds,
        ]);
    }

    public function katalog()
    {
        $model    = new ProdukModel();
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = (int) $this->request->getGet('kategori');
        $jenis    = trim((string) $this->request->getGet('jenis'));
        $urut     = trim((string) $this->request->getGet('urut'));

        $model->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->where('produk.is_aktif', 1);

        if ($q !== '') {
            $model->groupStart()
                ->like('produk.nama', $q)
                ->orLike('produk.merek', $q)
                ->orLike('produk.spesifikasi', $q)
                ->groupEnd();
        }
        if ($kategori > 0) {
            $model->where('produk.kategori_id', $kategori);
        }
        if ($jenis !== '') {
            $model->where('produk.jenis_produk', $jenis);
        }

        match ($urut) {
            'termurah' => $model->orderBy('produk.harga', 'ASC'),
            'termahal' => $model->orderBy('produk.harga', 'DESC'),
            default    => $model->orderBy('produk.id', 'DESC'),
        };

        $favIds = session()->get('user_id')
            ? (new FavoriteModel())->idsByUser((int) session()->get('user_id'))
            : [];

        return view('shop/katalog', [
            'title'        => 'Katalog Perlengkapan Produktif | ShopEase',
            'daftar'       => $model->paginate(9, 'produk'),
            'pager'        => $model->pager,
            'kategoriList' => (new KategoriModel())->findAll(),
            'q'            => $q,
            'kategori'     => $kategori,
            'jenis'        => $jenis,
            'urut'         => $urut,
            'favIds'       => $favIds,
        ]);
    }

    public function detail(string $slug)
    {
        $produk = (new ProdukModel())
            ->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->where('produk.slug', $slug)
            ->where('produk.is_aktif', 1)
            ->first();

        if (! $produk) {
            throw new PageNotFoundException('Produk "' . $slug . '" tidak ditemukan.');
        }

        $reviews  = (new ReviewModel())->forProduk((int) $produk['id']);
        $avgRate  = $reviews !== [] ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : 0.0;
        $isFav    = session()->get('user_id')
            ? in_array((int) $produk['id'], (new FavoriteModel())->idsByUser((int) session()->get('user_id')), true)
            : false;

        return view('shop/detail', [
            'title'   => $produk['nama'] . ' | ShopEase',
            'produk'  => $produk,
            'reviews' => $reviews,
            'avgRate' => $avgRate,
            'isFav'   => $isFav,
        ]);
    }

    public function favorit()
    {
        $userId = (int) session()->get('user_id');
        $items  = (new ProdukModel())
            ->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->join('favorites', 'favorites.produk_id = produk.id')
            ->where('favorites.user_id', $userId)
            ->orderBy('favorites.id', 'DESC')
            ->findAll();

        return view('shop/favorit', [
            'title' => 'Favorit Saya Saya | ShopEase',
            'items' => $items,
        ]);
    }

    public function toggleFavorit(int $produkId)
    {
        $userId = (int) session()->get('user_id');
        $model  = new FavoriteModel();
        $exists = $model->where(['user_id' => $userId, 'produk_id' => $produkId])->first();

        if ($exists) {
            $model->delete((int) $exists['id']);
            return redirect()->back()->with('success', 'Produk dihapus dari daftar favorit.');
        }

        $model->insert([
            'user_id'    => $userId,
            'produk_id'  => $produkId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Produk disimpan ke daftar favorit.');
    }

    public function simpanUlasan(int $produkId)
    {
        $rules = [
            'rating'   => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'komentar' => 'required|min_length[6]|max_length[500]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Rating (1-5) dan ulasan minimal 6 karakter wajib diisi.');
        }

        (new ReviewModel())->insert([
            'user_id'    => (int) session()->get('user_id'),
            'produk_id'  => $produkId,
            'rating'     => (int) $this->request->getPost('rating'),
            'komentar'   => trim((string) $this->request->getPost('komentar')),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }
}
