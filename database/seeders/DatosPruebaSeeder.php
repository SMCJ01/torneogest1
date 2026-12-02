<?php

namespace Database\Seeders;

use App\Models\Disciplina;
use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $futbol = Disciplina::create(['nombre' => 'Fútbol', 'modalidad' => 'equipos', 'puntos_victoria' => 3, 'puntos_empate' => 1, 'permite_empate' => true]);
        $tenis = Disciplina::create(['nombre' => 'Tenis', 'modalidad' => 'individual', 'puntos_victoria' => 2, 'puntos_empate' => 0, 'permite_empate' => false]);
        $lol = Disciplina::create(['nombre' => 'eSports (League of Legends)', 'modalidad' => 'equipos', 'puntos_victoria' => 3, 'puntos_empate' => 0, 'permite_empate' => false]);

        // Fechas a partir de hoy, para que la demo siempre tenga partidos próximos.
        $manana = now()->addDay();

        $organizador = User::where('email', 'organizador@torneogest.test')->first();

        $copa = Torneo::create(['nombre' => 'Copa UDH 2026', 'disciplina_id' => $futbol->id, 'user_id' => $organizador->id, 'formato' => 'grupos', 'fecha_inicio' => '2026-11-10', 'fecha_fin' => '2026-12-05', 'cupos' => 8, 'visibilidad' => 'publico', 'estado' => 'En curso']);
        $liga = Torneo::create(['nombre' => 'Liga Barrial Amarilis', 'disciplina_id' => $futbol->id, 'user_id' => $organizador->id, 'formato' => 'round_robin', 'fecha_inicio' => $manana->toDateString(), 'fecha_fin' => $manana->copy()->addWeeks(4)->toDateString(), 'cupos' => 10, 'visibilidad' => 'publico', 'estado' => 'Inscripciones']);
        Torneo::create(['nombre' => 'Open de Tenis Huánuco', 'disciplina_id' => $tenis->id, 'user_id' => $organizador->id, 'formato' => 'eliminacion_directa', 'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2026-12-03', 'cupos' => 16, 'visibilidad' => 'privado', 'estado' => 'Inscripciones']);
        $torneoLol = Torneo::create(['nombre' => 'Torneo LoL Huánuco', 'disciplina_id' => $lol->id, 'user_id' => $organizador->id, 'formato' => 'eliminacion_directa', 'fecha_inicio' => '2026-11-12', 'fecha_fin' => '2026-11-30', 'cupos' => 6, 'visibilidad' => 'publico', 'estado' => 'Inscripciones']);

        $participante = User::where('email', 'participante@torneogest.test')->first();

        $rival = User::factory()->create([
            'name' => 'Capitán Rival',
            'email' => 'rival@torneogest.test',
            'rol' => 'participante',
            'password' => 'Rival2026*',
        ]);

        $halcones = Equipo::create(['nombre' => 'Los Halcones', 'disciplina_id' => $futbol->id, 'user_id' => $participante->id, 'integrantes' => 9]);
        $kotosh = Equipo::create(['nombre' => 'Kotosh Gaming', 'disciplina_id' => $lol->id, 'user_id' => $participante->id, 'integrantes' => 5]);

        $leones = Equipo::create(['nombre' => 'Leones del Huallaga', 'disciplina_id' => $futbol->id, 'user_id' => $rival->id, 'integrantes' => 11]);
        $realPillco = Equipo::create(['nombre' => 'Real Pillco', 'disciplina_id' => $futbol->id, 'user_id' => $rival->id, 'integrantes' => 10]);
        $pillcoEsports = Equipo::create(['nombre' => 'Pillco Esports', 'disciplina_id' => $lol->id, 'user_id' => $rival->id, 'integrantes' => 5]);

        Inscripcion::create(['torneo_id' => $copa->id, 'equipo_id' => $halcones->id, 'estado' => 'Aprobada']);
        Inscripcion::create(['torneo_id' => $liga->id, 'equipo_id' => $halcones->id, 'estado' => 'Pendiente']);
        Inscripcion::create(['torneo_id' => $torneoLol->id, 'equipo_id' => $kotosh->id, 'estado' => 'Rechazada', 'observacion' => 'Cupo completo']);
        Inscripcion::create(['torneo_id' => $copa->id, 'equipo_id' => $leones->id, 'estado' => 'Aprobada']);
        Inscripcion::create(['torneo_id' => $copa->id, 'equipo_id' => $realPillco->id, 'estado' => 'Aprobada']);

        Partido::create(['torneo_id' => $copa->id, 'equipo_local_id' => $halcones->id, 'equipo_visitante_id' => $leones->id, 'fecha' => '2026-11-10 16:00', 'sede' => 'Estadio Heraclio Tapia', 'goles_local' => 3, 'goles_visitante' => 0, 'estado' => 'Finalizado']);
        Partido::create(['torneo_id' => $copa->id, 'equipo_local_id' => $realPillco->id, 'equipo_visitante_id' => $halcones->id, 'fecha' => $manana->copy()->setTime(16, 0), 'sede' => 'Losa UDH La Esperanza', 'estado' => 'Programado']);
        Partido::create(['torneo_id' => $torneoLol->id, 'equipo_local_id' => $kotosh->id, 'equipo_visitante_id' => $pillcoEsports->id, 'fecha' => '2026-11-12 19:00', 'sede' => 'En línea', 'estado' => 'Programado']);
    }
}
