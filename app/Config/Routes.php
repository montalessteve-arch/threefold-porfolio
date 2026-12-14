<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('people/(:segment)', 'Home::profile/$1');
$routes->get('projects', 'Projects::index');
$routes->get('contact', 'Contact::index');
$routes->post('contact/send', 'Contact::send');
$routes->get('school', 'School::index');
$routes->get('developers', 'Developers::index');
