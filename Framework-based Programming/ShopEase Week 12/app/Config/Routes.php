<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');

$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');
$routes->group('', ['filter' => 'auth:customer'], function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add/(:num)', 'CartController::add/$1');
    $routes->post('cart/(:num)/update', 'CartController::update/$1');
    $routes->post('cart/(:num)/remove', 'CartController::remove/$1');
    $routes->post('cart/accept-prices', 'CartController::acceptPriceChanges');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::placeOrder');
    $routes->get('pesanan', 'OrderController::index');
    $routes->get('pesanan/(:num)', 'OrderController::show/$1');
    $routes->post('pesanan/(:num)/pembayaran', 'OrderController::uploadPaymentProof/$1');
    $routes->post('pesanan/(:num)/batal', 'OrderController::cancel/$1');

    $routes->get('akun/alamat', 'AddressController::index');
    $routes->get('akun/alamat/baru', 'AddressController::new');
    $routes->post('akun/alamat', 'AddressController::create');
    $routes->get('akun/alamat/(:num)/edit', 'AddressController::edit/$1');
    $routes->post('akun/alamat/(:num)', 'AddressController::update/$1');
    $routes->post('akun/alamat/(:num)/hapus', 'AddressController::delete/$1');
    $routes->post('akun/alamat/(:num)/utama', 'AddressController::setPrimary/$1');
});

$routes->group('', ['filter' => 'guest'], function ($routes) {
    $routes->get('masuk', 'AuthController::login');
    $routes->post('masuk', 'AuthController::attemptLogin');

    $routes->get('daftar', 'AuthController::register');
    $routes->post('daftar', 'AuthController::attemptRegister');

    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');

    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
});

$routes->post('keluar', 'AuthController::logout', [
    'filter' => 'auth',
]);

$routes->post('logout', 'AuthController::logout', [
    'filter' => 'auth',
]);

$routes->group('gudang', ['filter' => 'auth:operator,admin'], function ($routes) {
    $routes->get('orders', 'AdminOrderController::warehouseIndex');
    $routes->post('orders/(:num)/status', 'AdminOrderController::warehouseUpdate/$1');
});

$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('orders', 'AdminOrderController::index');
    $routes->get('orders/(:num)', 'AdminOrderController::show/$1');
    $routes->get('orders/(:num)/payment-proof', 'AdminOrderController::paymentProof/$1');
    $routes->post('orders/(:num)/payment', 'AdminOrderController::reviewPayment/$1');
    $routes->post('orders/(:num)/cancel', 'AdminOrderController::cancel/$1');
    $routes->get('products', 'AdminCatalogController::products');
    $routes->get('products/new', 'AdminCatalogController::newProduct');
    $routes->post('products', 'AdminCatalogController::createProduct');
    $routes->get('products/(:num)/edit', 'AdminCatalogController::editProduct/$1');
    $routes->post('products/(:num)', 'AdminCatalogController::updateProduct/$1');
    $routes->post('products/(:num)/status', 'AdminCatalogController::updateProductStatus/$1');

    $routes->get('categories', 'AdminCatalogController::categories');
    $routes->get('categories/new', 'AdminCatalogController::newCategory');
    $routes->post('categories', 'AdminCatalogController::createCategory');
    $routes->get('categories/(:num)/edit', 'AdminCatalogController::editCategory/$1');
    $routes->post('categories/(:num)', 'AdminCatalogController::updateCategory/$1');
    $routes->post('categories/(:num)/status', 'AdminCatalogController::updateCategoryStatus/$1');

    $routes->get('pengaturan', 'StoreSettingsController::index');
    $routes->post('pengaturan', 'StoreSettingsController::save');
});
