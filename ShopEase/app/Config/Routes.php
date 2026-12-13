<?php

use App\Controllers\AccountController;
use App\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\ReportController as AdminReportController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\HomeController;
use App\Controllers\Operator\DashboardController as OperatorDashboardController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Frontend Routes
$routes->get('/', [HomeController::class, 'index']);
$routes->get('about', [HomeController::class, 'about']);
$routes->get('contact', [HomeController::class, 'contact']);
$routes->post('contact', [HomeController::class, 'sendContact']);

$routes->get('catalog', [ProductController::class, 'catalog']);
$routes->get('product/(:num)', [ProductController::class, 'detail']);

// Authentication Routes (HOL Authentication System)
$routes->get('register', [AuthController::class, 'register']);
$routes->post('register', [AuthController::class, 'store']);
$routes->get('login', [AuthController::class, 'login']);
$routes->post('login', [AuthController::class, 'authenticate']);
$routes->post('logout', [AuthController::class, 'logout']);

// Customer Protected Routes (BR-001, BR-006)
$routes->group('', ['filter' => 'auth:customer'], static function (RouteCollection $routes) {
    // Customer Account & Address Book
    $routes->get('account', [AccountController::class, 'index']);
    $routes->post('account/profile', [AccountController::class, 'updateProfile']);
    $routes->post('account/addresses', [AccountController::class, 'storeAddress']);
    $routes->post('account/addresses/delete/(:num)', [AccountController::class, 'deleteAddress']);

    // Shopping Cart (Praktikum 8)
    $routes->get('cart', [CartController::class, 'index']);
    $routes->post('cart/add', [CartController::class, 'add']);
    $routes->post('cart/update/(:num)', [CartController::class, 'update']);
    $routes->post('cart/remove/(:num)', [CartController::class, 'remove']);

    // Checkout (Praktikum 9)
    $routes->get('checkout', [CheckoutController::class, 'index']);
    $routes->post('checkout/process', [CheckoutController::class, 'process']);

    // Customer Order History, Detail, Payment Upload & Receipt Confirmation (Praktikum 9 & 10)
    $routes->get('orders', [OrderController::class, 'index']);
    $routes->get('orders/(:num)', [OrderController::class, 'detail']);
    $routes->post('orders/(:num)/upload-payment', [OrderController::class, 'uploadPayment']);
    $routes->post('orders/(:num)/confirm-received', [OrderController::class, 'confirmReceived']);
});

// Operator Dashboard Route (HOL Authentication System)
$routes->group('operator', ['filter' => 'auth:operator'], static function (RouteCollection $routes) {
    $routes->get('/', [OperatorDashboardController::class, 'index']);
    $routes->get('dashboard', [OperatorDashboardController::class, 'index']);
});

// Shared Admin & Operator Routes (HOL Product Management + Fulfillment)
$routes->group('admin', ['filter' => 'auth:admin,operator'], static function (RouteCollection $routes) {
    // Product Management & Inventory
    $routes->get('products', [AdminProductController::class, 'index']);
    $routes->get('products/create', [AdminProductController::class, 'create']);
    $routes->post('products/store', [AdminProductController::class, 'store']);
    $routes->get('products/edit/(:num)', [AdminProductController::class, 'edit']);
    $routes->post('products/update/(:num)', [AdminProductController::class, 'update']);
    $routes->post('products/stock/(:num)', [AdminProductController::class, 'updateStock']);
    $routes->post('products/(:num)/images/(:num)/primary', [AdminProductController::class, 'setPrimaryImage']);
    $routes->post('products/(:num)/images/(:num)/delete', [AdminProductController::class, 'deleteImage']);
    $routes->post('products/delete/(:num)', [AdminProductController::class, 'delete']);

    // Category Management
    $routes->get('categories', [AdminCategoryController::class, 'index']);
    $routes->get('categories/create', [AdminCategoryController::class, 'create']);
    $routes->post('categories/store', [AdminCategoryController::class, 'store']);
    $routes->get('categories/edit/(:num)', [AdminCategoryController::class, 'edit']);
    $routes->post('categories/update/(:num)', [AdminCategoryController::class, 'update']);
    $routes->post('categories/delete/(:num)', [AdminCategoryController::class, 'delete']);

    // Order Viewing & Shipment Management
    $routes->get('orders', [AdminOrderController::class, 'index']);
    $routes->get('orders/(:num)', [AdminOrderController::class, 'detail']);
    $routes->post('orders/(:num)/shipment', [AdminOrderController::class, 'updateShipment']);
});

// Admin-Only Routes (BR-007: Dashboard, Payment Verification, Cancel Order, Reports, User Management)
$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('/', [AdminDashboardController::class, 'index']);
    $routes->get('dashboard', [AdminDashboardController::class, 'index']);

    $routes->post('orders/(:num)/cancel', [AdminOrderController::class, 'cancel']);

    $routes->get('payments', [AdminPaymentController::class, 'index']);
    $routes->post('payments/(:num)/approve', [AdminPaymentController::class, 'approve']);
    $routes->post('payments/(:num)/reject', [AdminPaymentController::class, 'reject']);

    $routes->get('reports', [AdminReportController::class, 'index']);

    $routes->get('users', [AdminUserController::class, 'index']);
    $routes->post('users/(:num)/role', [AdminUserController::class, 'updateRole']);
});
