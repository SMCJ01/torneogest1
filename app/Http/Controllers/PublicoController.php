<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicoController extends Controller
{
    // Lista los torneos públicos para cualquier visitante.
    // Devuelve: la pantalla con los torneos de visibilidad pública.
    public function torneos(): View
    {
        $torneos = Torneo::where('visibilidad', 'publico')
            ->withCount(['inscripciones as aprobadas' => function ($consulta) {
                $consulta->where('estado', 'Aprobada');
            }])
            ->orderBy('fecha_inicio')
            ->get();

        return view('publico.torneos', compact('torneos'));
    }

    // Calcula la tabla de posiciones de un torneo público con los partidos finalizados.
    // Orden: puntos, diferencia de goles y goles a favor.
    // Recibe: el torneo elegido en la lista (si no se elige, toma el primero).
    // Devuelve: la pantalla con la tabla de posiciones.
    public function posiciones(Request $request): View
    {
        $torneos = Torneo::where('visibilidad', 'publico')->whereHas('partidos')->orderBy('nombre')->get();
        $torneo = $torneos->firstWhere('id', $request->integer('torneo')) ?? $torneos->first();

        $posiciones = [];

        if ($torneo) {
            $disciplina = $torneo->disciplina;

            foreach ($torneo->inscripciones()->where('estado', 'Aprobada')->get() as $inscripcion) {
                $posiciones[$inscripcion->equipo_id] = ['equipo' => $inscripcion->equipo->nombre, 'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0, 'gf' => 0, 'gc' => 0, 'pts' => 0];
            }

            foreach ($torneo->partidos()->where('estado', 'Finalizado')->get() as $partido) {
                $this->sumarResultado($posiciones, $partido->equipo_local_id, $partido->goles_local, $partido->goles_visitante, $disciplina->puntos_victoria, $disciplina->puntos_empate);
                $this->sumarResultado($posiciones, $partido->equipo_visitante_id, $partido->goles_visitante, $partido->goles_local, $disciplina->puntos_victoria, $disciplina->puntos_empate);
            }

            usort($posiciones, function ($a, $b) {
                return [$b['pts'], $b['gf'] - $b['gc'], $b['gf']] <=> [$a['pts'], $a['gf'] - $a['gc'], $a['gf']];
            });
        }

        return view('publico.posiciones', compact('torneos', 'torneo', 'posiciones'));
    }

    // Suma a un equipo los datos de un partido jugado: partido jugado, goles y puntos.
    // Recibe: la tabla, el equipo, sus goles, los goles del rival y los puntos por victoria y por empate.
    /** @param  array<int, array<string, mixed>>  $posiciones */
    private function sumarResultado(array &$posiciones, int $equipo, int $favor, int $contra, int $puntosVictoria, int $puntosEmpate): void
    {
        if (! isset($posiciones[$equipo])) {
            return;
        }

        $fila = &$posiciones[$equipo];
        $fila['pj']++;
        $fila['gf'] += $favor;
        $fila['gc'] += $contra;

        if ($favor > $contra) {
            $fila['pg']++;
            $fila['pts'] += $puntosVictoria;
        } elseif ($favor == $contra) {
            $fila['pe']++;
            $fila['pts'] += $puntosEmpate;
        } else {
            $fila['pp']++;
        }
    }
}
