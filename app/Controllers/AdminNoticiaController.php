<?php

namespace App\Controllers;

use App\Models\NoticiaModel;
use App\Models\UsuarioModel;
use App\Models\RolModel;
use App\Models\HistorialModel;

class AdminNoticiaController extends BaseController
{
    public function gestionUsuarios(){
        $usuarioModel = new UsuarioModel();
        $rolModel = new RolModel();

        // Obtenemos todos los usuarios
        $usuarios = $usuarioModel->findAll();
        
        // Para cada usuario, cargamos sus roles actuales
        foreach ($usuarios as &$usuario) {
            $usuario['roles'] = $rolModel->obtenerRoles($usuario['id_usuario']);
        }

        $data = [
            'usuarios'         => $usuarios,
            'rolesDisponibles' => ['Editor','Validador','Administrador']
        ];

        return view('Admin/gestion_usuarios', $data);
    }

    public function asignarRol(){
        $rolModel = new RolModel();
        $idUsuario = $this->request->getPost('id_usuario');
        $nombre_rol = $this->request->getPost('nombre_rol');

        $asignacion = $rolModel->asignarRolUsuario($idUsuario, $nombre_rol);
        // Insertamos en la tabla asociativa (pivote)
        if($asignacion == false){
            return redirect()->back()->with('error', 'El usuario ya tiene ese rol');
        }elseif(isset($asignacion)){
            return redirect()->back()->with('msg', 'Rol asignado correctamente');
        }
        return redirect()->back()->with('error', 'No se ha podido asignar el Rol');
    }

    // --- PANEL DEL EDITOR (Redactar / Editar) ---

    public function redactar(){
        $noticiaModel = new NoticiaModel();
        $idUsuario = session()->get('id_usuario');

        // Solo vemos noticias propias que necesiten acción del editor
        $noticiasEditor = $noticiaModel->whereIn('estado_actual', ['Borrador', 'Para Corrección'])
                                       ->where('id_usuario', $idUsuario)
                                       ->findAll();

        return view('Admin/noticia_redactar', ['noticiasEditor' => $noticiasEditor]);
    }

    public function crear(){
        // Retorna la vista del formulario vacío para una nueva noticia
        return view('Admin/formulario_noticia');
    }

    public function editar($id){
        $noticiaModel = new NoticiaModel();
        $noticia = $noticiaModel->find($id);

        if ($noticia['estado_actual'] == 'Publicada') {
            return redirect()->back()->with('error', 'Las noticias publicadas no pueden ser modificadas.');
        }

        return view('Admin/formulario_noticia', ['noticia' => $noticia]);
    }

    public function guardar(){
        $noticiaModel = new NoticiaModel();
        $id_noticia = $this->request->getPost('id_noticia');
        $estado = $this->request->getPost('estado');
        
        $datos = [
            'titulo'     => $this->request->getPost('titulo'),
            'descripcion'     => $this->request->getPost('descripcion'),
            'id_usuario' => session()->get('id_usuario'),
            'estado_actual'=> $estado
        ];

        if ($id_noticia) {
            // Si es una edición (venía de Para Corrección), actualizamos
            $noticiaModel->update($id_noticia, $datos);
            $mensaje = 'Noticia actualizada';
        } else {
            // Si es nueva
            $id_noticia = $noticiaModel->insert($datos);
            $mensaje = 'Noticia creada';
        }

        return redirect()->to('/admin/noticias/redactar')->with('msg', $mensaje);
    }

    // --- PANEL DEL VALIDADOR (Validar / Publicar) ---

    public function validar(){
        $noticiaModel = new \App\Models\NoticiaModel();
        
        // Obtenemos las noticias filtrando por estado
        $noticiasPendientes = $noticiaModel->where('estado_actual', 'Lista para Validación')
                                        ->orderBy('fecha_creacion', 'ASC') 
                                        ->findAll();

        return view('Admin/noticia_validar', ['noticiasPendientes' => $noticiasPendientes]);
    }

    public function procesarValidacion()
    {
        $noticiaModel = new NoticiaModel();
        $modelHistorial = new HistorialModel();

        $id = $this->request->getPost('id_noticia');
        $nuevoEstado = $this->request->getPost('nuevo_estado');
        $noticiaActual = $noticiaModel->find($id);

        $datosUpdate = ['estado_actual' => $nuevoEstado];

        // Regla: Si pasa a Publicada, se asigna fecha automática
        if ($nuevoEstado == 'Publicada') {
            $datosUpdate['fecha_publicacion'] = date('Y-m-d H:i:s');
        }

        $noticiaModel->update($id, $datosUpdate);

        // Registrar en Historial
        $modelHistorial->save([
            'noticia_id'      => $id,
            'usuario_id'      => session()->get('id_usuario'),
            'fecha_hora'      => date('Y-m-d H:i:s'),
            'accion_realizada' => 'Validación de contenido',
            'estado_anterior'  => $noticiaActual['estado_actual'],
            'estado_nuevo'     => $nuevoEstado
        ]);

        return redirect()->to('/admin/noticias/pendientes')->with('msg', 'Validación procesada');
    }

    // --- HISTORIAL ---

    public function historial()
    {
        $noticiaModel = new NoticiaModel();
        $historialModel = new HistorialModel();

        $idNoticia = $this->request->getGet('id_noticia');
        $todas = $noticiaModel->findAll();
        
        $data = ['todasLasNoticias' => $todas];

        if ($idNoticia) {
            $data['historial'] = $historialModel->where('noticia_id', $idNoticia)
                                                ->orderBy('fecha_hora', 'DESC')
                                                ->findAll();
        }

        return view('Admin/historial_noticias', $data);
    }
}