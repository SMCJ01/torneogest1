<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InscripcionController extends Controller
{
    // Lista las solicitudes de inscripción de los equipos del participante.
    // Devuelve: la pantalla con sus solicitudes.
    public function index(): View
    {
        $idsEquipos = Equipo::where('user_id', auth()->id())->pluck('id');

        $inscripciones = Inscripcion::whereIn('equipo_id', $idsEquipos)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('participante.inscripciones.index', compact('inscripciones'));
    }

    // Muestra el formulario para solicitar inscripción en un torneo.
    // Devuelve: el formulario con torneos abiertos y equipos propios.
    public function create(): View
    {
        $torneos = Torneo::where('estado', 'Inscripciones')->get();
        $equipos = Equipo::where('user_id', auth()->id())->get();

        return view('participante.inscripciones.create', compact('torneos', 'equipos'));
    }

    // Valida y registra una solicitud de inscripción en estado Pendiente.
    // Recibe: torneo, equipo y aceptación del reglamento.
    // Devuelve: regresa a la lista con un mensaje de éxito o de error.
    public function store(Request $request): RedirectResponse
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

        $torneo = Torneo::findOrFail($request->integer('torneo_id'));
        $equipo = Equipo::findOrFail($request->integer('equipo_id'));

        if ($equipo->user_id != auth()->id()) {
            return back()->withErrors(['equipo_id' => 'Solo puedes inscribir tus propios equipos.'])->withInput();
        }

        if ($equipo->disciplina_id != $torneo->disciplina_id) {
            return back()->withErrors(['equipo_id' => 'El equipo no es de la misma disciplina que el torneo.'])->withInput();
        }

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

    // Cancela una solicitud que todavía está pendiente.
    // Recibe: la solicitud elegida.
    // Devuelve: regresa a la lista con un mensaje de éxito o de error.
    public function cancelar(int $id): RedirectResponse
    {
        $inscripcion = Inscripcion::findOrFail($id);

        abort_if($inscripcion->equipo->user_id != auth()->id(), 403);

        if ($inscripcion->estado != 'Pendiente') {
            return back()->withErrors(['inscripcion' => 'Solo puedes cancelar solicitudes pendientes.']);
        }

        $inscripcion->delete();

        return back()->with('exito', "Solicitud de {$inscripcion->equipo->nombre} en {$inscripcion->torneo->nombre} cancelada.");
    }
}
