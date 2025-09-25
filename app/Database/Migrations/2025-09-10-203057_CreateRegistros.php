<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRegistros extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'usuario_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'fecha' => [
                'type' => 'DATE',
            ],
            'horas_extra' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2', // ejemplo: 4.50 horas
                'default'    => 0,
            ],
            'kilometros' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2', // ejemplo: 123.45 km
                'default'    => 0,
            ],
            'gasto_gasolina' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('registros');
    }

    public function down()
    {
        $this->forge->dropTable('registros');
    }
}
