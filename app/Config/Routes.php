<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::processLogin');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::processRegister');

$routes->get('logout', 'Auth::logout');

$routes->group('customer', ['filter' => 'auth:customer'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Customer\Dashboard::index');
    $routes->get('settings', 'AccountSettings::index');
    $routes->post('settings', 'AccountSettings::save');
    $routes->get('inbox', 'Customer\Inbox::index');
    $routes->post('inbox', 'Customer\Inbox::create');
    $routes->get('inbox/(:num)', 'Customer\Inbox::show/$1');
    $routes->post('inbox/(:num)/reply', 'Customer\Inbox::reply/$1');
    $routes->get('profile', 'Customer\Profile::index');
    $routes->post('profile/update', 'Customer\Profile::update');
    $routes->post('profile/password', 'Customer\Profile::changePassword');
    $routes->get('shop', 'Customer\Cart::shop');
    $routes->get('cart', 'Customer\Cart::index');
    $routes->post('cart/add', 'Customer\Cart::add');
    $routes->post('cart/update/(:num)', 'Customer\Cart::update/$1');
    $routes->post('cart/remove/(:num)', 'Customer\Cart::remove/$1');
    $routes->get('checkout', 'Customer\Cart::checkout');
    $routes->post('checkout', 'Customer\Cart::processCheckout');
    $routes->post('checkout/buy-now', 'Customer\Cart::buyNow');
    $routes->get('orders', 'Customer\Orders::index');
    $routes->get('orders/(:num)', 'Customer\Orders::show/$1');
    $routes->post('orders/(:num)/payment-proof', 'Customer\Orders::uploadPaymentProof/$1');
});

$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('settings', 'AccountSettings::index');
    $routes->post('settings', 'AccountSettings::save');
    $routes->get('users', 'Admin\Users::index');
    $routes->post('users/role/(:num)', 'Admin\Users::updateRole/$1');
    $routes->get('calendar', 'Admin\Calendar::index');
    $routes->post('calendar', 'Admin\Calendar::create');
    $routes->post('calendar/update/(:num)', 'Admin\Calendar::update/$1');
    $routes->post('calendar/delete/(:num)', 'Admin\Calendar::delete/$1');
    $routes->get('inbox', 'Admin\Inbox::index');
    $routes->get('inbox/(:num)', 'Admin\Inbox::show/$1');
    $routes->post('inbox/(:num)/reply', 'Admin\Inbox::reply/$1');
    $routes->post('inbox/(:num)/status', 'Admin\Inbox::updateStatus/$1');

    $routes->get('products', 'Admin\Products::index');
    $routes->match(['get', 'post'], 'products/create', 'Admin\Products::create');
    $routes->match(['get', 'post'], 'products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/delete/(:num)', 'Admin\Products::delete/$1');

    $routes->match(['get', 'post'], 'categories', 'Admin\Categories::index');
    $routes->post('categories/delete/(:num)', 'Admin\Categories::delete/$1');
    $routes->get('payment-methods', 'Admin\PaymentMethods::index');
    $routes->post('payment-methods', 'Admin\PaymentMethods::create');
    $routes->post('payment-methods/update/(:segment)', 'Admin\PaymentMethods::update/$1');

    $routes->get('orders', 'Admin\Orders::index');
    $routes->post('orders/status/(:num)', 'Admin\Orders::updateStatus/$1');
    $routes->post('orders/payment/(:num)', 'Admin\Orders::reviewPayment/$1');
    $routes->get('orders/payment-proof/(:num)', 'Admin\Orders::paymentProof/$1');
    $routes->get('reports/sales', 'Admin\SalesReport::index');
    $routes->get('reports/sales/download', 'Admin\SalesReport::download');
});
