<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// yang bisa mengakses items hanya spv dan super admin
$routes->group('items',[
    'filter' => 'role:super_admin,spv'],
    static function($routes){
    $routes->get('/','ItemController::index');
    $routes->get('create','ItemController::create');
    $routes->post('store','ItemController::store');
    $routes->get('edit/(:num)','ItemController::edit/$1');
    $routes->post('update/(:num)','ItemController::update/$1');
    $routes->post('delete/(:num)','ItemController::delete/$1');
});

// halaman unauthorized untuk menampilkan pesan akses ditolak
$routes->get('unauthorized', static function () {
    return view('errors/unauthorized');
});

// Inbound: semua role yang sudah login
$routes->group('inbound',
['filter' => 'auth'],static function($routes){
        $routes->get('/','InboundController::index');
        $routes->post('store','InboundController::store');
        $routes->get('create','InboundController::create');
        $routes->post('reject/(:num)','InboundController::reject/$1');

    // Route edit Inbound khusus SPV dan Super Admin
    // Akan ditambahkan setelah method edit/update tersedia.
});

// Authentication
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');

// Dashboard: semua role yang sudah login
$routes->get('dashboard', 'DasboardController::index', ['filter' => 'auth']);