<?php

namespace App\Controllers;

use App\Models\NoticiaModel;
use App\Models\UsuarioModel;
use App\Models\RolModel;
use App\Models\HistorialModel;

class AdminNoticiaController extends BaseController
{
    public function gestionUsuarios()
    {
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
            'rolesDisponibles' => ['Lector','Editor','Validador','Administrador']
        ];

        return view('Admin/gestion_usuarios', $data);
    }

    public function asignarRol()
    {
        $rolModel = new RolModel();
        $idUsuario = $this->request->getPost('id_usuario');
        $idRol = $this->request->getPost('id_rol');

        // Insertamos en la tabla asociativa (pivote)
        $rolModel->asignarRolUsuario($idUsuario, $idRol);

        return redirect()->back()->with('msg', 'Rol asignado correctamente');
    }

    // --- PANEL DEL EDITOR (Redactar / Editar) ---

    public function redactar()
    {
        $noticiaModel = new NoticiaModel();
        $idUsuario = session()->get('id_usuario');

        // Solo vemos noticias propias que necesiten acción del editor
        $noticiasEditor = $noticiaModel->whereIn('estado', ['Borrador', 'Para Corrección'])
                                       ->where('id_usuario', $idUsuario)
                                       ->findAll();

        return view('Admin/noticia_redactar', ['noticiasEditor' => $noticiasEditor]);
    }

    public function crear()
    {
        // Retorna la vista del formulario vacío para una nueva noticia
        return view('Admin/formulario_noticia');
    }

    public function editar($id)
    {
        $noticiaModel = new NoticiaModel();
        $noticia = $noticiaModel->find($id);

        // Regla: Una noticia Publicada no puede modificarse
        if ($noticia['estado'] == 'Publicada') {
            return redirect()->back()->with('error', 'Las noticias publicadas no pueden ser modificadas.');
        }

        return view('Admin/formulario_noticia', ['noticia' => $noticia]);
    }

    public function guardar()
    {
        $noticiaModel = new NoticiaModel();
        $id = $this->request->getPost('id_noticia');
        
        $datos = [
            'titulo'     => $this->request->getPost('titulo'),
            'cuerpo'     => $this->request->getPost('cuerpo'),
            'id_usuario' => session()->get('id_usuario'),
            // Al guardar, el editor elige si queda en Borrador o pasa a Validación
            'estado'     => $this->request->getPost('estado') 
        ];

        if ($id) {
            // Si es una edición (venía de Para Corrección), actualizamos
            $noticiaModel->update($id, $datos);
            $mensaje = 'Noticia actualizada';
        } else {
            // Si es nueva
            $id = $noticiaModel->insert($datos);
            $mensaje = 'Noticia creada';
        }

        return redirect()->to('/admin/noticias/redactar')->with('msg', $mensaje);
    }

    // --- PANEL DEL VALIDADOR (Validar / Publicar) ---

    public function validar()
    {
        $noticiaModel = new NoticiaModel();
        
        // Noticias esperando aprobación
        $noticiasPendientes = $noticiaModel->where('estado', 'Lista para Validación')->findAll();

        return view('Admin/noticia_validar', ['noticiasPendientes' => $noticiasPendientes]);
    }

    public function procesarValidacion()
    {
        $noticiaModel = new NoticiaModel();
        $modelHistorial = new HistorialModel();

        $id = $this->request->getPost('id_noticia');
        $nuevoEstado = $this->request->getPost('nuevo_estado');
        $noticiaActual = $noticiaModel->find($id);

        $datosUpdate = ['estado' => $nuevoEstado];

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
            'estado_anterior'  => $noticiaActual['estado'],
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