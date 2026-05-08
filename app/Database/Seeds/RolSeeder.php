<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id_usuario' => 7, 'nombre_rol' => 'Administrador'],
            ['id_usuario' => 8, 'nombre_rol' => 'Editor'],
            ['id_usuario' => 9, 'nombre_rol' => 'Validador'],
        ];

        $this->db->table('roles')->insertBatch($data);
    }
}