<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Partido;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Panel del participante con datos reales de la base de datos
        if ($request->user()->rol === 'participante') {
            $idsEquipos = Equipo::where('user_id', $request->user()->id)->pluck('id');

            $inscripcionesActivas = Inscripcion::whereIn('equipo_id', $idsEquipos)
                ->whereIn('estado', ['Pendiente', 'Aprobada'])
                ->count();

            $proximo = Partido::where('estado', 'Programado')
                ->where(function ($consulta) use ($idsEquipos) {
                    $consulta->whereIn('equipo_local_id', $idsEquipos)
                        ->orWhereIn('equipo_visitante_id', $idsEquipos);
                })
                ->orderBy('fecha')
                ->first();

            return view('participante.dashboard', [
                'resumen' => [
                    ['titulo' => 'Mis equipos', 'valor' => $idsEquipos->count()],
                    ['titulo' => 'Inscripciones activas', 'valor' => $inscripcionesActivas],
                    ['titulo' => 'Próximo partido', 'valor' => $proximo ? Carbon::parse($proximo->fecha)->format('d/m · H:i') : 'Sin partidos'],
                ],
            ]);
        }

        return match ($request->user()->rol) {
            'administrador' => view('admin.dashboard', [
                'resumen' => [
                    ['titulo' => 'Usuarios registrados', 'valor' => 128],
                    ['titulo' => 'Disciplinas activas', 'valor' => 3],
                    ['titulo' => 'Torneos en la plataforma', 'valor' => 12],
                ],
            ]),
            'organizador' => view('organizador.dashboard', [
                'resumen' => [
                    ['titulo' => 'Mis torneos', 'valor' => 3],
                    ['titulo' => 'Inscripciones pendientes', 'valor' => 4],
                    ['titulo' => 'Partidos por jugar', 'valor' => 9],
                ],
            ]),
            default => view('participante.dashboard', [
                'resumen' => [
                    ['titulo' => 'Mis equipos', 'valor' => 2],
                    ['titulo' => 'Inscripciones activas', 'valor' => 2],
                    ['titulo' => 'Próximo partido', 'valor' => '10/11 · 16:00'],
                ],
            ]),
        };
    }
}
