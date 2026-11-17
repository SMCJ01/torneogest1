<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use Illuminate\View\View;

class PublicoController extends Controller
{
    /**
     * Lista los torneos públicos para cualquier visitante.
     *
     * @return View vista con los torneos de visibilidad pública
     */
    public function torneos()
    {
        $torneos = Torneo::where('visibilidad', 'publico')
            ->withCount(['inscripciones as aprobadas' => function ($consulta) {
                $consulta->where('estado', 'Aprobada');
            }])
            ->orderBy('fecha_inicio')
            ->get();

        return view('publico.torneos', compact('torneos'));
    }

    /**
     * Muestra la tabla de posiciones (pendiente: se calculará desde los resultados).
     *
     * @return View vista con la tabla de posiciones
     */
    public function posiciones()
    {
        $torneo = 'Copa UDH 2026 · Grupo A';

        $posiciones = [
            ['equipo' => 'Los Halcones', 'pj' => 3, 'pg' => 2, 'pe' => 1, 'pp' => 0, 'gf' => 7, 'gc' => 2, 'pts' => 7],
            ['equipo' => 'Real Pillco', 'pj' => 3, 'pg' => 2, 'pe' => 0, 'pp' => 1, 'gf' => 5, 'gc' => 4, 'pts' => 6],
            ['equipo' => 'Deportivo Kotosh', 'pj' => 3, 'pg' => 1, 'pe' => 1, 'pp' => 1, 'gf' => 4, 'gc' => 4, 'pts' => 4],
            ['equipo' => 'Leones del Huallaga', 'pj' => 3, 'pg' => 0, 'pe' => 0, 'pp' => 3, 'gf' => 1, 'gc' => 7, 'pts' => 0],
        ];

        return view('publico.posiciones', compact('torneo', 'posiciones'));
    }
}
