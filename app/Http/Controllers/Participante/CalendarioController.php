<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    public function index(): View
    {
        $partidos = [
            ['fecha' => '2026-11-10 16:00', 'torneo' => 'Copa UDH 2026', 'equipo' => 'Los Halcones', 'rival' => 'Leones del Huallaga', 'sede' => 'Estadio Heraclio Tapia', 'estado' => 'Finalizado'],
            ['fecha' => '2026-11-12 19:00', 'torneo' => 'Torneo LoL Huánuco', 'equipo' => 'Kotosh Gaming', 'rival' => 'Pillco Esports', 'sede' => 'En línea', 'estado' => 'Programado'],
            ['fecha' => '2026-11-17 16:00', 'torneo' => 'Copa UDH 2026', 'equipo' => 'Los Halcones', 'rival' => 'Real Pillco', 'sede' => 'Losa UDH La Esperanza', 'estado' => 'Programado'],
        ];

        return view('participante.calendario.index', compact('partidos'));
    }
}
