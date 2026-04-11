<?php

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table            = 'roles';
    protected $primaryKey       = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    public function verificarUsuarios($nombre_usuario, $clave_plana) {
    $usuario = $this->where('nombre_usuario', $nombre_usuario)->first();

    if ($usuario && password_verify($clave_plana, $usuario['clave'])) {
        return $usuario; // Entra
    }

    return null; // Login errado
}
}