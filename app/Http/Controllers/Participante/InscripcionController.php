<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Torneo;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    // Lista las inscripciones de los equipos del participante
    public function index()
    {
        $idsEquipos = Equipo::where('user_id', auth()->id())->pluck('id');

        $inscripciones = Inscripcion::whereIn('equipo_id', $idsEquipos)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('participante.inscripciones.index', compact('inscripciones'));
    }

    // Muestra el formulario para solicitar la inscripción
    public function create()
    {
        // Solo torneos con inscripciones abiertas
        $torneos = Torneo::where('estado', 'Inscripciones')->get();
        $equipos = Equipo::where('user_id', auth()->id())->get();

        return view('participante.inscripciones.create', compact('torneos', 'equipos'));
    }

    // Guarda la solicitud de inscripción
    public function store(Request $request)
    {
        $request->validate([
            'torneo_id' => 'required|exists:torneos,id',
            'equipo_id' => 'required|exists:equipos,id',
            'acepta_reglamento' => 'accepted',
        ], [], [
            'torneo_id' => 'torneo',
            'equipo_id' => 'equipo',
            'acepta_reglamento' => 'reglamento',
        ]);

        $torneo = Torneo::find($request->torneo_id);
        $equipo = Equipo::find($request->equipo_id);

        // El equipo debe ser del participante
        if ($equipo->user_id != auth()->id()) {
            return back()->withErrors(['equipo_id' => 'Solo puedes inscribir tus propios equipos.'])->withInput();
        }

        // El equipo debe ser de la misma disciplina del torneo
        if ($equipo->disciplina_id != $torneo->disciplina_id) {
            return back()->withErrors(['equipo_id' => 'El equipo no es de la misma disciplina que el torneo.'])->withInput();
        }

        // No se puede inscribir dos veces en el mismo torneo
        $existe = Inscripcion::where('torneo_id', $torneo->id)->where('equipo_id', $equipo->id)->exists();
        if ($existe) {
            return back()->withErrors(['torneo_id' => 'Este equipo ya tiene una solicitud en este torneo.'])->withInput();
        }

        Inscripcion::create([
            'torneo_id' => $torneo->id,
            'equipo_id' => $equipo->id,
            'estado' => 'Pendiente',
        ]);

        return redirect()->route('participante.inscripciones.index')
            ->with('exito', 'Solicitud de inscripción enviada. Espera la aprobación del organizador.');
    }
}
