<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel principal con un resumen según el rol del usuario.
     *
     * @param  Request  $request  petición con el usuario que inició sesión
     * @return View panel del administrador, organizador o participante
     */
    public function __invoke(Request $request): View
    {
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

        if ($request->user()->rol === 'administrador') {
            return view('admin.dashboard', [
                'resumen' => [
                    ['titulo' => 'Usuarios registrados', 'valor' => User::count()],
                    ['titulo' => 'Disciplinas', 'valor' => Disciplina::count()],
                    ['titulo' => 'Torneos en la plataforma', 'valor' => Torneo::count()],
                ],
            ]);
        }

        $idsTorneos = Torneo::where('user_id', $request->user()->id)->pluck('id');

        return view('organizador.dashboard', [
            'resumen' => [
                ['titulo' => 'Mis torneos', 'valor' => $idsTorneos->count()],
                ['titulo' => 'Inscripciones pendientes', 'valor' => Inscripcion::whereIn('torneo_id', $idsTorneos)->where('estado', 'Pendiente')->count()],
                ['titulo' => 'Partidos por jugar', 'valor' => Partido::whereIn('torneo_id', $idsTorneos)->where('estado', 'Programado')->count()],
            ],
        ]);
    }
}
