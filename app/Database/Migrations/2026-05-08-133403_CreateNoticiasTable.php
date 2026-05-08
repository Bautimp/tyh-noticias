<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateTyHNoticiasTables extends Migration
{
    public function up()
    {
        // --- TABLA: USUARIOS ---
        $this->forge->addField([
            'id_usuario' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => false,
                'auto_increment' => true,
            ],
            'nombre_usuario' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'unique'     => true,
            ],
            'clave' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'comment'    => 'Password Hasheada',
            ],
        ]);
        $this->forge->addKey('id_usuario', true);
        $this->forge->createTable('usuarios');

        // --- TABLA: NOTICIAS ---
        $this->forge->addField([
            'id_noticia' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'id_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'titulo' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'descripcion' => [
                'type'       => 'VARCHAR',
                'constraint' => 1000,
            ],
            'imagen' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'fecha_creacion' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'fecha_publicacion' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'estado_actual' => [
                'type'       => 'ENUM',
                'constraint' => ['Borrador', 'Lista para Validacion', 'Para Correccion', 'Publicada', 'Expirada', 'Anulada'],
                'default'    => 'Borrador',
            ],
        ]);
        $this->forge->addKey('id_noticia', true);
        $this->forge->addForeignKey('id_usuario', 'usuarios', 'id_usuario', 'CASCADE', 'CASCADE');
        $this->forge->createTable('noticias');

        // --- TABLA: ROLES ---
        $this->forge->addField([
            'id_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'nombre_rol' => [
                'type'       => 'ENUM',
                'constraint' => ['Lector', 'Editor', 'Validador', 'Administrador'],
            ],
        ]);
        $this->forge->addPrimaryKey(['id_usuario', 'nombre_rol']);
        $this->forge->addForeignKey('id_usuario', 'usuarios', 'id_usuario', 'CASCADE', 'CASCADE');
        $this->forge->createTable('roles');

        // --- TABLA: HISTORIAL ---
        $this->forge->addField([
            'id_historial' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'id_noticia' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'id_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'fecha' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'estado_anterior' => [
                'type'       => 'ENUM',
                'constraint' => ['Borrador', 'Lista para Validacion', 'Para Correccion', 'Publicada', 'Expirada', 'Anulada'],
            ],
            'estado_nuevo' => [
                'type'       => 'ENUM',
                'constraint' => ['Borrador', 'Lista para Validacion', 'Para Correccion', 'Publicada', 'Expirada', 'Anulada'],
            ],
        ]);
        $this->forge->addKey('id_historial', true);
        $this->forge->addForeignKey('id_noticia', 'noticias', 'id_noticia', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_usuario', 'usuarios', 'id_usuario', 'CASCADE', 'CASCADE');
        $this->forge->createTable('historial');
    }

    public function down()
    {
        // El orden inverso para evitar errores de llaves foráneas
        $this->forge->dropTable('historial', true);
        $this->forge->dropTable('roles', true);
        $this->forge->dropTable('noticias', true);
        $this->forge->dropTable('usuarios', true);
    }
}