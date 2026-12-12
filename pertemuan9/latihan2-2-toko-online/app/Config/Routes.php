<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Storefront Publik
$routes->get('/', 'Shop::index');
$routes->get('kategori/(:segment)', 'Shop::kategori/$1');
$routes->get('barang/(:num)', 'Shop::detail/$1');

// Keranjang Belanja & Checkout
$routes->get('cart', 'Cart::index');
$routes->get('cart/add/(:num)', 'Cart::add/$1');
$routes->post('cart/update', 'Cart::update');
$routes->get('cart/remove/(:num)', 'Cart::remove/$1');
$routes->get('cart/clear', 'Cart::clear');
$routes->get('checkout', 'Cart::checkout');
$routes->post('checkout/process', 'Cart::processOrder');
$routes->get('order/success/(:num)', 'Cart::success/$1');

// Auth (Login / Register / Logout)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::storeRegister');
$routes->get('logout', 'Auth::logout');

// Admin Area (Protected by AdminFilter)
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // CRUD Barang
    $routes->get('barang', 'Admin\Barang::index');
    $routes->post('barang/store', 'Admin\Barang::store');
    $routes->get('barang/edit/(:num)', 'Admin\Barang::edit/$1');
    $routes->post('barang/update/(:num)', 'Admin\Barang::update/$1');
    $routes->get('barang/delete/(:num)', 'Admin\Barang::delete/$1');

    // Kelola Invoice
    $routes->get('invoice', 'Admin\Invoice::index');
    $routes->get('invoice/detail/(:num)', 'Admin\Invoice::detail/$1');
    $routes->post('invoice/status/(:num)', 'Admin\Invoice::updateStatus/$1');
});
