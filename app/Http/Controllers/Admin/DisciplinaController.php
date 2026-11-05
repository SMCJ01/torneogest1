<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisciplinaController extends Controller
{
    public function index(): View
    {
        $disciplinas = [
            ['id' => 1, 'nombre' => 'Fútbol', 'modalidad' => 'Equipos', 'victoria' => 3, 'empate' => 1, 'permite_empate' => true],
            ['id' => 2, 'nombre' => 'Tenis', 'modalidad' => 'Individual', 'victoria' => 2, 'empate' => 0, 'permite_empate' => false],
            ['id' => 3, 'nombre' => 'eSports (League of Legends)', 'modalidad' => 'Equipos', 'victoria' => 3, 'empate' => 0, 'permite_empate' => false],
        ];

        return view('admin.disciplinas.index', compact('disciplinas'));
    }

    public function create(): View
    {
        return view('admin.disciplinas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'modalidad' => ['required', 'in:individual,equipos'],
            'puntos_victoria' => ['required', 'integer', 'min:0', 'max:10'],
            'puntos_empate' => ['required', 'integer', 'min:0', 'max:10'],
            'permite_empate' => ['required', 'boolean'],
        ]);

        return redirect()->route('admin.disciplinas.index')
            ->with('exito', 'Datos de la disciplina validados correctamente. El guardado se implementará en el siguiente hito.');
    }
}
