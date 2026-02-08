<?php

use CodeIgniter\Autoloader\Autoloader;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */



$routes->get('/', 'Home::index');

$routes->post('contact-me', 'Home::saveContactMe');
$routes->post('field-capture', 'Home::saveFieldCapture');
$routes->get('feild-capture-list', 'Home::feildCaptureList');
$routes->get('feild-capture-all', 'Home::feildCaptureAll');

// LOGIN
$routes->get('login', 'auth::index');
$routes->post('login/auth', 'auth::auth');
$routes->get('logout', 'auth::logout');
$routes->get('register', 'auth::registerUser');
$routes->post('register/store', 'auth::storeUser');
$routes->get("reset_password", "auth::resetPassword");

