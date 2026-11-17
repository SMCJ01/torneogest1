<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use App\Models\Inscripcion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InscripcionController extends Controller
{
    /**
     * Lista las solicitudes de inscripción de los torneos del organizador.
     *
     * @return View vista con las solicitudes
     */
    public function index()
    {
        $inscripciones = Inscripcion::whereHas('torneo', function ($consulta) {
            $consulta->where('user_id', auth()->id());
        })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('organizador.inscripciones.index', compact('inscripciones'));
    }

    /**
     * Aprueba o rechaza una solicitud pendiente.
     *
     * @param  Request  $request  id de la inscripción, decisión y motivo (obligatorio si rechaza)
     * @return RedirectResponse vuelve a la lista con un mensaje de éxito o de error
     */
    public function revisar(Request $request)
    {
        $request->validate([
            'inscripcion_id' => 'required|exists:inscripciones,id',
            'decision' => 'required|in:aprobar,rechazar',
            'motivo' => 'required_if:decision,rechazar|nullable|string|max:255',
        ], [
            'motivo.required_if' => 'Debes indicar el motivo del rechazo.',
        ]);

        $inscripcion = Inscripcion::find($request->inscripcion_id);
        $torneo = $inscripcion->torneo;

        abort_if($torneo->user_id != auth()->id(), 403);

        if ($inscripcion->estado != 'Pendiente') {
            return back()->withErrors(['inscripcion_id' => 'Esta solicitud ya fue revisada.']);
        }

        if ($request->decision == 'aprobar') {
            $aprobadas = $torneo->inscripciones()->where('estado', 'Aprobada')->count();

            if ($aprobadas >= $torneo->cupos) {
                return back()->withErrors(['inscripcion_id' => 'El torneo ya no tiene cupos disponibles.']);
            }

            $inscripcion->update(['estado' => 'Aprobada', 'observacion' => null]);

            return back()->with('exito', "Inscripción de {$inscripcion->equipo->nombre} aprobada.");
        }

        $inscripcion->update(['estado' => 'Rechazada', 'observacion' => $request->motivo]);

        return back()->with('exito', "Inscripción de {$inscripcion->equipo->nombre} rechazada.");
    }
}
