<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearTablas extends Migration
{
    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];

        // Vendedores
        $this->forge->addField([
            'id'     => $id,
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('vendedores');

        // Ventas: cada venta pertenece a un vendedor
        $this->forge->addField([
            'id'          => $id,
            'vendedor_id' => ['type' => 'INT', 'unsigned' => true],
            'fecha'       => ['type' => 'DATE'],
            'monto'       => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('vendedor_id', 'vendedores', 'id');
        $this->forge->createTable('ventas');

        // Reglas de comisión
        $this->forge->addField([
            'id'           => $id,
            'monto_minimo' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'porcentaje'   => ['type' => 'DECIMAL', 'constraint' => '5,4'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('reglas');
    }

    public function down()
    {
        // Primero ventas, porque depende de vendedores
        $this->forge->dropTable('ventas', true);
        $this->forge->dropTable('vendedores', true);
        $this->forge->dropTable('reglas', true);
    }
}