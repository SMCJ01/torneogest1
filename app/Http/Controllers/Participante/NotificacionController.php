<?php

namespace App\Http\Controllers\Participante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    // Muestra las preferencias guardadas del participante
    public function edit()
    {
        $usuario = auth()->user();

        return view('participante.notificaciones.edit', compact('usuario'));
    }

    // Guarda las preferencias en la tabla users
    public function update(Request $request)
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
