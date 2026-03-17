<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Portfolio::index');    
$routes->get('home', 'Portfolio::index'); 
$routes->get('/about', 'Portfolio::about');
$routes->get('/projects', 'Portfolio::projects');
$routes->get('/contact', 'Portfolio::contact');

$routes->get('login', 'Auth::index');      // show login form
$routes->post('login', 'Auth::login');     // handle login form submission
$routes->get('logout', 'Auth::logout');    // logout
$routes->get('admin_home', 'Admin::index'); // your admin dashboard
$routes->post('admin/saveHero', 'Admin::saveHero');
$routes->post('admin/addProject', 'Admin::addProject');
$routes->get('projects', 'Admin::getProjects');
$routes->post('admin/saveExperience', 'Admin::saveExperience');
$routes->post('admin/saveSkill', 'Admin::saveSkill');
$routes->post('admin/saveAbout', 'Admin::saveAbout');
$routes->post('admin/saveSocial', 'Admin::saveSocial');
$routes->get('admin/contacts', 'Admin::contacts');
$routes->post('admin/saveContacts', 'Admin::saveContacts');