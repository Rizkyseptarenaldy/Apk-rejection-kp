<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes (tanpa auth)
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

// Protected routes (perlu login)
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Dashboard - accessible to all authenticated users
    $routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
    $routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

    // Users Management - hanya admin
    $routes->group('users', ['filter' => 'auth:admin'], function($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('create', 'Users::create');
        $routes->post('create', 'Users::create');
        $routes->get('edit/(:num)', 'Users::edit/$1');
        $routes->post('edit/(:num)', 'Users::edit/$1');
        $routes->get('delete/(:num)', 'Users::delete/$1');
    });

    // Mesin Management
    $routes->group('mesin', function($routes) {
        // List accessible to admin, manager, staff_produksi
        $routes->get('/', 'Mesin::index', ['filter' => 'auth:admin,staff_produksi,manager_produksi']);
        // Creation allowed to admin, manager and staff_produksi (staff can only add)
        $routes->get('create', 'Mesin::create', ['filter' => 'auth:admin,staff_produksi,manager_produksi']);
        $routes->post('create', 'Mesin::create', ['filter' => 'auth:admin,staff_produksi,manager_produksi']);
        // Edit and delete only admin and manager
        $routes->get('edit/(:num)', 'Mesin::edit/$1', ['filter' => 'auth:admin,manager_produksi']);
        $routes->post('edit/(:num)', 'Mesin::edit/$1', ['filter' => 'auth:admin,manager_produksi']);
        $routes->get('delete/(:num)', 'Mesin::delete/$1', ['filter' => 'auth:admin,manager_produksi']);
    });

    // Batches Management
    $routes->group('batches', function($routes) {
        // List accessible to admin, manager, staff_produksi
        $routes->get('/', 'Batches::index', ['filter' => 'auth:admin,staff_produksi,manager_produksi']);
        // Creation allowed to admin, manager and staff_produksi (staff can only add)
        $routes->get('create', 'Batches::create', ['filter' => 'auth:admin,staff_produksi,manager_produksi']);
        $routes->post('create', 'Batches::create', ['filter' => 'auth:admin,staff_produksi,manager_produksi']);
        // Edit and delete only admin and manager
        $routes->get('edit/(:num)', 'Batches::edit/$1', ['filter' => 'auth:admin,manager_produksi']);
        $routes->post('edit/(:num)', 'Batches::edit/$1', ['filter' => 'auth:admin,manager_produksi']);
        $routes->get('delete/(:num)', 'Batches::delete/$1', ['filter' => 'auth:admin,manager_produksi']);
    });

    // Rejection Management
    $routes->group('rejection', function($routes) {
        // Listing and viewing allowed to admin, manager, qa
        $routes->get('/', 'Rejection::index', ['filter' => 'auth:admin,manager_produksi,qa']);
        // Creation allowed to admin, manager, and qa
        $routes->get('create', 'Rejection::create', ['filter' => 'auth:admin,manager_produksi,qa']);
        $routes->post('create', 'Rejection::create', ['filter' => 'auth:admin,manager_produksi,qa']);
        // Approval and logs allowed to admin, manager, qa
        $routes->get('approve/(:num)', 'Rejection::approve/$1', ['filter' => 'auth:admin,manager_produksi,qa']);
        $routes->post('approve/(:num)', 'Rejection::approve/$1', ['filter' => 'auth:admin,manager_produksi,qa']);
        $routes->get('logs/(:num)', 'Rejection::logs/$1', ['filter' => 'auth:admin,manager_produksi,qa']);
    });

    // Reports - manager_produksi, qa, dan admin
    $routes->group('report', ['filter' => 'auth:admin,manager_produksi,qa'], function($routes) {
        $routes->get('/', 'Report::index');
        $routes->get('export', 'Report::export');
    });
});