<?php

namespace Tests\Feature;

use App\Mail\RecordatorioPartido;
use App\Models\Disciplina;
use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FuncionalidadesFinalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_organizador_genera_el_fixture_todos_contra_todos(): void
    {
        [$organizador, $torneo] = $this->torneoConEquipos(4);

        $this->actingAs($organizador)->post("/organizador/torneos/{$torneo->id}/fixture")
            ->assertSessionHas('exito');

        $this->assertSame(6, Partido::where('torneo_id', $torneo->id)->count());
        $this->assertSame(3, Partido::where('torneo_id', $torneo->id)->max('ronda'));
        $this->assertSame('En curso', $torneo->fresh()->estado);
    }

    public function test_con_equipos_impares_cada_equipo_juega_contra_todos(): void
    {
        [$organizador, $torneo] = $this->torneoConEquipos(3);

        $this->actingAs($organizador)->post("/organizador/torneos/{$torneo->id}/fixture");

        $this->assertSame(3, Partido::where('torneo_id', $torneo->id)->count());
    }

    public function test_no_se_genera_el_fixture_dos_veces(): void
    {
        [$organizador, $torneo] = $this->torneoConEquipos(4);

        $this->actingAs($organizador)->post("/organizador/torneos/{$torneo->id}/fixture");
        $this->actingAs($organizador)->post("/organizador/torneos/{$torneo->id}/fixture")
            ->assertSessionHasErrors('fixture');

        $this->assertSame(6, Partido::where('torneo_id', $torneo->id)->count());
    }

    public function test_no_se_genera_el_fixture_con_menos_de_dos_equipos(): void
    {
        [$organizador, $torneo] = $this->torneoConEquipos(1);

        $this->actingAs($organizador)->post("/organizador/torneos/{$torneo->id}/fixture")
            ->assertSessionHasErrors('fixture');
    }

    public function test_la_tabla_de_posiciones_suma_los_puntos_de_la_disciplina(): void
    {
        [$organizador, $torneo, $equipos] = $this->torneoConEquipos(2);
        Partido::create(['torneo_id' => $torneo->id, 'equipo_local_id' => $equipos[0]->id, 'equipo_visitante_id' => $equipos[1]->id, 'fecha' => now(), 'sede' => 'Estadio', 'goles_local' => 3, 'goles_visitante' => 1, 'estado' => 'Finalizado']);

        $respuesta = $this->get("/posiciones?torneo={$torneo->id}")->assertOk();

        $posiciones = $respuesta->viewData('posiciones');
        $this->assertSame('Equipo 1', $posiciones[0]['equipo']);
        $this->assertSame(3, $posiciones[0]['pts']);
        $this->assertSame(0, $posiciones[1]['pts']);
    }

    public function test_se_envian_recordatorios_a_los_capitanes(): void
    {
        Mail::fake();
        [$organizador, $torneo, $equipos] = $this->torneoConEquipos(2);
        Partido::create(['torneo_id' => $torneo->id, 'equipo_local_id' => $equipos[0]->id, 'equipo_visitante_id' => $equipos[1]->id, 'fecha' => now()->addHours(5), 'sede' => 'Estadio']);

        $this->actingAs($organizador)->post('/organizador/partidos/recordatorios')
            ->assertSessionHas('exito');

        Mail::assertSent(RecordatorioPartido::class, 2);
    }

    public function test_no_se_envia_recordatorio_si_el_capitan_lo_desactivo(): void
    {
        Mail::fake();
        [$organizador, $torneo, $equipos] = $this->torneoConEquipos(2);
        $capitan = $equipos[0]->capitan;
        $capitan->notif_activos = false;
        $capitan->save();
        Partido::create(['torneo_id' => $torneo->id, 'equipo_local_id' => $equipos[0]->id, 'equipo_visitante_id' => $equipos[1]->id, 'fecha' => now()->addHours(5), 'sede' => 'Estadio']);

        $this->actingAs($organizador)->post('/organizador/partidos/recordatorios');

        Mail::assertSent(RecordatorioPartido::class, 1);
    }

    public function test_el_participante_cancela_una_solicitud_pendiente(): void
    {
        [, $torneo, $equipos] = $this->torneoConEquipos(0, 1);
        $inscripcion = Inscripcion::create(['torneo_id' => $torneo->id, 'equipo_id' => $equipos[0]->id]);

        $this->actingAs($equipos[0]->capitan)->post("/participante/inscripciones/{$inscripcion->id}/cancelar")
            ->assertSessionHas('exito');

        $this->assertDatabaseMissing('inscripciones', ['id' => $inscripcion->id]);
    }

    public function test_no_se_cancela_una_solicitud_aprobada(): void
    {
        [, , $equipos] = $this->torneoConEquipos(1);
        $inscripcion = Inscripcion::where('equipo_id', $equipos[0]->id)->first();

        $this->actingAs($equipos[0]->capitan)->post("/participante/inscripciones/{$inscripcion->id}/cancelar")
            ->assertSessionHasErrors('inscripcion');

        $this->assertDatabaseHas('inscripciones', ['id' => $inscripcion->id, 'estado' => 'Aprobada']);
    }

    // Crea un torneo de fútbol con equipos aprobados y, si se pide, equipos sin inscribir.
    // Devuelve: el organizador, el torneo y la lista de equipos.
    private function torneoConEquipos(int $aprobados, int $sinInscribir = 0): array
    {
        $organizador = User::factory()->create(['rol' => 'organizador']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol', 'puntos_victoria' => 3, 'puntos_empate' => 1]);
        $torneo = Torneo::create(['nombre' => 'Liga', 'disciplina_id' => $futbol->id, 'user_id' => $organizador->id, 'fecha_inicio' => now()->addDays(3), 'cupos' => 8, 'visibilidad' => 'publico']);

        $equipos = [];
        for ($i = 1; $i <= $aprobados + $sinInscribir; $i++) {
            $capitan = User::factory()->create(['rol' => 'participante']);
            $equipo = Equipo::create(['nombre' => "Equipo {$i}", 'disciplina_id' => $futbol->id, 'user_id' => $capitan->id, 'integrantes' => 8]);
            if ($i <= $aprobados) {
                Inscripcion::create(['torneo_id' => $torneo->id, 'equipo_id' => $equipo->id, 'estado' => 'Aprobada']);
            }
            $equipos[] = $equipo;
        }

        return [$organizador, $torneo, $equipos];
    }
}
