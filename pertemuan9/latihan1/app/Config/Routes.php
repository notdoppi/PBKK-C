<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Modul 2.2: Router & Controller (Public Pages)
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
$routes->post('contact', 'Home::sendContact');

// Modul 2.7: Authentication Routes
$routes->get('admin/login', 'Admin\Login::index');
$routes->post('admin/login', 'Admin\Login::authenticate');
$routes->get('admin/logout', 'Admin\Login::logout');

// Modul 2.4, 2.5, 2.6, 2.7: Protected Admin Area (SBAdmin + CRUD + File Upload + AuthFilter)
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Admin\Overview::index');
    $routes->get('overview', 'Admin\Overview::index');

    // CRUD Products + File Upload
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/add', 'Admin\Products::add');
    $routes->post('products/store', 'Admin\Products::store');
    $routes->get('products/edit/(:segment)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:segment)', 'Admin\Products::update/$1');
    $routes->get('products/delete/(:segment)', 'Admin\Products::delete/$1');
});
