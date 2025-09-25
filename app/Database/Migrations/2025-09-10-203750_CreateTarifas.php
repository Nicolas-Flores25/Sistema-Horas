<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTarifas extends Migration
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
            'precio_km' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2', // ejemplo: 3.50 (Q por km)
            ],
            'vigencia_desde' => [
                'type' => 'DATE',
            ],
            'vigencia_hasta' => [
                'type' => 'DATE',
                'null' => true, // si está en NULL, es la tarifa actual
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('tarifas');
    }

    public function down()
    {
        $this->forge->dropTable('tarifas');
    }
}
