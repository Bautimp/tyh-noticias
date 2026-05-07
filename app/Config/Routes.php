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
$routes->get('/', 'AutenticacionController::invitado');
$routes->get('inicio', 'AutenticacionController::index');
$routes->get('noticia/(:num)', 'AdminNoticiaController::detalle/$1');
// Rutas de Administración


$routes->group('admin', function($routes) {
    $routes->get('usuarios', 'AdminNoticiaController::gestionUsuarios');
    $routes->post('usuarios/asignar-rol', 'AdminNoticiaController::asignarRol');
        
    // Gestión de Noticias (Editor)
    $routes->get('noticias/redactar', 'AdminNoticiaController::redactar', ['filter' => 'tieneRol:Editor']);
    $routes->get('noticias/crear', 'AdminNoticiaController::crear', ['filter' => 'tieneRol:Editor']);
    $routes->post('noticias/guardar', 'AdminNoticiaController::guardar', ['filter' => 'tieneRol:Editor']);
    $routes->get('noticias/editar/(:num)', 'AdminNoticiaController::editar/$1', ['filter' => 'tieneRol:Editor']);
        
    // Validación de Noticias (Validador)
    $routes->get('noticias/pendientes', 'AdminNoticiaController::validar', ['filter' => 'tieneRol:Validador']);
    $routes->post('noticias/procesar-validacion', 'AdminNoticiaController::procesarValidacion', ['filter' => 'tieneRol:Validador']);
    $routes->get('noticias/historial', 'AdminNoticiaController::historial', ['filter' => 'tieneRol:Validador']);
});