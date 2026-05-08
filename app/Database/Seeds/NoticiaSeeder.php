<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NoticiaSeeder extends Seeder
{
    public function run()
    {
        // --- VOLCADO DE DATOS: TABLA NOTICIAS ---
        $noticias = [
            [
                'id_noticia'        => 39,
                'id_usuario'        => 8,
                'titulo'            => 'Un mapa "mundi" para todo el mundo',
                'descripcion'       => 'El mapa Equal Earth es ideal para escuelas, organizaciones o cualquier persona que necesite un mapa que muestre los países y continentes en su tamaño real...',
                'imagen'            => '1778248732_d7daaa1472a8312c4978.jpg',
                'fecha_creacion'    => '2026-05-08 13:56:19',
                'fecha_publicacion' => '2026-05-08 16:59:15',
                'estado_actual'     => 'Publicada',
            ],
            [
                'id_noticia'        => 40,
                'id_usuario'        => 8,
                'titulo'            => 'Salto de la negra libre',
                'descripcion'       => 'Hermosa cascada ubicada en el Valle de Pancanta. Partiendo desde el puesto de Don Perez, el sendero, luego de una hora aproximadamente...',
                'imagen'            => '1778248881_ce0a63f33f010195a0dc.jpg',
                'fecha_creacion'    => '2026-05-08 14:01:21',
                'fecha_publicacion' => '2026-05-08 17:03:22',
                'estado_actual'     => 'Publicada',
            ],
            [
                'id_noticia'        => 41,
                'id_usuario'        => 8,
                'titulo'            => 'Visite el Potrero de los Funes!',
                'descripcion'       => 'La localidad se fundó el 21 de octubre de 1975 mediante la Ley n.º 5.385, separándose oficialmente de la localidad de El Volcán...',
                'imagen'            => '1778248924_b11725c0e82dce87dc45.jpg',
                'fecha_creacion'    => '2026-05-08 14:02:04',
                'fecha_publicacion' => '2026-05-08 17:03:24',
                'estado_actual'     => 'Publicada',
            ],
            [
                'id_noticia'        => 42,
                'id_usuario'        => 8,
                'titulo'            => 'Siete Cajones, donde el río es atrapado por las rocas',
                'descripcion'       => 'En la bifurcación de entrada se puede admirar el Caldén Centenario, siguiendo por un camino de tierra, a tan solo 3 km encontramos los “7 cajones”...',
                'imagen'            => '1778248991_2c16e9e99b3c38299535.jpg',
                'fecha_creacion'    => '2026-05-08 14:03:11',
                'fecha_publicacion' => '2026-05-08 17:03:26',
                'estado_actual'     => 'Publicada',
            ],
        ];

        $this->db->table('noticias')->insertBatch($noticias);

        // --- VOLCADO DE DATOS: TABLA HISTORIAL ---
        $historial = [
            ['id_historial' => 64, 'id_noticia' => 39, 'id_usuario' => 8, 'fecha' => '2026-05-08 16:56:19', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Borrador'],
            ['id_historial' => 65, 'id_noticia' => 39, 'id_usuario' => 8, 'fecha' => '2026-05-08 16:56:24', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Lista para Validacion'],
            ['id_historial' => 66, 'id_noticia' => 39, 'id_usuario' => 9, 'fecha' => '2026-05-08 16:56:39', 'estado_anterior' => 'Lista para Validacion', 'estado_nuevo' => 'Para Correccion'],
            ['id_historial' => 67, 'id_noticia' => 39, 'id_usuario' => 8, 'fecha' => '2026-05-08 16:56:54', 'estado_anterior' => 'Para Correccion', 'estado_nuevo' => 'Lista para Validacion'],
            ['id_historial' => 68, 'id_noticia' => 39, 'id_usuario' => 7, 'fecha' => '2026-05-08 16:58:36', 'estado_anterior' => 'Lista para Validacion', 'estado_nuevo' => 'Para Correccion'],
            ['id_historial' => 69, 'id_noticia' => 39, 'id_usuario' => 8, 'fecha' => '2026-05-08 16:58:52', 'estado_anterior' => 'Para Correccion', 'estado_nuevo' => 'Borrador'],
            ['id_historial' => 70, 'id_noticia' => 39, 'id_usuario' => 8, 'fecha' => '2026-05-08 16:58:58', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Borrador'],
            ['id_historial' => 71, 'id_noticia' => 39, 'id_usuario' => 8, 'fecha' => '2026-05-08 16:59:01', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Lista para Validacion'],
            ['id_historial' => 72, 'id_noticia' => 39, 'id_usuario' => 9, 'fecha' => '2026-05-08 16:59:15', 'estado_anterior' => 'Lista para Validacion', 'estado_nuevo' => 'Publicada'],
            ['id_historial' => 73, 'id_noticia' => 40, 'id_usuario' => 8, 'fecha' => '2026-05-08 17:01:21', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Lista para Validacion'],
            ['id_historial' => 74, 'id_noticia' => 41, 'id_usuario' => 8, 'fecha' => '2026-05-08 17:02:04', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Lista para Validacion'],
            ['id_historial' => 75, 'id_noticia' => 42, 'id_usuario' => 8, 'fecha' => '2026-05-08 17:03:11', 'estado_anterior' => 'Borrador', 'estado_nuevo' => 'Lista para Validacion'],
            ['id_historial' => 76, 'id_noticia' => 40, 'id_usuario' => 9, 'fecha' => '2026-05-08 17:03:22', 'estado_anterior' => 'Lista para Validacion', 'estado_nuevo' => 'Publicada'],
            ['id_historial' => 77, 'id_noticia' => 41, 'id_usuario' => 9, 'fecha' => '2026-05-08 17:03:24', 'estado_anterior' => 'Lista para Validacion', 'estado_nuevo' => 'Publicada'],
            ['id_historial' => 78, 'id_noticia' => 42, 'id_usuario' => 9, 'fecha' => '2026-05-08 17:03:26', 'estado_anterior' => 'Lista para Validacion', 'estado_nuevo' => 'Publicada'],
        ];

        $this->db->table('historial')->insertBatch($historial);
    }
}