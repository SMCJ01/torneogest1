<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificacionController extends Controller
{
    public function edit(): View
    {
        $preferencia = ['activos' => true, 'canal' => 'correo', 'anticipacion' => 24];

        $recientes = [
            ['fecha' => '2026-11-09 16:00', 'mensaje' => 'Recordatorio: Los Halcones vs Leones del Huallaga mañana a las 16:00.', 'canal' => 'Correo'],
            ['fecha' => '2026-11-04 10:15', 'mensaje' => 'Tu inscripción en Copa UDH 2026 fue aprobada.', 'canal' => 'Correo'],
        ];

        return view('participante.notificaciones.edit', compact('preferencia', 'recientes'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'activos' => ['required', 'boolean'],
            'canal' => ['required', 'in:correo,push'],
            'anticipacion' => ['required', 'integer', 'min:1', 'max:168'],
        ]);

        return redirect()->route('participante.notificaciones.edit')
            ->with('exito', 'Preferencias validadas correctamente. El guardado se implementará en el siguiente hito.');
    }
}
