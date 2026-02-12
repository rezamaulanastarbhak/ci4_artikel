<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'ArticleController::index');
$routes->get('/article/(:num)', 'ArticleController::detail/$1');

// Categories
$routes->get('/categories', 'CategoryController::index');
$routes->get('/categories/create', 'CategoryController::create');
$routes->post('/categories/store', 'CategoryController::store');

// Articles
$routes->get('/articles/create', 'ArticleController::create');
$routes->post('/articles/store', 'ArticleController::store');
