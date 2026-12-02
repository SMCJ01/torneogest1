<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificacionController extends Controller
{
    // Muestra las preferencias de recordatorios del participante.
    // Devuelve: el formulario de preferencias.
    public function edit(): View
    {
        $usuario = auth()->user();

        return view('participante.notificaciones.edit', compact('usuario'));
    }

    // Valida y guarda las preferencias de recordatorios.
    // Recibe: activos, canal y horas de anticipación.
    // Devuelve: regresa al formulario con un mensaje de éxito.
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'activos' => 'required|boolean',
            'canal' => 'required|in:correo,push',
            'anticipacion' => 'required|integer|min:1|max:168',
        ], [], [
            'activos' => 'recordatorios',
            'anticipacion' => 'anticipación',
        ]);

        $usuario = auth()->user();
        $usuario->notif_activos = $request->activos;
        $usuario->notif_canal = $request->canal;
        $usuario->notif_anticipacion = $request->anticipacion;
        $usuario->save();

        return redirect()->route('participante.notificaciones.edit')
            ->with('exito', 'Preferencias guardadas correctamente.');
    }
}
