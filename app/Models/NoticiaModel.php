<?php

namespace App\Models;

use CodeIgniter\Model;

class NoticiaModel extends Model
{
    protected $table = 'noticias';
    protected $primaryKey = 'id_noticia';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_usuario', 
        'titulo', 
        'resumen', 
        'contenido', 
        'imagen', 
        'estado_actual'
    ];

    // Trae las noticias publicadas
    public function obtenerNoticiasPublicadas(){
        return $this->where('estado_actual', 'Publicada')
                    ->orderBy('fecha_publicacion', 'DESC')
                    ->findAll();
    }
}