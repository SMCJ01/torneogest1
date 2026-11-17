<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisciplinaController extends Controller
{
    /**
     * Lista las disciplinas con sus reglas de puntuación.
     *
     * @return View vista con la tabla de disciplinas
     */
    public function index()
    {
        $disciplinas = Disciplina::orderBy('id')->get();

        return view('admin.disciplinas.index', compact('disciplinas'));
    }

    /**
     * Muestra el formulario para crear una disciplina.
     *
     * @return View formulario de disciplina
     */
    public function create()
    {
        return view('admin.disciplinas.create');
    }

    /**
     * Valida y guarda una disciplina nueva.
     *
     * @param  Request  $request  datos del formulario (nombre, modalidad, puntos y si permite empate)
     * @return RedirectResponse vuelve a la lista con un mensaje de éxito
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:disciplinas,nombre',
            'modalidad' => 'required|in:individual,equipos',
            'puntos_victoria' => 'required|integer|min:0|max:10',
            'puntos_empate' => 'required|integer|min:0|max:10',
            'permite_empate' => 'required|boolean',
        ], [], [
            'puntos_victoria' => 'puntos por victoria',
            'puntos_empate' => 'puntos por empate',
            'permite_empate' => 'permite empate',
        ]);

        Disciplina::create($request->only('nombre', 'modalidad', 'puntos_victoria', 'puntos_empate', 'permite_empate'));

        return redirect()->route('admin.disciplinas.index')
            ->with('exito', 'Disciplina registrada correctamente.');
    }
}
