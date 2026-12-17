<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatosIniciales extends Seeder
{
    public function run()
    {
        // Vacía las tablas para poder ejecutar el seeder varias veces
        $this->db->disableForeignKeyChecks();
        $this->db->table('ventas')->truncate();
        $this->db->table('vendedores')->truncate();
        $this->db->table('reglas')->truncate();
        $this->db->enableForeignKeyChecks();

        $this->db->table('vendedores')->insertBatch([
            ['id' => 1, 'nombre' => 'Perico P'],
            ['id' => 2, 'nombre' => 'Zoila B'],
            ['id' => 3, 'nombre' => 'Aquiles C'],
            ['id' => 4, 'nombre' => 'Johny M'],
        ]);

        $this->db->table('ventas')->insertBatch([
            ['vendedor_id' => 1, 'fecha' => '2025-05-21', 'monto' => 400],
            ['vendedor_id' => 2, 'fecha' => '2025-05-29', 'monto' => 600],
            ['vendedor_id' => 2, 'fecha' => '2025-06-03', 'monto' => 200],
            ['vendedor_id' => 1, 'fecha' => '2025-06-09', 'monto' => 300],
            ['vendedor_id' => 3, 'fecha' => '2025-06-11', 'monto' => 900],
            ['vendedor_id' => 1, 'fecha' => '2025-06-24', 'monto' => 500],
        ]);

        // Valores tal como salen en la hoja del ejemplo
        $this->db->table('reglas')->insertBatch([
            ['monto_minimo' => 600,  'porcentaje' => 0.06],
            ['monto_minimo' => 500,  'porcentaje' => 0.08],
            ['monto_minimo' => 800,  'porcentaje' => 0.10],
            ['monto_minimo' => 1000, 'porcentaje' => 1.15],
        ]);
    }
}