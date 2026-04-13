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

    public function asignarRolUsuario($idUsuario, $nombre_rol){
        $rolExistente = $this->buscarRol($idUsuario, $nombre_rol);

        if ($rolExistente) {
            return false; // Ya tiene ese rol
        } else {
            
            $datos = [
                'id_usuario' => $idUsuario,
                'nombre_rol' => $nombre_rol
            ];
            
            return $this->insert($datos);
        }
    }
        
    public function obtenerRoles($id_usuario) {

        $resultados = $this->where('id_usuario', $id_usuario)
                           ->orderBy('nombre_rol', 'DESC')
                           ->findAll();

        if (empty($resultados)) {
            return ['Lector'];
        }

        return array_column($resultados, 'nombre_rol');
    }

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