<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth Routes
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Protected Routes (Wajib Login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('beranda', static fn () => view('beranda'));
    $routes->get('layanan', static fn () => view('layanan'));

    // CRUD Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // CRUD Books
    $routes->get('books', 'BookController::index');
    $routes->get('books/create', 'BookController::create');
    $routes->post('books/store', 'BookController::store');
    $routes->get('books/edit/(:num)', 'BookController::edit/$1');
    $routes->post('books/update/(:num)', 'BookController::update/$1');
    $routes->post('books/delete/(:num)', 'BookController::delete/$1');

    // CRUD Users (Admin)
    $routes->get('users', 'UserController::index');
    $routes->get('users/create', 'UserController::create');
    $routes->post('users/store', 'UserController::store');
    $routes->get('users/edit/(:num)', 'UserController::edit/$1');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->post('users/delete/(:num)', 'UserController::delete/$1');

    // Transaksi Peminjaman (Loans)
    $routes->get('loans', 'LoanController::index');
    $routes->get('loans/create', 'LoanController::create');
    $routes->post('loans/store', 'LoanController::store');
    $routes->post('loans/approve/(:num)', 'LoanController::approve/$1');
    $routes->post('loans/reject/(:num)', 'LoanController::reject/$1');
    $routes->post('loans/extend/(:num)', 'LoanController::extend/$1');
    $routes->post('loans/return/(:num)', 'LoanController::returnBook/$1');

    // Manajemen Denda (Fines)
    $routes->get('fines', 'FineController::index');
    $routes->post('fines/pay/(:num)', 'FineController::pay/$1');

});