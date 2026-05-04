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

// Rutas de Administración
$routes->get('admin/', 'AutenticacionController::verificarRolAdmin');

$routes->group('admin', function($routes) {
    $routes->get('usuarios', 'AdminNoticiaController::gestionUsuarios');
    $routes->post('usuarios/asignar-rol', 'AdminNoticiaController::asignarRol');
        
    // Gestión de Noticias (Editor)
    $routes->get('noticias/redactar', 'AdminNoticiaController::redactar');
    $routes->get('noticias/crear', 'AdminNoticiaController::crear');
    $routes->post('noticias/guardar', 'AdminNoticiaController::guardar');
    $routes->get('noticias/editar/(:num)', 'AdminNoticiaController::editar/$1');
        
    // Validación de Noticias (Validador)
    $routes->get('noticias/pendientes', 'AdminNoticiaController::validar');
    $routes->post('noticias/procesar-validacion', 'AdminNoticiaController::procesarValidacion');
        
    // Historial de Estados
    $routes->get('noticias/historial', 'AdminNoticiaController::historial');
});