<?php

namespace App\Models;

use CodeIgniter\Model;

class HistorialModel extends Model
{
    protected $table = 'historial';
    protected $primaryKey = 'id_historial';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_noticia', 
        'id_usuario', 
        'fecha',
        'estado_anterior',
        'estado_nuevo'
    ];

    // Trae las noticias publicadas
    public function obtenerHistorialNoticia($id_noticia){
        return $this->where('id_noticia', $id_noticia)
                    ->orderBy('fecha', 'DESC')
                    ->findAll();
    }
}