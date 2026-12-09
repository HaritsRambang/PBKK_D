<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');
$routes->get('events', 'Home::events');
$routes->get('events/(:segment)', 'Home::event/$1');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('customer', ['filter' => ['auth', 'role:customer']], static function ($routes) {
    $routes->post('bookings', 'Bookings::store');
    $routes->get('bookings', 'Bookings::index');
    $routes->get('bookings/(:segment)', 'Bookings::show/$1');
    $routes->post('bookings/(:segment)/payment', 'Bookings::submitPayment/$1');
    $routes->get('tickets', 'Tickets::index');
    $routes->get('tickets/(:segment)/qr', 'Tickets::qr/$1');
});

$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('/', 'Admin::dashboard');
    $routes->get('events', 'Admin::events');
    $routes->post('events', 'Admin::createEvent');
    $routes->post('events/(:num)/tickets', 'Admin::createTicket/$1');
    $routes->get('bookings', 'Admin::bookings');
    $routes->post('payments/(:num)/approve', 'Admin::approvePayment/$1');
});

$routes->group('organizer', ['filter' => ['auth', 'role:organizer']], static function ($routes) {
    $routes->get('events', 'Admin::events');
    $routes->post('events', 'Admin::createEvent');
    $routes->post('events/(:num)/tickets', 'Admin::createTicket/$1');
});

$routes->group('officer', ['filter' => ['auth', 'role:officer,admin']], static function ($routes) {
    $routes->get('check-in', 'CheckIn::index');
    $routes->post('check-in', 'CheckIn::validateTicket');
});
