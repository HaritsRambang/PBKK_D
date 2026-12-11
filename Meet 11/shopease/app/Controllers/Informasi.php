<?php
namespace App\Controllers;
class Informasi extends BaseController
{
    public function tentang()
    {
        return view('shop/informasi', ['title'=>'Tentang ShopEase','heading'=>'Ruang yang rapi. Ide yang mengalir.', 'text'=>'ShopEase menyediakan perlengkapan belajar dan meja kerja: alat tulis, aksesori digital, dan kebutuhan ruang produktif. Pembeli memilih barang dan varian, admin memverifikasi transfer, lalu operator menyiapkan pengiriman.']);
    }
    public function kontak()
    {
        return view('shop/informasi', ['title'=>'Kontak ShopEase','heading'=>'Kami siap membantu.', 'text'=>'Layanan demo: halo@shopease.test, Senin–Sabtu pukul 09.00–17.00 WIB. ShopEase adalah proyek pembelajaran PBKK. Kontak, rekening, dan transaksi di aplikasi merupakan data simulasi.']);
    }
}
