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
        // Disciplinas
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);
        $tenis = Disciplina::create(['nombre' => 'Tenis']);
        $lol = Disciplina::create(['nombre' => 'eSports (League of Legends)']);

        // Torneos
        $copa = Torneo::create(['nombre' => 'Copa UDH 2026', 'disciplina_id' => $futbol->id, 'fecha_inicio' => '2026-11-10', 'cupos' => 8, 'estado' => 'En curso']);
        $liga = Torneo::create(['nombre' => 'Liga Barrial Amarilis', 'disciplina_id' => $futbol->id, 'fecha_inicio' => '2026-11-25', 'cupos' => 10, 'estado' => 'Inscripciones']);
        Torneo::create(['nombre' => 'Open de Tenis Huánuco', 'disciplina_id' => $tenis->id, 'fecha_inicio' => '2026-12-01', 'cupos' => 16, 'estado' => 'Inscripciones']);
        $torneoLol = Torneo::create(['nombre' => 'Torneo LoL Huánuco', 'disciplina_id' => $lol->id, 'fecha_inicio' => '2026-11-12', 'cupos' => 6, 'estado' => 'Inscripciones']);

        // Participante demo (creado en UserSeeder)
        $participante = User::where('email', 'participante@torneogest.test')->first();

        // Otro participante, capitán de los equipos rivales
        $rival = User::factory()->create([
            'name' => 'Capitán Rival',
            'email' => 'rival@torneogest.test',
            'rol' => 'participante',
            'password' => 'Rival2026*',
        ]);

        // Equipos del participante demo
        $halcones = Equipo::create(['nombre' => 'Los Halcones', 'disciplina_id' => $futbol->id, 'user_id' => $participante->id, 'integrantes' => 9]);
        $kotosh = Equipo::create(['nombre' => 'Kotosh Gaming', 'disciplina_id' => $lol->id, 'user_id' => $participante->id, 'integrantes' => 5]);

        // Equipos rivales
        $leones = Equipo::create(['nombre' => 'Leones del Huallaga', 'disciplina_id' => $futbol->id, 'user_id' => $rival->id, 'integrantes' => 11]);
        $realPillco = Equipo::create(['nombre' => 'Real Pillco', 'disciplina_id' => $futbol->id, 'user_id' => $rival->id, 'integrantes' => 10]);
        $pillcoEsports = Equipo::create(['nombre' => 'Pillco Esports', 'disciplina_id' => $lol->id, 'user_id' => $rival->id, 'integrantes' => 5]);

        // Inscripciones
        Inscripcion::create(['torneo_id' => $copa->id, 'equipo_id' => $halcones->id, 'estado' => 'Aprobada']);
        Inscripcion::create(['torneo_id' => $liga->id, 'equipo_id' => $halcones->id, 'estado' => 'Pendiente']);
        Inscripcion::create(['torneo_id' => $torneoLol->id, 'equipo_id' => $kotosh->id, 'estado' => 'Rechazada', 'observacion' => 'Cupo completo']);
        Inscripcion::create(['torneo_id' => $copa->id, 'equipo_id' => $leones->id, 'estado' => 'Aprobada']);
        Inscripcion::create(['torneo_id' => $copa->id, 'equipo_id' => $realPillco->id, 'estado' => 'Aprobada']);

        // Partidos
        Partido::create(['torneo_id' => $copa->id, 'equipo_local_id' => $halcones->id, 'equipo_visitante_id' => $leones->id, 'fecha' => '2026-11-10 16:00', 'sede' => 'Estadio Heraclio Tapia', 'estado' => 'Finalizado']);
        Partido::create(['torneo_id' => $copa->id, 'equipo_local_id' => $realPillco->id, 'equipo_visitante_id' => $halcones->id, 'fecha' => '2026-11-17 16:00', 'sede' => 'Losa UDH La Esperanza', 'estado' => 'Programado']);
        Partido::create(['torneo_id' => $torneoLol->id, 'equipo_local_id' => $kotosh->id, 'equipo_visitante_id' => $pillcoEsports->id, 'fecha' => '2026-11-12 19:00', 'sede' => 'En línea', 'estado' => 'Programado']);
    }
}
