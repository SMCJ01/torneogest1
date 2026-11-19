<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use App\Models\Partido;
use Illuminate\Http\Request;

class PartidoController extends Controller
{
    // Lista los partidos de los torneos del organizador.
    // Devuelve: la pantalla con los partidos y sus marcadores.
    public function index()
    {
        $partidos = Partido::whereHas('torneo', function ($consulta) {
            $consulta->where('user_id', auth()->id());
        })
            ->orderBy('fecha')
            ->get();

        return view('organizador.partidos.index', compact('partidos'));
    }

    // Muestra el formulario para registrar el resultado de un partido.
    // Recibe: el partido elegido.
    // Devuelve: el formulario de resultado.
    public function resultado($id)
    {
        $partido = $this->buscarPartido($id);

        return view('organizador.partidos.resultado', compact('partido'));
    }

    // Valida y guarda el marcador; el partido pasa a Finalizado.
    // Recibe: goles del local, goles del visitante y observaciones.
    // Recibe: el partido elegido.
    // Devuelve: regresa a la lista con un mensaje de éxito o de error.
    public function guardarResultado(Request $request, $id)
    {
        $partido = $this->buscarPartido($id);

        $request->validate([
            'goles_local' => 'required|integer|min:0|max:99',
            'goles_visitante' => 'required|integer|min:0|max:99',
            'observaciones' => 'nullable|string|max:500',
        ], [], [
            'goles_local' => 'goles del local',
            'goles_visitante' => 'goles del visitante',
        ]);

        if ($partido->estado == 'Finalizado') {
            return back()->withErrors(['goles_local' => 'Este partido ya tiene un resultado registrado.']);
        }

        if ($request->goles_local == $request->goles_visitante && ! $partido->torneo->disciplina->permite_empate) {
            return back()->withErrors(['goles_local' => 'La disciplina de este torneo no permite empates.'])->withInput();
        }

        $partido->update([
            'goles_local' => $request->goles_local,
            'goles_visitante' => $request->goles_visitante,
            'observaciones' => $request->observaciones,
            'estado' => 'Finalizado',
        ]);

        return redirect()->route('organizador.partidos.index')
            ->with('exito', "Resultado registrado: {$partido->local->nombre} {$partido->goles_local} - {$partido->goles_visitante} {$partido->visitante->nombre}.");
    }

    // Busca un partido que pertenezca a un torneo del organizador.
    // Recibe: el partido elegido.
    // Devuelve: el partido; si no existe o es de otro organizador muestra un error.
    private function buscarPartido($id)
    {
        $partido = Partido::findOrFail($id);

        abort_if($partido->torneo->user_id != auth()->id(), 403);

        return $partido;
    }
}
