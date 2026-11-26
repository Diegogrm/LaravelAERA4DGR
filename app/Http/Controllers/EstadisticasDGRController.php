<?php

namespace App\Http\Controllers;

class EstadisticasDGRController extends Controller
{
    public function __invoke()
    {
        $videojuegos = [
            ['plataforma' => 'PC', 'precio' => 29.99],
            ['plataforma' => 'PlayStation', 'precio' => 59.99],
            ['plataforma' => 'Xbox', 'precio' => 39.99],
            ['plataforma' => 'Nintendo Switch', 'precio' => 59.99],
            ['plataforma' => 'PC', 'precio' => 34.99],
            ['plataforma' => 'PlayStation', 'precio' => 69.99],
            ['plataforma' => 'Xbox', 'precio' => 49.99],
            ['plataforma' => 'Nintendo Switch', 'precio' => 44.99],
            ['plataforma' => 'PC', 'precio' => 19.99],
            ['plataforma' => 'PlayStation', 'precio' => 39.99]
        ];

        $total = count($videojuegos);

        $plataformas = array_unique(array_column($videojuegos, 'plataforma'));

        $media = array_sum(array_column($videojuegos, 'precio')) / $total;

        return view('estadisticas', [
            'total' => $total,
            'plataformas' => count($plataformas),
            'media' => $media
        ]);
    }
}