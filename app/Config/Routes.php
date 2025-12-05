<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =============================
// API GROUP
// =============================
$routes->group('api', ['filter' => 'cors', 'namespace' => 'App\Controllers\Api'], function($routes) {

    $routes->post('login', 'Auth::login');
    $routes->get('user', 'Auth::user');

    $routes->get('buku', 'Buku::index');
    $routes->post('buku/create', 'Buku::create');
    $routes->delete('buku/delete/(:num)', 'Buku::delete/$1');
    $routes->put('buku/update/(:num)', 'Buku::update/$1');

    $routes->get('users', 'User::index');
    $routes->post('pinjam', 'Peminjaman::create');
    $routes->get('peminjaman', 'Peminjaman::index');



});


// =============================
// ADMIN GROUP
// =============================
$routes->group('dashboard-admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('buku', 'BukuController::index');
});

// DEFAULT ROUTE
$routes->get('/', function() {
    return "API is running";
});
