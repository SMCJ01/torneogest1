<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use App\Models\Equipo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipoController extends Controller
{
    // Lista los equipos del participante que inició sesión.
    // Devuelve: la pantalla con sus equipos.
    public function index(): View
    {
        $equipos = Equipo::where('user_id', auth()->id())->get();

        return view('participante.equipos.index', compact('equipos'));
    }

    // Muestra el formulario para crear un equipo.
    // Devuelve: el formulario con las disciplinas.
    public function create(): View
    {
        $disciplinas = Disciplina::all();

        return view('participante.equipos.create', compact('disciplinas'));
    }

    // Valida y guarda un equipo con el participante como capitán.
    // Recibe: nombre, disciplina e integrantes.
    // Devuelve: regresa a la lista con un mensaje de éxito.
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|max:100|unique:equipos,nombre',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'integrantes' => 'required|integer|min:1|max:30',
        ], [
            'nombre.unique' => 'Ya existe un equipo con ese nombre.',
            'integrantes.min' => 'El equipo debe tener al menos 1 integrante.',
            'integrantes.max' => 'El equipo puede tener como máximo 30 integrantes.',
        ], [
            'disciplina_id' => 'disciplina',
            'integrantes' => 'número de integrantes',
        ]);

        Equipo::create([
            'nombre' => $request->nombre,
            'disciplina_id' => $request->disciplina_id,
            'user_id' => auth()->id(),
            'integrantes' => $request->integrantes,
        ]);

        return redirect()->route('participante.equipos.index')
            ->with('exito', 'Equipo creado correctamente.');
    }
}
