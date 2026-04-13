<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'nombre_usuario', 
        'clave'
    ];

    public function verificarUsuarios($nombre_usuario, $clavePlana) {
        $usuario = $this->where('nombre_usuario', $nombre_usuario)->first();

        if ($usuario && password_verify($clavePlana, $usuario['clave'])) {
            return $usuario; // Entra
        }

        return null; // Login errado
    }

    //Método para hashear la contraseña
    public function hashearClave($pass){
            $pass = password_hash($pass, PASSWORD_DEFAULT);
        return $pass;
    }
}