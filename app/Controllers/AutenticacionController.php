<?php

namespace App\Controllers;

class AutenticacionController extends BaseController
{

    public function logout() {
        // Destruimos por completo la sesión del usuario
        session()->destroy();

        // Redirigimos a la pantalla de login con un mensaje
        return redirect()->to('/login')->with('msg', 'Has cerrado sesión exitosamente.');
    }

    public function registrar() {
        $usuarioModel = new \App\Models\UsuarioModel();
        $rolModel = new \App\Models\RolModel();

        $nombre_usuario = trim($this->request->getPost('nombre_usuario'));
        $clavePlana = $this->request->getPost('clave');
        $claveConfirmar = $this->request->getPost('clave_confirmar');

        if (empty($nombre_usuario) || empty($clavePlana)) {
            return redirect()->back()->withInput()->with('error', 'Complete los campos');
        }
        if ($clavePlana !== $claveConfirmar) {
            return redirect()->back()->withInput()->with('error', 'Las contraseñas tienen que ser igualees'); 
        }

        // Comprobar si el usuario ya existe
        $usuarioExistente = $usuarioModel->where('nombre_usuario', $nombre_usuario)->first();

        if ($usuarioExistente) {
            return redirect()->back()->withInput()->with('error', 'El usuario ya existe, elija otro nombre');
        }

        $claveHasheada = $usuarioModel->hashearClave($clavePlana);

        $datosNuevoUsuario = [
            'nombre_usuario' => $nombre_usuario,
            'clave'          => $claveHasheada,
        ];

        $idNuevoUsuario = $usuarioModel->insert($datosNuevoUsuario);
        return redirect()->to('/login')->with('msg', 'Cuenta creada, inicie sesión');
    }

    public function validar(){
        $usuarioModel = new \App\Models\UsuarioModel();
        $rolModel = new \App\Models\RolModel();

        $nombre_usuario = $this->request->getPost('nombre_usuario');
        $clavePlana = $this->request->getPost('clave');

        $usuario = $usuarioModel->verificarUsuarios($nombre_usuario, $clavePlana);

        if ($usuario) {
            // Array de roles
            $rolesUsuario = $rolModel->obtenerRoles($usuario['id_usuario']);

            $datosSesion = [
                'id_usuario'     => $usuario['id_usuario'],
                'nombre_usuario' => $usuario['nombre_usuario'],
                'logueado'       => true,
                'roles'          => $rolesUsuario
            ];

            session()->set($datosSesion);

            return redirect()->to('inicio')->with('msg', '¡Bienvenido de nuevo!');
        } else {
            return redirect()->back()->with('msg', 'Usuario o contraseña incorrectos');
        }
    }

    public function invitado(){

        $datosSesion = [
                'nombre_usuario' => "Invitado",
                'logueado'       => false,
                'roles'          => ['Lector']
            ];
            session()->set($datosSesion);
            return redirect()->to('inicio')->with('msg', '¡Bienvenido de nuevo!');

    }

    public function index(){
        $noticiaModel = new \App\Models\NoticiaModel();

        // Buscamos las últimas 5 noticias mas recientes
        $datos['noticias'] = $noticiaModel->where('estado_actual', 'Publicada')
                                          ->orderBy('fecha_publicacion', 'DESC')
                                          ->findAll(5);

        return view('Public/inicio', $datos);
    }

    public function login(): string{
        return view('Autenticacion/login');
    }

    public function registro(): string {
        return view('Autenticacion/registro');
    }

    public function verificarRolAdmin(){
        $rolModel = new \App\Models\rolModel();
        $idUsuario = session()->get('id_usuario');
        $rolesUsuario = $rolModel->obtenerRoles($idUsuario);

        switch(uri_string()){
            case "admin/noticia_redactar":
                $rolNecesario = "Editor";
                break;

            case "admin/noticia_validar":
                $rolNecesario = "Editor";
                break;
            
            case "admin/formulario_noticia":
                $rolNecesario = "Editor";
                break;
            
            case "admin/historial_noticias":
                $rolNecesario = "Validador";
        }

        // Si el usuario tiene alguno de los roles necesarios O es administrador
        if((in_array($rolNecesario, $rolesUsuario)) || in_array("Administrador", $rolesUsuario)){
                
        }
    }



}
