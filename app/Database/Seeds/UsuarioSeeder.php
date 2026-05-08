<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_usuario'     => 7,
                'nombre_usuario' => 'admin',
                'clave'          => '$2y$10$hqtXWe2pvqShQb0bp1jO5OTT.2UR8.MjHzDyFEuvcNhAhqJpBb9Sa',
            ],
            [
                'id_usuario'     => 8,
                'nombre_usuario' => 'editor',
                'clave'          => '$2y$10$F.fVYQElnddUxmFPlQNmvuiXg2SL1h2bEAeZWI9i0KrtaXjEX8mOK',
            ],
            [
                'id_usuario'     => 9,
                'nombre_usuario' => 'validador',
                'clave'          => '$2y$10$mgCHldzNIGGXqmP8DFcSluJR8KAAUlNuaS42OyGYz9ZbizsB144ii',
            ],
            [
                'id_usuario'     => 10,
                'nombre_usuario' => 'juan',
                'clave'          => '$2y$10$0E.pHANwOQVjbQxVm3Z4Quzbq4zoyP/xCZ/zvlWZ44iD1ij.YGt8i',
            ],
        ];

        $this->db->table('usuarios')->insertBatch($data);
    }
}