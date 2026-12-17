<?php

namespace App\Models;

use CodeIgniter\Model;

class ReglaModel extends Model
{
    protected $table = 'reglas';

    // La regla con el mayor mínimo que el total alcanza, o null si ninguna
    public function reglaPara(float $total): ?array
    {
        return $this->where('monto_minimo <=', $total)
            ->orderBy('monto_minimo', 'DESC')
            ->first();
    }
}