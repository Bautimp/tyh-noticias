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
        $noticiasEditor = $noticiaModel->obtenerBorradores($idUsuario);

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
        $historialModel = new HistorialModel();

        $id_noticia = $this->request->getPost('id_noticia');
        $estado = $this->request->getPost('estado');

        $datos = [
            'titulo'        => $this->request->getPost('titulo'),
            'descripcion'   => $this->request->getPost('descripcion'),
            'id_usuario'    => session()->get('id_usuario'),
            'estado_actual' => $estado
        ];

        // CONTROLES IMAGEN
        $img = $this->request->getFile('imagen');

        if ($img && $img->isValid() && !$img->hasMoved()) {
            
            // 1. Control de Tamaño (5MB = 5 * 1024 * 1024 bytes)
            $maxSize = 5 * 1024 * 1024; 
            if ($img->getSize() > $maxSize) {
                return redirect()->back()->withInput()->with('error', 'La imagen supera el límite de 5MB.');
            }

            // 2. Control de Extensión
            $ext = $img->getExtension();
            $tiposValidos = ['jpg', 'png', 'JPG', 'PNG'];

            if (in_array($ext, $tiposValidos)) {
                $nombreImagen = $img->getRandomName();

                if ($img->move(FCPATH . 'uploads/noticias', $nombreImagen)) {
                    $datos['imagen'] = $nombreImagen;
                }else{
                    return redirect()->back()->withInput()->with('error', 'Error al mover la imagen');
                }
            }else{
                return redirect()->back()->withInput()->with('error', 'La imagen es inválida.');
            }
        }

        // HISTORIAL según si es noticia nueva
        if ($id_noticia) {
            $noticiaPrevia = $noticiaModel->find($id_noticia);
            
            if ($noticiaModel->update($id_noticia, $datos)) {
                $historialModel->save([
                    'id_noticia'      => $id_noticia,
                    'id_usuario'      => session()->get('id_usuario'),
                    'fecha'           => date('Y-m-d H:i:s'),
                    'estado_anterior' => $noticiaPrevia['estado_actual'],
                    'estado_nuevo'    => $estado
                ]);
                $mensaje = 'Noticia actualizada correctamente';
            }
        } else {
            // Es nueva noticia insert
            $nuevoId = $noticiaModel->insert($datos);
            if ($nuevoId) {
                $historialModel->save([
                    'id_noticia'      => $nuevoId,
                    'id_usuario'      => session()->get('id_usuario'),
                    'fecha'           => date('Y-m-d H:i:s'),
                    'estado_anterior' => 'Borrador',
                    'estado_nuevo'    => $estado
                ]);
                $mensaje = 'Noticia creada correctamente';
            }
        }

        return redirect()->to('/admin/noticias/redactar')->with('msg', $mensaje);
    }


    public function validar(){
        $noticiaModel = new \App\Models\NoticiaModel();
        
        // Obtenemos las noticias filtrando por estado
        $noticiasPendientes = $noticiaModel->obtenerNoticiasValidar();

        return view('Admin/noticia_validar', ['noticiasPendientes' => $noticiasPendientes]);
    }

    public function procesarValidacion(){
        $noticiaModel = new NoticiaModel();
        $historialModel = new HistorialModel();

        $id = $this->request->getPost('id_noticia');
        $nuevoEstado = $this->request->getPost('nuevo_estado');
        $noticiaActual = $noticiaModel->find($id);

        $datosUpdate['estado_actual'] = $nuevoEstado;

        // si pasa a Publicada, se asigna fecha de publicación
        if ($nuevoEstado == 'Publicada') {
            $datosUpdate['fecha_publicacion'] = date('Y-m-d H:i:s');
        }

        $noticiaModel->update($id, $datosUpdate);

        // Registrar en Historial
        $historialModel->save([
            'id_noticia'      => $id,
            'id_usuario'      => session()->get('id_usuario'),
            'fecha'      => date('Y-m-d H:i:s'),
            'estado_anterior'  => $noticiaActual['estado_actual'],
            'estado_nuevo'     => $nuevoEstado
        ]);

        return redirect()->to('/admin/noticias/pendientes')->with('msg', 'Validación procesada');
    }

    public function historial(){
        $noticiaModel = new NoticiaModel();
        $historialModel = new HistorialModel();

        $idNoticia = $this->request->getGet('id_noticia');
        $todas = $noticiaModel->findAll();
        
        $data = ['todasLasNoticias' => $todas];

        if ($idNoticia) {
            $data['historial'] = $historialModel->obtenerHistorialNoticia($idNoticia);
        }

        return view('Admin/historial_noticias', $data);
    }

    public function detalle($id){
        $noticiaModel = new \App\Models\NoticiaModel();
        
        // Buscamos la noticia por su ID
        $noticia = $noticiaModel->find($id);

        // Verificación no existe o no está publicada
        if (!$noticia || $noticia['estado_actual'] !== 'Publicada') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("La noticia no existe o no está disponible.");
        }

        return view('public/noticia_detalle', ['noticia' => $noticia]);
    }
}
