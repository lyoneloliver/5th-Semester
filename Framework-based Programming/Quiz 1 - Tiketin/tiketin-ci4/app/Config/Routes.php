<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

$routes->get('register', 'AuthController::register', ['filter' => 'guest']);
$routes->post('auth/register', 'AuthController::processRegister', ['filter' => 'guest']);
$routes->get('login', 'AuthController::login', ['filter' => 'guest']);
$routes->post('auth/login', 'AuthController::processLogin', ['filter' => 'guest']);
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->group('customer', ['filter' => 'role:customer'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::dashboard');
    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/(:num)', 'BookingController::show/$1');
    $routes->post('bookings', 'BookingController::store');
    $routes->post('bookings/(:num)/pay', 'BookingController::markPaid/$1');
});

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::index');
    $routes->get('events', 'AdminEventController::index');
    $routes->get('events/create', 'AdminEventController::create');
    $routes->post('events', 'AdminEventController::store');
    $routes->get('events/(:num)/edit', 'AdminEventController::edit/$1');
    $routes->post('events/(:num)/update', 'AdminEventController::update/$1');
    $routes->post('events/(:num)/delete', 'AdminEventController::delete/$1');
    $routes->get('events/(:num)/tickets', 'AdminEventController::tickets/$1');
    $routes->post('events/(:num)/tickets', 'AdminEventController::storeTicket/$1');
    $routes->get('bookings', 'AdminBookingController::index');
    $routes->post('bookings/(:num)/verify', 'AdminBookingController::verify/$1');
    $routes->get('check-in', 'CheckInController::index');
    $routes->post('check-in', 'CheckInController::verify');
});

$routes->group('officer', ['filter' => 'role:officer'], static function ($routes) {
    $routes->get('check-in', 'CheckInController::index');
    $routes->post('check-in', 'CheckInController::verify');
});
