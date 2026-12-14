<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/profile', 'profile::index');
$routes->get('/praktikum-oop', 'PraktikumOop::index');
$routes->get('/peralatan', 'PeralatanControll::index');
$routes->get('sapa', 'Sapa::index');
$routes->get('sapa/(:segment)', 'Sapa::nama/$1');
// app/Config/Routes.php — perbarui route yang relevan.
// Pastikan Auto Routing (Legacy) NONAKTIF.
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::proses',
    ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout',
    ['filter' => ['auth', 'csrf']]);

// Halaman publik, pertahankan method Minggu 5–6.
$routes->get('kegiatan', 'Kegiatan::index');
$routes->get('kegiatan/statistik', 'Kegiatan::statistik');

// Halaman dan operasi khusus Admin.
$admin = ['auth', 'admin'];
$adminPost = ['auth', 'admin', 'csrf'];
$routes->get('kegiatan/tambah', 'Kegiatan::tambah',
    ['filter' => $admin]);
$routes->post('kegiatan/simpan', 'Kegiatan::simpan',
    ['filter' => $adminPost]);
$routes->get('kegiatan/(:num)/edit', 'Kegiatan::edit/$1',
    ['filter' => $admin]);
$routes->post('kegiatan/(:num)/update', 'Kegiatan::perbarui/$1',
    ['filter' => $adminPost]);
$routes->post('kegiatan/(:num)/hapus', 'Kegiatan::hapus/$1',
    ['filter' => $adminPost]);
$routes->get('kegiatan/(:num)/foto', 'FotoKegiatan::form/$1',
    ['filter' => $admin]);
$routes->post('kegiatan/(:num)/foto', 'FotoKegiatan::simpan/$1',
    ['filter' => $adminPost]);

// Route dinamis diletakkan setelah yang spesifik.
$routes->get('kegiatan/(:num)', 'Kegiatan::detail/$1');
