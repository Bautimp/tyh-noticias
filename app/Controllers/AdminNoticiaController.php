<?php

namespace App\Controllers;

use App\Models\NoticiaModel;
use App\Models\HistorialModel;

class AdminNoticiaController extends BaseController
{
    // Función para cambiar el estado de una noticia
    public function cambiarEstado($id)
    {
        $modelNoticia = new NoticiaModel();
        $modelHistorial = new HistorialModel();

        // Estado anterior
        $noticiaActual = $modelNoticia->find($id);
        $nuevoEstado = $this->request->getPost('nuevo_estado');

        // Actualizar la noticia
        $modelNoticia->update($id, ['estado_actual' => $nuevoEstado]);

        // Registrar en Historial
        $modelHistorial->save([
            'noticia_id'       => $id,
            'usuario_id'       => session()->get('id_usuario'),
            'fecha_hora'       => date('Y-m-d H:i:s'),
            'accion_realizada' => 'Cambio de estado',
            'estado_anterior'  => $noticiaActual['estado_actual'],
            'estado_nuevo'     => $nuevoEstado
        ]);

        return redirect()->to('/admin/dashboard')->with('msg', 'Estado actualizado');
    }
}