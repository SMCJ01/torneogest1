<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use App\Mail\RecordatorioPartido;
use App\Models\Partido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PartidoController extends Controller
{
    // Lista los partidos de los torneos del organizador.
    // Devuelve: la pantalla con los partidos y sus marcadores.
    public function index(): View
    {
        $partidos = Partido::whereHas('torneo', function ($consulta) {
            $consulta->where('user_id', auth()->id());
        })
            ->orderBy('fecha')
            ->get();

        return view('organizador.partidos.index', compact('partidos'));
    }

    // Muestra el formulario para registrar el resultado de un partido.
    // Recibe: el partido elegido.
    // Devuelve: el formulario de resultado.
    public function resultado(int $id): View
    {
        $partido = $this->buscarPartido($id);

        return view('organizador.partidos.resultado', compact('partido'));
    }

    // Valida y guarda el marcador; el partido pasa a Finalizado.
    // Recibe: goles del local, goles del visitante y observaciones, y el partido elegido.
    // Devuelve: regresa a la lista con un mensaje de éxito o de error.
    public function guardarResultado(Request $request, int $id): RedirectResponse
    {
        $partido = $this->buscarPartido($id);

        $request->validate([
            'goles_local' => 'required|integer|min:0|max:99',
            'goles_visitante' => 'required|integer|min:0|max:99',
            'observaciones' => 'nullable|string|max:500',
        ], [], [
            'goles_local' => 'goles del local',
            'goles_visitante' => 'goles del visitante',
        ]);

        if ($partido->estado == 'Finalizado') {
            return back()->withErrors(['goles_local' => 'Este partido ya tiene un resultado registrado.']);
        }

        if ($request->goles_local == $request->goles_visitante && ! $partido->torneo->disciplina->permite_empate) {
            return back()->withErrors(['goles_local' => 'La disciplina de este torneo no permite empates.'])->withInput();
        }

        $partido->update([
            'goles_local' => $request->goles_local,
            'goles_visitante' => $request->goles_visitante,
            'observaciones' => $request->observaciones,
            'estado' => 'Finalizado',
        ]);

        return redirect()->route('organizador.partidos.index')
            ->with('exito', "Resultado registrado: {$partido->local->nombre} {$partido->goles_local} - {$partido->goles_visitante} {$partido->visitante->nombre}.");
    }

    // Envía un correo a los capitanes de los equipos con partidos próximos.
    // Solo se envía si el capitán tiene los recordatorios activados por correo
    // y el partido está dentro de las horas de anticipación que eligió.
    // Devuelve: regresa a la lista con la cantidad de correos enviados o un aviso.
    public function enviarRecordatorios(): RedirectResponse
    {
        $partidos = Partido::whereHas('torneo', function ($consulta) {
            $consulta->where('user_id', auth()->id());
        })
            ->where('estado', 'Programado')
            ->where('fecha', '>', now())
            ->get();

        $enviados = 0;
        foreach ($partidos as $partido) {
            foreach ([$partido->local, $partido->visitante] as $equipo) {
                $capitan = $equipo->capitan;
                $limite = now()->addHours($capitan->notif_anticipacion);

                if ($capitan->notif_activos && $capitan->notif_canal == 'correo' && $partido->fecha <= $limite) {
                    Mail::to($capitan->email)->send(new RecordatorioPartido($partido, $equipo));
                    $enviados++;
                }
            }
        }

        if ($enviados == 0) {
            return back()->withErrors(['recordatorios' => 'No hay partidos dentro del tiempo de anticipación que eligieron los capitanes.']);
        }

        return back()->with('exito', "Se enviaron {$enviados} recordatorio(s) por correo.");
    }

    // Busca un partido que pertenezca a un torneo del organizador.
    // Recibe: el partido elegido.
    // Devuelve: el partido; si no existe o es de otro organizador muestra un error.
    private function buscarPartido(int $id): Partido
    {
        $partido = Partido::findOrFail($id);

        abort_if($partido->torneo->user_id != auth()->id(), 403);

        return $partido;
    }
}
