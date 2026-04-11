<?php

namespace App\Controllers;

class AutenticacionController extends BaseController
{
    public function registrar(){
        $usuarioModel = new App\Models\UsuarioModel();

        $clavePlana = $this->request->getPost('clave');
        $claveHasheada = $usuarioModel->hashearClave($clavePlana);

        $usuarioModel->save([
            'nombre_usuario' => $this->request->getPost('nombre_usuario'),
            'clave'          => $claveHasheada,
        ]);

        return redirect()->to('/login')->with('msg', 'Cuenta creada');
}

    public function index(): string{
        return view('Public/inicio');
    }
}
