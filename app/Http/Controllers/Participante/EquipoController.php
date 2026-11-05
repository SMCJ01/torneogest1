<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipoController extends Controller
{
    public function index(): View
    {
        $equipos = [
            ['id' => 1, 'nombre' => 'Los Halcones', 'disciplina' => 'Fútbol', 'capitan' => 'Participante Demo', 'integrantes' => 9],
            ['id' => 2, 'nombre' => 'Kotosh Gaming', 'disciplina' => 'eSports (League of Legends)', 'capitan' => 'Participante Demo', 'integrantes' => 5],
        ];

        return view('participante.equipos.index', compact('equipos'));
    }

    public function create(): View
    {
        $disciplinas = ['Fútbol', 'Tenis', 'eSports (League of Legends)'];

        return view('participante.equipos.create', compact('disciplinas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'disciplina' => ['required', 'string'],
            'logo' => ['nullable', 'url'],
            'integrantes' => ['required', 'string'],
        ]);

        return redirect()->route('participante.equipos.index')
            ->with('exito', 'Datos del equipo validados correctamente. El guardado se implementará en el siguiente hito.');
    }
}
