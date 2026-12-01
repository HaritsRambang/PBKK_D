<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Shop::home');
$routes->get('katalog', 'Shop::katalog');
$routes->get('produk/(:segment)', 'Shop::detail/$1');

// Keranjang
$routes->get('keranjang', 'Cart::index');
$routes->post('keranjang/tambah', 'Cart::add');
$routes->post('keranjang/ubah', 'Cart::update');
$routes->post('keranjang/hapus/(:num)', 'Cart::remove/$1');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->post('logout', 'Auth::logout');

// Berkas bukti transfer terproteksi
$routes->get('berkas/bukti/(:segment)', 'Berkas::bukti/$1', ['filter' => 'auth']);

// Fitur Pembeli (Favorit, Ulasan, Checkout, Pesanan)
$routes->group('', ['filter' => ['auth', 'role:pembeli']], static function ($routes) {
    $routes->get('favorit', 'Shop::favorit');
    $routes->post('favorit/toggle/(:num)', 'Shop::toggleFavorit/$1');
    $routes->post('ulasan/(:num)', 'Shop::simpanUlasan/$1');

    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::process');
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->post('pesanan/(:num)/bukti', 'Pesanan::uploadBukti/$1');
    $routes->post('pesanan/(:num)/batal', 'Pesanan::cancel/$1');
});

// Admin Toko
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('pelanggan', 'Dashboard::pelanggan');
    $routes->get('ulasan', 'Dashboard::ulasan');

    $routes->get('kategori', 'Kategori::index');
    $routes->post('kategori', 'Kategori::store');
    $routes->post('kategori/(:num)/hapus', 'Kategori::delete/$1');

    $routes->get('produk', 'Produk::index');
    $routes->get('produk/baru', 'Produk::create');
    $routes->post('produk', 'Produk::store');
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1');
    $routes->post('produk/(:num)', 'Produk::update/$1');
    $routes->post('produk/(:num)/hapus', 'Produk::delete/$1');

    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->post('pesanan/(:num)/status', 'Pesanan::updateStatus/$1');
});
