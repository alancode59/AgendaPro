<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::entrar');
$routes->get('salir', 'Auth::salir');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('/', 'Home::index');
    $routes->get('api/mensaje', 'Api\Mensaje::index');
});
