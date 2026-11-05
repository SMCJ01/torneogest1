<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        $destacados = [
            ['nombre' => 'Copa UDH 2026', 'disciplina' => 'Fútbol', 'formato' => 'Fase de grupos + eliminación', 'estado' => 'En curso'],
            ['nombre' => 'Liga Barrial Amarilis', 'disciplina' => 'Fútbol', 'formato' => 'Round-robin', 'estado' => 'Inscripciones'],
            ['nombre' => 'Torneo LoL Huánuco', 'disciplina' => 'eSports', 'formato' => 'Eliminación directa', 'estado' => 'En curso'],
        ];

        return view('inicio', compact('destacados'));
    }
}
