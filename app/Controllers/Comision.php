<?php

namespace App\Controllers;

use App\Models\ReglaModel;
use App\Models\VendedorModel;
use App\Models\VentaModel;

class Comision extends BaseController
{
    public function index()
    {
        $inicio     = $this->request->getGet('inicio');
        $fin        = $this->request->getGet('fin');
        $resultados = [];
        $errores    = [];

        // Solo valida cuando ya se envió el formulario
        if ($inicio !== null || $fin !== null) {
            $validacion = [
                'inicio' => 'required|valid_date[Y-m-d]',
                'fin'    => 'required|valid_date[Y-m-d]',
            ];

            if (! $this->validateData(['inicio' => $inicio, 'fin' => $fin], $validacion)) {
                $errores = $this->validator->getErrors();
            } elseif ($inicio > $fin) {
                $errores[] = 'La fecha inicio no puede ser mayor que la fecha fin.';
            } else {
                $resultados = $this->calcular($inicio, $fin);
            }
        }

        return view('comision', [
            'inicio'     => $inicio,
            'fin'        => $fin,
            'resultados' => $resultados,
            'errores'    => $errores,
            'vendedores' => (new VendedorModel())->orderBy('id')->findAll(),
            'reglas'     => (new ReglaModel())->orderBy('monto_minimo')->findAll(),
            'ventas'     => (new VentaModel())
                ->select('ventas.fecha, ventas.monto, vendedores.nombre')
                ->join('vendedores', 'vendedores.id = ventas.vendedor_id')
                ->orderBy('fecha')
                ->findAll(),
        ]);
    }

    private function calcular(string $inicio, string $fin): array
    {
        $totales     = (new VentaModel())->totalesPorVendedor($inicio, $fin);
        $reglaModel  = new ReglaModel();
        $resultados  = [];

        // Recorre todos los vendedores, también los que no vendieron
        foreach ((new VendedorModel())->orderBy('id')->findAll() as $vendedor) {
            $total = (float) ($totales[$vendedor['id']] ?? 0);
            $regla = $reglaModel->reglaPara($total);
            $porcentaje = (float) ($regla['porcentaje'] ?? 0);

            $resultados[] = [
                'nombre'     => $vendedor['nombre'],
                'total'      => $total,
                'porcentaje' => $porcentaje,
                'comision'   => round($total * $porcentaje, 2),
            ];
        }

        return $resultados;
    }
}