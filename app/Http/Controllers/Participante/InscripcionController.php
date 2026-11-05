<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InscripcionController extends Controller
{
    public function index(): View
    {
        $inscripciones = [
            ['torneo' => 'Copa UDH 2026', 'equipo' => 'Los Halcones', 'fecha' => '2026-10-28', 'estado' => 'Aprobada', 'observacion' => '—'],
            ['torneo' => 'Liga Barrial Amarilis', 'equipo' => 'Los Halcones', 'fecha' => '2026-11-03', 'estado' => 'Pendiente', 'observacion' => '—'],
            ['torneo' => 'Torneo LoL Huánuco', 'equipo' => 'Kotosh Gaming', 'fecha' => '2026-10-25', 'estado' => 'Rechazada', 'observacion' => 'Cupo completo'],
        ];

        return view('participante.inscripciones.index', compact('inscripciones'));
    }

    public function create(): View
    {
        $torneos = ['Liga Barrial Amarilis', 'Open de Tenis Huánuco'];
        $equipos = ['Los Halcones', 'Kotosh Gaming'];

        return view('participante.inscripciones.create', compact('torneos', 'equipos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'torneo' => ['required', 'string'],
            'equipo' => ['required', 'string'],
            'acepta_reglamento' => ['accepted'],
        ]);

        return redirect()->route('participante.inscripciones.index')
            ->with('exito', 'Solicitud validada correctamente. El registro se implementará en el siguiente hito.');
    }
}
