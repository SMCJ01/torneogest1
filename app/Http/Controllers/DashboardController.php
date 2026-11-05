<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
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
