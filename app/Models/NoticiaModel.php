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
        'descripcion', 
        'imagen', 
        'estado_actual',
        'fecha_publicacion'
    ];

    //Métodos

    // Trae las noticias publicadas
    public function obtenerNoticiasPublicadas(){
        $this->updateNoticiasExpiradas();
        return $this->where('estado_actual', 'Publicada')
                    ->orderBy('fecha_publicacion', 'DESC')
                    ->findAll(5);
    }

    public function updateNoticiasExpiradas(){
        $fechaLimite = date('Y-m-d H:i:s', strtotime('-5 days'));

        return $this->where('estado_actual', 'Publicada')
                    ->where('fecha_publicacion <=', $fechaLimite)
                    ->set(['estado_actual' => 'Expirada'])
                    ->update();
    }

    // Traer noticias que estén en el borrador
    public function obtenerBorradores($idUsuario){
        return $this->whereIn('estado_actual', ['Borrador', 'Para Corrección'])
                                    ->where('id_usuario', $idUsuario)
                                    ->findAll();
    }

    // Traer noticias listas para validar
    public function obtenerNoticiasValidar(){
        return $this->where('estado_actual', 'Lista para Validación')
                    ->orderBy('fecha_creacion', 'ASC') 
                    ->findAll();
    }

}