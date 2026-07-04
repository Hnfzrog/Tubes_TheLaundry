<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'HomeController::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');
$routes->get('/logout', 'AuthController::logout');

// Admin Routes
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    
    // Pelanggan
    $routes->get('pelanggan', 'Admin\PelangganController::index');
    $routes->get('pelanggan/create', 'Admin\PelangganController::create');
    $routes->post('pelanggan/store', 'Admin\PelangganController::store');
    $routes->get('pelanggan/edit/(:num)', 'Admin\PelangganController::edit/$1');
    $routes->post('pelanggan/update/(:num)', 'Admin\PelangganController::update/$1');
    
    // Layanan
    $routes->get('layanan', 'Admin\LayananController::index');
    $routes->get('layanan/create', 'Admin\LayananController::create');
    $routes->post('layanan/store', 'Admin\LayananController::store');
    $routes->get('layanan/edit/(:num)', 'Admin\LayananController::edit/$1');
    $routes->post('layanan/update/(:num)', 'Admin\LayananController::update/$1');
    $routes->post('layanan/delete/(:num)', 'Admin\LayananController::delete/$1');
    
    // Transaksi
    $routes->get('transaksi', 'Admin\TransaksiController::index');
    $routes->get('transaksi/create', 'Admin\TransaksiController::create');
    $routes->post('transaksi/store', 'Admin\TransaksiController::store');
    $routes->post('transaksi/updateStatus/(:num)', 'Admin\TransaksiController::updateStatus/$1');
    
    // Laporan
    $routes->get('laporan/filter', 'Admin\LaporanController::filter');
});

// Pelanggan Routes
$routes->group('pelanggan', ['filter' => ['auth', 'role:pelanggan']], static function ($routes) {
    $routes->get('dashboard', 'Pelanggan\DashboardController::index');
    $routes->get('transaksi', 'Pelanggan\TransaksiController::index');
    $routes->get('transaksi/create', 'Pelanggan\TransaksiController::create');
    $routes->post('transaksi/store', 'Pelanggan\TransaksiController::store');
    $routes->get('profil', 'Pelanggan\ProfilController::index');
    $routes->post('profil/update', 'Pelanggan\ProfilController::update');
});