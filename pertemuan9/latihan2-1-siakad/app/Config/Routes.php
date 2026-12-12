<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Jurusan
    $routes->get('jurusan', 'Jurusan::index');
    $routes->post('jurusan/store', 'Jurusan::store');
    $routes->post('jurusan/update/(:num)', 'Jurusan::update/$1');
    $routes->get('jurusan/delete/(:num)', 'Jurusan::delete/$1');

    // Prodi
    $routes->get('prodi', 'Prodi::index');
    $routes->post('prodi/store', 'Prodi::store');
    $routes->post('prodi/update/(:num)', 'Prodi::update/$1');
    $routes->get('prodi/delete/(:num)', 'Prodi::delete/$1');

    // Mata Kuliah
    $routes->get('matakuliah', 'Matakuliah::index');
    $routes->post('matakuliah/store', 'Matakuliah::store');
    $routes->post('matakuliah/update/(:num)', 'Matakuliah::update/$1');
    $routes->get('matakuliah/delete/(:num)', 'Matakuliah::delete/$1');

    // Dosen
    $routes->get('dosen', 'Dosen::index');
    $routes->post('dosen/store', 'Dosen::store');
    $routes->post('dosen/update/(:num)', 'Dosen::update/$1');
    $routes->get('dosen/delete/(:num)', 'Dosen::delete/$1');

    // Mahasiswa
    $routes->get('mahasiswa', 'Mahasiswa::index');
    $routes->post('mahasiswa/store', 'Mahasiswa::store');
    $routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
    $routes->get('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');

    // Tahun Akademik
    $routes->get('tahun-akademik', 'TahunAkademik::index');
    $routes->post('tahun-akademik/store', 'TahunAkademik::store');
    $routes->get('tahun-akademik/activate/(:num)', 'TahunAkademik::activate/$1');
    $routes->get('tahun-akademik/delete/(:num)', 'TahunAkademik::delete/$1');

    // KRS, Nilai, KHS & Transkrip
    $routes->get('krs', 'Krs::index');
    $routes->post('krs/store', 'Krs::store');
    $routes->get('krs/delete/(:num)', 'Krs::delete/$1');

    $routes->get('nilai', 'Nilai::index');
    $routes->post('nilai/update', 'Nilai::update');

    $routes->get('khs', 'Khs::index');
    $routes->get('transkrip', 'Khs::transkrip');
});
