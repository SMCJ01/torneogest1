<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Partido;

class CalendarioController extends Controller
{
    // Lista los partidos donde juega algún equipo del participante
    public function index()
    {
        $idsEquipos = Equipo::where('user_id', auth()->id())->pluck('id');

        $partidos = Partido::whereIn('equipo_local_id', $idsEquipos)
            ->orWhereIn('equipo_visitante_id', $idsEquipos)
            ->orderBy('fecha')
            ->get();

        return view('participante.calendario.index', compact('partidos', 'idsEquipos'));
    }
}
