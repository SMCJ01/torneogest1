<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicoController extends Controller
{
    public function torneos(): View
    {
        $torneos = [
            ['nombre' => 'Copa UDH 2026', 'disciplina' => 'Fútbol', 'formato' => 'Fase de grupos + eliminación', 'inicio' => '2026-11-10', 'equipos' => '8 / 8', 'estado' => 'En curso'],
            ['nombre' => 'Liga Barrial Amarilis', 'disciplina' => 'Fútbol', 'formato' => 'Round-robin', 'inicio' => '2026-11-20', 'equipos' => '5 / 10', 'estado' => 'Inscripciones'],
            ['nombre' => 'Open de Tenis Huánuco', 'disciplina' => 'Tenis', 'formato' => 'Eliminación directa', 'inicio' => '2026-12-01', 'equipos' => '12 / 16', 'estado' => 'Inscripciones'],
            ['nombre' => 'Torneo LoL Huánuco', 'disciplina' => 'eSports', 'formato' => 'Eliminación directa', 'inicio' => '2026-11-08', 'equipos' => '8 / 8', 'estado' => 'En curso'],
        ];

        return view('publico.torneos', compact('torneos'));
    }

    public function posiciones(): View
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
