<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TorneoController extends Controller
{
    /**
     * Lista los torneos creados por el organizador que inició sesión.
     *
     * @return View vista con sus torneos y equipos aprobados
     */
    public function index()
    {
        $torneos = Torneo::where('user_id', auth()->id())
            ->withCount(['inscripciones as aprobadas' => function ($consulta) {
                $consulta->where('estado', 'Aprobada');
            }])
            ->orderBy('fecha_inicio')
            ->get();

        return view('organizador.torneos.index', compact('torneos'));
    }

    /**
     * Muestra el formulario para crear un torneo.
     *
     * @return View formulario con disciplinas y formatos
     */
    public function create()
    {
        $disciplinas = Disciplina::orderBy('nombre')->get();
        $formatos = Torneo::FORMATOS;

        return view('organizador.torneos.create', compact('disciplinas', 'formatos'));
    }

    /**
     * Valida y guarda un torneo nuevo a nombre del organizador.
     *
     * @param  Request  $request  datos del formulario del torneo
     * @return RedirectResponse vuelve a la lista con un mensaje de éxito
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'formato' => 'required|in:round_robin,eliminacion_directa,grupos',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'max_equipos' => 'required|integer|min:2|max:64',
            'visibilidad' => 'required|in:publico,privado',
        ], [], [
            'disciplina_id' => 'disciplina',
            'max_equipos' => 'número máximo de equipos',
        ]);

        Torneo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'disciplina_id' => $request->disciplina_id,
            'user_id' => auth()->id(),
            'formato' => $request->formato,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'cupos' => $request->max_equipos,
            'visibilidad' => $request->visibilidad,
            'estado' => 'Inscripciones',
        ]);

        return redirect()->route('organizador.torneos.index')
            ->with('exito', 'Torneo creado correctamente. Ya puede recibir inscripciones.');
    }
}
