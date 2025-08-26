<?php

use App\Controllers\Home;
use App\Controllers\Auth;
use App\Controllers\Admin\Dashboard;
use App\Controllers\Admin\HeroController;
use App\Controllers\Admin\ProductController;

$routes = \Config\Services::routes();

// --------------------------------------------------
// Router Setup
// --------------------------------------------------
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// --------------------------------------------------
// Frontend Routes
// --------------------------------------------------
$routes->get('/', [Home::class, 'index']);
$routes->get('products', [Home::class, 'index']);
$routes->get('principles', [Home::class, 'index']);
$routes->get('testimonials', [Home::class, 'index']);
$routes->get('clients', [Home::class, 'index']);
$routes->get('teams', [Home::class, 'index']);
$routes->get('about', [Home::class, 'index']);
$routes->get('appointments', [Home::class, 'index']);

// --------------------------------------------------
// Auth Routes
// --------------------------------------------------
$routes->get('login', [Auth::class, 'login']);
$routes->post('auth/doLogin', [Auth::class, 'doLogin']);
$routes->get('logout', [Auth::class, 'logout']);

$routes->get('admin', [Auth::class, 'login']);

// --------------------------------------------------
// Admin Routes (Dashboard + Hero CRUD)
// --------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth'], function($routes) {

    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');

    // Hero CRUD
    $routes->get('hero', 'HeroController::index');
    $routes->get('hero/create', 'HeroController::create');
    $routes->post('hero/store', 'HeroController::store');
    $routes->get('hero/edit/(:num)', 'HeroController::edit/$1');
    $routes->post('hero/update/(:num)', 'HeroController::update/$1');
    $routes->post('hero/delete/(:num)', 'HeroController::delete/$1');

    // Product CRUD
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');

    // Section Header Manage
    $routes->get('sections', 'SectionHeaderController::index');
    $routes->get('sections/create', 'SectionHeaderController::create');
    $routes->post('sections/store', 'SectionHeaderController::store');
    $routes->get('sections/edit/(:num)', 'SectionHeaderController::edit/$1');
    $routes->post('sections/update/(:num)', 'SectionHeaderController::update/$1');
    $routes->post('sections/delete/(:num)', 'SectionHeaderController::delete/$1');

     // Section Promo
    $routes->get('promo', 'Promo::index');
    $routes->get('promo/create', 'Promo::create');
    $routes->post('promo/store', 'Promo::store');
    $routes->get('promo/edit/(:num)', 'Promo::edit/$1');
    $routes->post('promo/update/(:num)', 'Promo::update/$1');
    $routes->post('promo/delete/(:num)', 'Promo::delete/$1');

        // Testimonial CRUD
    $routes->get('testimonial', 'Testimonial::index');
    $routes->get('testimonial/create', 'Testimonial::create');
    $routes->post('testimonial/store', 'Testimonial::store');
    $routes->get('testimonial/edit/(:num)', 'Testimonial::edit/$1');
    $routes->post('testimonial/update/(:num)', 'Testimonial::update/$1');
    $routes->post('testimonial/delete/(:num)', 'Testimonial::delete/$1');


});
