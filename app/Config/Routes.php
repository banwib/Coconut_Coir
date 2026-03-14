<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Shopper: login, signup, logout (no login required)
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');
$routes->get('/signup', 'Auth::signup');
$routes->post('/signup', 'Auth::register');
$routes->get('/logout', 'Auth::logout');
$routes->get('/forgot-password', 'Auth::forgotPassword');
$routes->post('/forgot-password', 'Auth::sendResetLink');
$routes->get('/reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('/reset-password', 'Auth::updatePassword');

// Public pages (no login required)
$routes->get('/about', 'Pages::about');
$routes->get('/contact', 'Pages::contact');

// Store: require shopper login to shop
$routes->get('/', 'Store::index', ['filter' => 'shopperAuth']);
$routes->get('/products', 'Store::products', ['filter' => 'shopperAuth']);
$routes->get('/products/(:segment)', 'Store::view/$1', ['filter' => 'shopperAuth']);
$routes->get('/store/category/(:segment)', 'Store::index/$1', ['filter' => 'shopperAuth']);

// Cart
$routes->get('/cart', 'Cart::index', ['filter' => 'shopperAuth']);
$routes->post('/cart/add/(:num)', 'Cart::add/$1', ['filter' => 'shopperAuth']);
$routes->get('/cart/remove/(:num)', 'Cart::remove/$1', ['filter' => 'shopperAuth']);
$routes->post('/cart/update', 'Cart::update', ['filter' => 'shopperAuth']);

// Checkout
$routes->get('/checkout', 'Checkout::index', ['filter' => 'shopperAuth']);
$routes->post('/checkout/placeOrder', 'Checkout::placeOrder', ['filter' => 'shopperAuth']);

// Profile & Orders
$routes->get('/profile', 'Profile::index', ['filter' => 'shopperAuth']);
$routes->post('/profile/update', 'Profile::update', ['filter' => 'shopperAuth']);
$routes->get('/transactions', 'Store::transactions', ['filter' => 'shopperAuth']);

// Admin: all routes require login (use /login for sign-in)
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('logout', 'Admin\Auth::logout');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Products
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->get('products/edit/(:num)', 'Admin\ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\ProductController::update/$1');
    $routes->post('products/toggle/(:num)', 'Admin\ProductController::toggle/$1');

    // Categories
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->get('categories/create', 'Admin\CategoryController::create');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->get('categories/edit/(:num)', 'Admin\CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/toggle/(:num)', 'Admin\CategoryController::toggle/$1');

    // Storefront Modification
    $routes->get('storefront', 'Admin\Storefront::index');
    $routes->post('storefront/update', 'Admin\Storefront::update');

    // Reports
    $routes->get('reports/inventory', 'Admin\Dashboard::inventoryReport');

    // Users
    $routes->get('users', 'Admin\UserController::index');
    $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->post('users/toggle/(:num)', 'Admin\UserController::toggle/$1');
});
