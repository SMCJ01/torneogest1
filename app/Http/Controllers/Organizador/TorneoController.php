<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TorneoController extends Controller
{
    public function index(): View
    {
        $torneos = [
            ['id' => 1, 'nombre' => 'Copa UDH 2026', 'disciplina' => 'Fútbol', 'formato' => 'Fase de grupos + eliminación', 'inicio' => '2026-11-10', 'fin' => '2026-12-05', 'equipos' => '8 / 8', 'visibilidad' => 'Público', 'estado' => 'En curso'],
            ['id' => 2, 'nombre' => 'Liga Barrial Amarilis', 'disciplina' => 'Fútbol', 'formato' => 'Round-robin', 'inicio' => '2026-11-20', 'fin' => '2026-12-20', 'equipos' => '5 / 10', 'visibilidad' => 'Público', 'estado' => 'Inscripciones'],
            ['id' => 3, 'nombre' => 'Interfacultades Tenis', 'disciplina' => 'Tenis', 'formato' => 'Eliminación directa', 'inicio' => '2026-12-01', 'fin' => '2026-12-03', 'equipos' => '0 / 16', 'visibilidad' => 'Privado', 'estado' => 'Borrador'],
        ];

        return view('organizador.torneos.index', compact('torneos'));
    }

    public function create(): View
    {
        $disciplinas = ['Fútbol', 'Tenis', 'eSports (League of Legends)'];

        $formatos = [
            'round_robin' => 'Round-robin (todos contra todos)',
            'eliminacion_directa' => 'Eliminación directa',
            'grupos' => 'Fase de grupos + eliminación directa',
        ];

        return view('organizador.torneos.create', compact('disciplinas', 'formatos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'disciplina' => ['required', 'string'],
            'formato' => ['required', 'in:round_robin,eliminacion_directa,grupos'],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'max_equipos' => ['required', 'integer', 'min:2', 'max:64'],
            'visibilidad' => ['required', 'in:publico,privado'],
        ]);

        return redirect()->route('organizador.torneos.index')
            ->with('exito', 'Datos del torneo validados correctamente. El guardado se implementará en el siguiente hito.');
    }
}
