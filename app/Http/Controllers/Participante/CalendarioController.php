<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    // Lista los partidos en los que juegan los equipos del participante.
    // Devuelve: la pantalla con el calendario.
    public function index(): View
    {
        $idsEquipos = Equipo::where('user_id', auth()->id())->pluck('id');

        $partidos = Partido::whereIn('equipo_local_id', $idsEquipos)
            ->orWhereIn('equipo_visitante_id', $idsEquipos)
            ->orderBy('fecha')
            ->get();

        return view('participante.calendario.index', compact('partidos', 'idsEquipos'));
    }
}
