<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->post('logout', 'Auth::logout');

// Admin Akademik
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('prodi', 'Prodi::index');
    $routes->post('prodi', 'Prodi::store');
    $routes->post('prodi/(:num)/hapus', 'Prodi::delete/$1');

    $routes->get('dosen', 'Dosen::index');
    $routes->post('dosen', 'Dosen::store');
    $routes->post('dosen/(:num)/hapus', 'Dosen::delete/$1');

    $routes->get('mahasiswa', 'Mahasiswa::index');
    $routes->get('mahasiswa/baru', 'Mahasiswa::create');
    $routes->post('mahasiswa', 'Mahasiswa::store');
    $routes->post('mahasiswa/(:num)/hapus', 'Mahasiswa::delete/$1');

    $routes->get('matakuliah', 'Matakuliah::index');
    $routes->post('matakuliah', 'Matakuliah::store');
    $routes->post('matakuliah/(:num)/hapus', 'Matakuliah::delete/$1');
});

// Dosen
$routes->group('dosen', ['filter' => ['auth', 'role:dosen'], 'namespace' => 'App\Controllers\Dosen'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('kelas/(:num)/nilai', 'Nilai::form/$1');
    $routes->post('kelas/(:num)/nilai', 'Nilai::simpan/$1');
    $routes->get('perwalian', 'Perwalian::index');
});

// Mahasiswa
$routes->group('mahasiswa', ['filter' => ['auth', 'role:mahasiswa'], 'namespace' => 'App\Controllers\Mahasiswa'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('krs', 'Krs::index');
    $routes->post('krs', 'Krs::simpan');
    $routes->post('krs/(:num)/hapus', 'Krs::hapus/$1');
    $routes->get('khs', 'Khs::index');
    $routes->get('khs/cetak', 'Khs::cetak');
});
