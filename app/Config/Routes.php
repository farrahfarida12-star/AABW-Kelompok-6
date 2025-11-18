<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/Account1', 'Account1::index');
$routes->get('/Account1/new', 'Account1::new');
$routes->post('/Account1', 'Account1::store');
$routes->get('Account1/edit/(:any)', 'Account1::edit/$1');
$routes->put('/Account1/edit/(:any)', 'Account1::update/$1');
$routes->delete('/Account1/(:any)', 'Account1::destroy/$1');

$routes->get('/Account2/new', 'Account2::new');
$routes->get('/Account2/(:segment)/edit', 'Account2::edit/$1');
$routes->post('/Account2/(:any)', 'Account2::delete/$1');

$routes->get('/Account3/new', 'Account3::new');
$routes->post('/Account3/new', 'Account3::create');
$routes->get('/Account3/(:segment)/edit', 'Account3::edit/$1');

$routes->resource('Account2');
$routes->resource('Account3');
