<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//RUTAS, ACORDARME DE LOS GET Y POST
$routes->get('login', 'AutenticacionController::login'); 
$routes->post('login', 'AutenticacionController::validar');
$routes->get('login/invitado', 'AutenticacionController::invitado');
$routes->get('registro', 'AutenticacionController::registro'); 
$routes->post('registro', 'AutenticacionController::registrar');
$routes->get('logout', 'AutenticacionController::logout');
$routes->get('inicio', 'AutenticacionController::index');
$routes->get('/', 'AutenticacionController::index');