<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home & Shop
$routes->get('/', 'HomeController::index');
$routes->get('shop', 'HomeController::shop');
$routes->get('search', 'HomeController::search');
$routes->get('category/(:segment)', 'HomeController::category/$1');

// Product
$routes->get('product/(:segment)', 'ProductController::detail/$1');

// Cart
$routes->get('cart', 'CartController::index');

// Checkout & Payment
$routes->get('checkout', 'PaymentController::checkout');
$routes->post('checkout/process', 'PaymentController::process');
$routes->post('api/mpesa/callback', 'PaymentController::mpesaCallback');

// Auth
$routes->match(['get', 'post'], 'auth/login', 'AuthController::login');
$routes->match(['get', 'post'], 'auth/register', 'AuthController::register');
$routes->get('auth/logout', 'AuthController::logout');

// Dashboard
$routes->get('dashboard', 'DashboardController::index');
$routes->get('dashboard/listings', 'DashboardController::listings');
$routes->get('dashboard/listings/create', 'DashboardController::listings');
$routes->get('dashboard/orders', 'DashboardController::index');
$routes->get('dashboard/earnings', 'DashboardController::index');
$routes->get('dashboard/analytics', 'DashboardController::index');
$routes->get('dashboard/wishlist', 'DashboardController::index');
$routes->get('dashboard/settings', 'DashboardController::index');

// Drops & Raffles
$routes->get('drops', 'DropController::index');
$routes->get('raffles', 'RaffleController::index');
$routes->get('raffles/enter/(:num)', 'RaffleController::index');

// Verify
$routes->get('verify', 'VerifyController::index');
$routes->post('verify/submit', 'VerifyController::submit');

// Sell redirect
$routes->get('sell', 'DashboardController::listings');

// Static pages (redirect to home for now)
$routes->get('blog', 'HomeController::index');
$routes->get('about', 'HomeController::index');
$routes->get('faq', 'HomeController::index');
$routes->get('terms', 'HomeController::index');
$routes->get('privacy', 'HomeController::index');
$routes->get('contact', 'HomeController::index');
$routes->get('shipping', 'HomeController::index');
$routes->get('buyer-protection', 'HomeController::index');
$routes->get('reviews', 'HomeController::index');
$routes->get('verified', 'HomeController::shop');
$routes->get('deals', 'HomeController::shop');
$routes->get('grails', 'HomeController::shop');

// Subscribe
$routes->post('subscribe', 'HomeController::index');

// Sole Score AI API
$routes->post('api/solescore', 'Api\SolescoreController::index');
