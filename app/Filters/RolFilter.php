<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RolFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        //Verifico si está logueado
        if (!$session->get('logueado')) {
            return redirect()->to('/login')->with('msg', 'Debe iniciar sesión primero.');
        }

        //Ver si tiene el rol requerido (pasado como argumento en Routes)
        $rolesUsuario = $session->get('roles') ?? [];
        $rolRequerido = $arguments[0] ?? null;

        if (!in_array('Administrador', $rolesUsuario) && ($rolRequerido && !in_array($rolRequerido, $rolesUsuario))) {
            return redirect()->to('/inicio')->with('msg', 'No tiene permisos para acceder a esta sección.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita lógica después
    }
}