<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartidoController extends Controller
{
    /**
     * @return array<int, array<string, int|string>>
     */
    private function partidos(): array
    {
        return [
            ['id' => 1, 'ronda' => 'Grupo A · Fecha 1', 'local' => 'Los Halcones', 'visitante' => 'Leones del Huallaga', 'fecha' => '2026-11-10 16:00', 'sede' => 'Estadio Heraclio Tapia', 'marcador' => '3 - 0', 'estado' => 'Finalizado'],
            ['id' => 2, 'ronda' => 'Grupo A · Fecha 1', 'local' => 'Real Pillco', 'visitante' => 'Deportivo Kotosh', 'fecha' => '2026-11-10 18:00', 'sede' => 'Estadio Heraclio Tapia', 'marcador' => '2 - 2', 'estado' => 'Finalizado'],
            ['id' => 3, 'ronda' => 'Grupo A · Fecha 2', 'local' => 'Los Halcones', 'visitante' => 'Real Pillco', 'fecha' => '2026-11-17 16:00', 'sede' => 'Losa UDH La Esperanza', 'marcador' => '—', 'estado' => 'Programado'],
            ['id' => 4, 'ronda' => 'Grupo A · Fecha 2', 'local' => 'Deportivo Kotosh', 'visitante' => 'Leones del Huallaga', 'fecha' => '2026-11-17 18:00', 'sede' => 'Losa UDH La Esperanza', 'marcador' => '—', 'estado' => 'Programado'],
        ];
    }

    public function index(): View
    {
        $partidos = $this->partidos();

        return view('organizador.partidos.index', compact('partidos'));
    }

    public function resultado(int $id): View
    {
        $partido = collect($this->partidos())->firstWhere('id', $id);

        abort_if(! $partido, 404);

        return view('organizador.partidos.resultado', compact('partido'));
    }

    public function guardarResultado(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'goles_local' => ['required', 'integer', 'min:0', 'max:99'],
            'goles_visitante' => ['required', 'integer', 'min:0', 'max:99'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        return redirect()->route('organizador.partidos.index')
            ->with('exito', "Resultado del partido {$id} validado correctamente. El registro se implementará en el siguiente hito.");
    }
}
