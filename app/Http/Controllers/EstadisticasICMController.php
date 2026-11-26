<?php

namespace App\Http\Controllers;

class EstadisticasICMController extends Controller
{
    public function __invoke(VideojuegoICMController $controlador)
    {
        $videojuegos = $controlador->obtenerVideojuegos();

        $totalVideojuegos = count($videojuegos);

        $plataformas = array_column($videojuegos, 'plataforma');

        $plataformasUnicas = array_unique($plataformas);

        $totalPlataformas = count($plataformasUnicas);

        $precios = array_column($videojuegos, 'precio');

        $precioMedio = array_sum($precios) / $totalVideojuegos;

        return view('estadisticas', compact(
            'totalVideojuegos',
            'totalPlataformas',
            'precioMedio'
        ));
    }
}