<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//RUTAS, ACORDARME DE LOS GET Y POST
$routes->get('/', 'AutenticacionController::index');
$routes->get('inicio', 'AutenticacionController::index');
