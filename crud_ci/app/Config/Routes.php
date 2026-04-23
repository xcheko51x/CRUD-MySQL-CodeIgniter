<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/usuarios', 'Usuarios::index');
$routes->get('/usuarios/create', 'Usuarios::create');
$routes->post('/usuarios/store', 'Usuarios::store');
$routes->get('/usuarios/edit/(:num)', 'Usuarios::edit/$1');
$routes->post('/usuarios/update/(:num)', 'Usuarios::update/$1');
$routes->get('/usuarios/delete/(:num)', 'Usuarios::delete/$1');