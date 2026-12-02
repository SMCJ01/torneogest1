<?php

namespace App\Http\Controllers\Organizador;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use App\Models\Partido;
use App\Models\Torneo;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TorneoController extends Controller
{
    // Lista los torneos creados por el organizador que inició sesión.
    // Devuelve: la pantalla con sus torneos, equipos aprobados y partidos.
    public function index(): View
    {
        $torneos = Torneo::where('user_id', auth()->id())
            ->withCount(['inscripciones as aprobadas' => function ($consulta) {
                $consulta->where('estado', 'Aprobada');
            }])
            ->withCount('partidos')
            ->orderBy('fecha_inicio')
            ->get();

        return view('organizador.torneos.index', compact('torneos'));
    }

    // Muestra el formulario para crear un torneo.
    // Devuelve: el formulario con disciplinas y formatos.
    public function create(): View
    {
        $disciplinas = Disciplina::orderBy('nombre')->get();
        $formatos = Torneo::FORMATOS;

        return view('organizador.torneos.create', compact('disciplinas', 'formatos'));
    }

    // Valida y guarda un torneo nuevo a nombre del organizador.
    // Recibe: datos del formulario del torneo.
    // Devuelve: regresa a la lista con un mensaje de éxito.
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'formato' => 'required|in:round_robin,eliminacion_directa,grupos',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'max_equipos' => 'required|integer|min:2|max:64',
            'visibilidad' => 'required|in:publico,privado',
        ], [], [
            'disciplina_id' => 'disciplina',
            'max_equipos' => 'número máximo de equipos',
        ]);

        Torneo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'disciplina_id' => $request->disciplina_id,
            'user_id' => auth()->id(),
            'formato' => $request->formato,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'cupos' => $request->max_equipos,
            'visibilidad' => $request->visibilidad,
            'estado' => 'Inscripciones',
        ]);

        return redirect()->route('organizador.torneos.index')
            ->with('exito', 'Torneo creado correctamente. Ya puede recibir inscripciones.');
    }

    // Arma los partidos del torneo con los equipos aprobados.
    // En eliminación directa se juega una ronda por parejas; en los demás formatos todos juegan contra todos.
    // Recibe: el torneo elegido.
    // Devuelve: regresa a la lista con un mensaje de éxito o de error.
    public function generarFixture(int $id): RedirectResponse
    {
        $torneo = Torneo::findOrFail($id);

        abort_if($torneo->user_id != auth()->id(), 403);

        if ($torneo->partidos()->exists()) {
            return back()->withErrors(['fixture' => "El fixture de {$torneo->nombre} ya fue generado."]);
        }

        $equipos = $torneo->inscripciones()->where('estado', 'Aprobada')->pluck('equipo_id')->all();

        if (count($equipos) < 2) {
            return back()->withErrors(['fixture' => "{$torneo->nombre} necesita al menos 2 equipos aprobados para generar el fixture."]);
        }

        $rondas = $torneo->formato == 'eliminacion_directa'
            ? [array_chunk($equipos, 2)]
            : $this->todosContraTodos($equipos);

        $total = 0;
        foreach ($rondas as $numero => $cruces) {
            $dia = Carbon::parse($torneo->fecha_inicio)->addWeeks($numero)->setTime(16, 0);

            foreach ($cruces as $orden => $cruce) {
                if (count($cruce) < 2 || in_array(null, $cruce, true)) {
                    continue;
                }

                Partido::create([
                    'torneo_id' => $torneo->id,
                    'equipo_local_id' => $cruce[0],
                    'equipo_visitante_id' => $cruce[1],
                    'ronda' => $numero + 1,
                    'fecha' => $dia->copy()->addHours(2 * $orden),
                    'sede' => 'Por definir',
                    'estado' => 'Programado',
                ]);
                $total++;
            }
        }

        $torneo->update(['estado' => 'En curso']);

        return back()->with('exito', "Fixture de {$torneo->nombre} generado: {$total} partidos en ".count($rondas).' fecha(s).');
    }

    // Reparte los equipos en fechas para que cada uno juegue una vez contra todos los demás.
    // Si el número de equipos es impar, en cada fecha un equipo descansa.
    // Recibe: la lista de equipos.
    // Devuelve: las fechas, cada una con sus parejas de equipos.
    /**
     * @param  array<int, int|null>  $equipos
     * @return array<int, array<int, array<int, int|null>>>
     */
    private function todosContraTodos(array $equipos): array
    {
        if (count($equipos) % 2 == 1) {
            $equipos[] = null;
        }

        $cantidad = count($equipos);
        $rondas = [];

        for ($ronda = 0; $ronda < $cantidad - 1; $ronda++) {
            $cruces = [];
            for ($i = 0; $i < $cantidad / 2; $i++) {
                $cruces[] = [$equipos[$i], $equipos[$cantidad - 1 - $i]];
            }
            $rondas[] = $cruces;

            $ultimo = array_pop($equipos);
            array_splice($equipos, 1, 0, [$ultimo]);
        }

        return $rondas;
    }
}
