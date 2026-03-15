<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Portfolio::index');
$routes->get('/about', 'Portfolio::about');
$routes->get('/projects', 'Portfolio::projects');
$routes->get('/contact', 'Portfolio::contact');
