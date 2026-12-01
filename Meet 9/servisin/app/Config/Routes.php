<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pages::index');
$routes->get('layanan', 'Layanan::index');
$routes->get('layanan/(:segment)', 'Layanan::detail/$1');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->post('logout', 'Auth::logout');

// Berkas terproteksi (bukti transfer)
$routes->get('berkas/bukti/(:segment)', 'Berkas::bukti/$1', ['filter' => 'auth']);

// Panel Pelanggan
$routes->group('pelanggan', ['filter' => ['auth', 'role:pelanggan'], 'namespace' => 'App\Controllers\Pelanggan'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('booking/baru', 'Booking::create');
    $routes->post('booking', 'Booking::store');
    $routes->get('booking/(:num)', 'Booking::detail/$1');
    $routes->post('booking/(:num)/bukti', 'Booking::uploadBukti/$1');
    $routes->post('booking/(:num)/batal', 'Booking::cancel/$1');
});

// Panel Admin
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('layanan', 'Layanan::index');
    $routes->get('layanan/baru', 'Layanan::create');
    $routes->post('layanan', 'Layanan::store');
    $routes->get('layanan/(:num)/edit', 'Layanan::edit/$1');
    $routes->post('layanan/(:num)', 'Layanan::update/$1');
    $routes->post('layanan/(:num)/hapus', 'Layanan::delete/$1');

    $routes->get('booking', 'Booking::index');
    $routes->get('booking/(:num)', 'Booking::detail/$1');
    $routes->post('booking/(:num)/status', 'Booking::updateStatus/$1');

    $routes->get('pengguna', 'Pengguna::index');
    $routes->post('pengguna/(:num)/hapus', 'Pengguna::delete/$1');
});
