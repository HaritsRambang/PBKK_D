<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FavoriteModel;
use App\Models\OrderModel;
use App\Models\ProdukModel;
use App\Models\ReviewModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (session()->get('role') === 'operator') return redirect()->to('/admin/pesanan?status=diproses');
        $orders     = (new OrderModel())->orderBy('id', 'DESC')->findAll();
        $produkList = (new ProdukModel())->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->orderBy('produk.id', 'ASC')
            ->findAll();
        $pembeli    = (new UserModel())->where('role', 'pembeli')->orderBy('id', 'DESC')->findAll(4);

        $omzet      = array_sum(array_map(static fn ($o) => in_array($o['status'], ['diproses', 'dikirim', 'selesai'], true) ? (int) $o['subtotal'] : 0, $orders));
        $selesai    = count(array_filter($orders, static fn ($o) => $o['status'] === 'selesai'));
        $perluVerif = count(array_filter($orders, static fn ($o) => $o['status'] === 'menunggu_verifikasi'));
        $stokTipis  = array_values(array_filter($produkList, static fn ($p) => (int) $p['stok'] <= 6));

        return view('admin/dashboard', [
            'title'       => 'Dashboard Workspace Store | ShopEase Admin',
            'omzet'       => $omzet,
            'totalOrder'  => count($orders),
            'totalFav'    => (new FavoriteModel())->countAllResults(),
            'totalReview' => (new ReviewModel())->countAllResults(),
            'selesai'     => $selesai,
            'perluVerif'  => $perluVerif,
            'totalProduk' => count($produkList),
            'produkTop'   => (new ProdukModel())->terlaris(),
            'pembeli'     => $pembeli,
            'orders'      => array_slice($orders, 0, 6),
            'stokTipis'   => $stokTipis,
        ]);
    }

    public function pelanggan()
    {
        return view('admin/pelanggan_index', [
            'title' => 'Pelanggan Terdaftar | ShopEase Admin',
            'users' => (new UserModel())->where('role', 'pembeli')->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function ulasan()
    {
        return view('admin/ulasan_index', [
            'title'   => 'Ulasan Pembeli | ShopEase Admin',
            'reviews' => (new ReviewModel())->terbaru(30),
        ]);
    }
}
