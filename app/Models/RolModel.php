<?php

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id_usuario'; 
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_usuario',
        'nombre_rol'
        ];

    public function buscarRol($id_usuario, $nombre_rol){
        return $this->where(['id_usuario' => $id_usuario,
                             'nombre_rol' => $nombre_rol])
                    ->first();
    }

    public function eliminarRol($id_usuario, $nombre_rol){
        return $this->where(['id_usuario' => $id_usuario,
                             'nombre_rol' => $nombre_rol])
                    ->delete();
    }
}