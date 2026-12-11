<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);
$routes->get('/', 'Shop::home', ['as' => 'home']);
$routes->get('tentang', 'Informasi::tentang', ['as' => 'get.tentang']);
$routes->get('kontak', 'Informasi::kontak', ['as' => 'get.kontak']);
$routes->get('katalog', 'Shop::katalog', ['as' => 'get.katalog']);
$routes->get('produk/(:segment)', 'Shop::detail/$1', ['as' => 'get.produk.segment']);

// Keranjang
$routes->get('keranjang', 'Cart::index', ['filter' => ['auth', 'role:pembeli'], 'as' => 'get.keranjang']);
$routes->post('keranjang/tambah', 'Cart::add', ['filter' => ['auth', 'role:pembeli'], 'as' => 'post.keranjang.tambah']);
$routes->post('keranjang/ubah', 'Cart::update', ['filter' => ['auth', 'role:pembeli'], 'as' => 'post.keranjang.ubah']);
$routes->post('keranjang/hapus/(:num)', 'Cart::remove/$1', ['filter' => ['auth', 'role:pembeli'], 'as' => 'post.keranjang.hapus.num']);

// Auth
$routes->get('login', 'Auth::login', ['filter' => 'guest', 'as' => 'get.login']);
$routes->post('login', 'Auth::attemptLogin', ['filter' => 'guest', 'as' => 'post.login']);
$routes->get('register', 'Auth::register', ['filter' => 'guest', 'as' => 'get.register']);
$routes->post('register', 'Auth::attemptRegister', ['filter' => 'guest', 'as' => 'post.register']);
$routes->post('logout', 'Auth::logout', ['filter' => 'auth', 'as' => 'post.logout']);
$routes->get('akun', 'Akun::index', ['filter' => 'auth', 'as' => 'akun.index']);
$routes->post('akun/password', 'Akun::password', ['filter' => 'auth', 'as' => 'akun.password']);

// Berkas bukti transfer terproteksi
$routes->get('berkas/bukti/(:segment)', 'Berkas::bukti/$1', ['filter' => 'auth', 'as' => 'get.berkas.bukti.segment']);

// Fitur Pembeli (Favorit, Ulasan, Checkout, Pesanan)
$routes->group('', ['filter' => ['auth', 'role:pembeli']], static function ($routes) {
    $routes->get('favorit', 'Shop::favorit', ['as' => 'get.favorit']);
    $routes->post('favorit/toggle/(:num)', 'Shop::toggleFavorit/$1', ['as' => 'post.favorit.toggle.num']);
    $routes->post('ulasan/(:num)', 'Shop::simpanUlasan/$1', ['as' => 'post.ulasan.num']);

    $routes->get('checkout', 'Checkout::index', ['as' => 'get.checkout']);
    $routes->post('checkout', 'Checkout::process', ['as' => 'post.checkout']);
    $routes->post('checkout/alamat', 'Checkout::saveAddress', ['as' => 'post.checkout.alamat']);
    $routes->get('pesanan', 'Pesanan::index', ['as' => 'get.pesanan']);
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1', ['as' => 'get.pesanan.num']);
    $routes->post('pesanan/(:num)/bukti', 'Pesanan::uploadBukti/$1', ['as' => 'post.pesanan.num.bukti']);
    $routes->post('pesanan/(:num)/batal', 'Pesanan::cancel/$1', ['as' => 'post.pesanan.num.batal']);
});

// Admin Toko
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('pelanggan', 'Dashboard::pelanggan', ['as' => 'admin.get.pelanggan']);
    $routes->get('ulasan', 'Dashboard::ulasan', ['as' => 'admin.get.ulasan']);

    $routes->get('kategori', 'Kategori::index', ['as' => 'admin.get.kategori']);
    $routes->post('kategori', 'Kategori::store', ['as' => 'admin.post.kategori']);
    $routes->post('kategori/(:num)/hapus', 'Kategori::delete/$1', ['as' => 'admin.post.kategori.num.hapus']);

    $routes->get('produk', 'Produk::index', ['as' => 'admin.get.produk']);
    $routes->get('produk/baru', 'Produk::create', ['as' => 'admin.get.produk.baru']);
    $routes->post('produk', 'Produk::store', ['as' => 'admin.post.produk']);
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1', ['as' => 'admin.get.produk.num.edit']);
    $routes->post('produk/(:num)', 'Produk::update/$1', ['as' => 'admin.post.produk.num']);
    $routes->post('produk/(:num)/hapus', 'Produk::delete/$1', ['as' => 'admin.post.produk.num.hapus']);

});

$routes->group('admin', ['filter' => ['auth', 'role:admin,operator'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index', ['as' => 'admin.get.dashboard']);
    $routes->get('pesanan', 'Pesanan::index', ['as' => 'admin.get.pesanan']);
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1', ['as' => 'admin.get.pesanan.num']);
    $routes->post('pesanan/(:num)/status', 'Pesanan::updateStatus/$1', ['as' => 'admin.post.pesanan.num.status']);
});

$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('pembayaran', 'Pesanan::pembayaran', ['as' => 'admin.get.pembayaran']);
    $routes->get('laporan', 'Laporan::index', ['as' => 'admin.get.laporan']);
    $routes->post('kategori/(:num)', 'Kategori::update/$1', ['as' => 'admin.post.kategori.num']);
});
