<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table = 'ventas';

    // Devuelve [vendedor_id => total vendido] entre dos fechas, incluidas
    public function totalesPorVendedor(string $inicio, string $fin): array
    {
        $filas = $this->select('vendedor_id')
            ->selectSum('monto', 'total')
            ->where('fecha >=', $inicio)
            ->where('fecha <=', $fin)
            ->groupBy('vendedor_id')
            ->findAll();

        return array_column($filas, 'total', 'vendedor_id');
    }
}