<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InscripcionController extends Controller
{
    public function index(): View
    {
        $inscripciones = [
            ['id' => 1, 'torneo' => 'Liga Barrial Amarilis', 'equipo' => 'Los Halcones', 'capitan' => 'Participante Demo', 'fecha' => '2026-11-03', 'estado' => 'Pendiente'],
            ['id' => 2, 'torneo' => 'Liga Barrial Amarilis', 'equipo' => 'Real Pillco', 'capitan' => 'Carlos Huamán', 'fecha' => '2026-11-03', 'estado' => 'Pendiente'],
            ['id' => 3, 'torneo' => 'Liga Barrial Amarilis', 'equipo' => 'Deportivo Kotosh', 'capitan' => 'Ana Tarazona', 'fecha' => '2026-11-02', 'estado' => 'Aprobada'],
            ['id' => 4, 'torneo' => 'Liga Barrial Amarilis', 'equipo' => 'Juventud Paucarbamba', 'capitan' => 'Luis Espinoza', 'fecha' => '2026-11-01', 'estado' => 'Rechazada'],
        ];

        return view('organizador.inscripciones.index', compact('inscripciones'));
    }

    public function revisar(Request $request): RedirectResponse
    {
        $request->validate([
            'inscripcion_id' => ['required', 'integer'],
            'decision' => ['required', 'in:aprobar,rechazar'],
            'motivo' => ['required_if:decision,rechazar', 'nullable', 'string', 'max:255'],
        ]);

        return redirect()->route('organizador.inscripciones.index')
            ->with('exito', 'Decisión validada correctamente. El cambio de estado se implementará en el siguiente hito.');
    }
}
