<?php

namespace Tests\Feature;

use App\Models\Disciplina;
use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModuloAdminOrganizadorTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_administrador_registra_un_usuario_con_contrasena_cifrada(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador']);

        $this->actingAs($admin)->post('/admin/usuarios', [
            'name' => 'Rosa Paredes',
            'email' => 'rosa@correo.test',
            'telefono' => '962111222',
            'rol' => 'organizador',
            'password' => 'Clave2026*',
            'password_confirmation' => 'Clave2026*',
        ])->assertRedirect('/admin/usuarios');

        $usuario = User::where('email', 'rosa@correo.test')->first();
        $this->assertSame('organizador', $usuario->rol);
        $this->assertTrue(Hash::check('Clave2026*', $usuario->password));
    }

    public function test_no_se_registra_un_correo_repetido(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador', 'email' => 'admin@correo.test']);

        $this->actingAs($admin)->post('/admin/usuarios', [
            'name' => 'Otro',
            'email' => 'admin@correo.test',
            'rol' => 'participante',
            'password' => 'Clave2026*',
            'password_confirmation' => 'Clave2026*',
        ])->assertSessionHasErrors('email');
    }

    public function test_el_administrador_registra_una_disciplina(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador']);

        $this->actingAs($admin)->post('/admin/disciplinas', [
            'nombre' => 'Vóley',
            'modalidad' => 'equipos',
            'puntos_victoria' => 3,
            'puntos_empate' => 0,
            'permite_empate' => 0,
        ])->assertRedirect('/admin/disciplinas');

        $this->assertDatabaseHas('disciplinas', ['nombre' => 'Vóley', 'permite_empate' => false]);
    }

    public function test_el_organizador_crea_un_torneo(): void
    {
        $organizador = User::factory()->create(['rol' => 'organizador']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);

        $this->actingAs($organizador)->post('/organizador/torneos', [
            'nombre' => 'Copa Primavera',
            'disciplina_id' => $futbol->id,
            'formato' => 'round_robin',
            'fecha_inicio' => now()->addDays(5)->toDateString(),
            'fecha_fin' => now()->addDays(20)->toDateString(),
            'max_equipos' => 8,
            'visibilidad' => 'publico',
        ])->assertRedirect('/organizador/torneos');

        $this->assertDatabaseHas('torneos', ['nombre' => 'Copa Primavera', 'user_id' => $organizador->id, 'cupos' => 8]);
    }

    public function test_el_organizador_rechaza_una_inscripcion_con_motivo(): void
    {
        [$organizador, $inscripcion] = $this->inscripcionPendiente(cupos: 8);

        $this->actingAs($organizador)->post('/organizador/inscripciones/revisar', [
            'inscripcion_id' => $inscripcion->id,
            'decision' => 'rechazar',
        ])->assertSessionHasErrors('motivo');

        $this->actingAs($organizador)->post('/organizador/inscripciones/revisar', [
            'inscripcion_id' => $inscripcion->id,
            'decision' => 'rechazar',
            'motivo' => 'Documentos incompletos',
        ]);

        $this->assertDatabaseHas('inscripciones', ['id' => $inscripcion->id, 'estado' => 'Rechazada', 'observacion' => 'Documentos incompletos']);
    }

    public function test_no_se_aprueba_si_no_hay_cupos(): void
    {
        [$organizador, $inscripcion] = $this->inscripcionPendiente(cupos: 0);

        $this->actingAs($organizador)->post('/organizador/inscripciones/revisar', [
            'inscripcion_id' => $inscripcion->id,
            'decision' => 'aprobar',
        ])->assertSessionHasErrors('inscripcion_id');

        $this->assertDatabaseHas('inscripciones', ['id' => $inscripcion->id, 'estado' => 'Pendiente']);
    }

    public function test_el_organizador_registra_un_resultado(): void
    {
        [$organizador, $partido] = $this->partidoProgramado();

        $this->actingAs($organizador)->post("/organizador/partidos/{$partido->id}/resultado", [
            'goles_local' => 2,
            'goles_visitante' => 1,
        ])->assertRedirect('/organizador/partidos');

        $this->assertDatabaseHas('partidos', ['id' => $partido->id, 'goles_local' => 2, 'goles_visitante' => 1, 'estado' => 'Finalizado']);
    }

    public function test_no_se_registra_empate_si_la_disciplina_no_lo_permite(): void
    {
        [$organizador, $partido] = $this->partidoProgramado();
        $partido->torneo->disciplina->update(['permite_empate' => false]);

        $this->actingAs($organizador)->post("/organizador/partidos/{$partido->id}/resultado", [
            'goles_local' => 1,
            'goles_visitante' => 1,
        ])->assertSessionHasErrors('goles_local');

        $this->assertDatabaseHas('partidos', ['id' => $partido->id, 'estado' => 'Programado']);
    }

    public function test_otro_organizador_no_registra_resultados_ajenos(): void
    {
        [, $partido] = $this->partidoProgramado();
        $otro = User::factory()->create(['rol' => 'organizador']);

        $this->actingAs($otro)->post("/organizador/partidos/{$partido->id}/resultado", [
            'goles_local' => 1,
            'goles_visitante' => 0,
        ])->assertForbidden();
    }

    private function inscripcionPendiente(int $cupos): array
    {
        $organizador = User::factory()->create(['rol' => 'organizador']);
        $capitan = User::factory()->create(['rol' => 'participante']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);
        $torneo = Torneo::create(['nombre' => 'Liga', 'disciplina_id' => $futbol->id, 'user_id' => $organizador->id, 'fecha_inicio' => now()->addDays(3), 'cupos' => $cupos]);
        $equipo = Equipo::create(['nombre' => 'Los Pumas', 'disciplina_id' => $futbol->id, 'user_id' => $capitan->id, 'integrantes' => 8]);

        return [$organizador, Inscripcion::create(['torneo_id' => $torneo->id, 'equipo_id' => $equipo->id])];
    }

    private function partidoProgramado(): array
    {
        $organizador = User::factory()->create(['rol' => 'organizador']);
        $capitan = User::factory()->create(['rol' => 'participante']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);
        $torneo = Torneo::create(['nombre' => 'Liga', 'disciplina_id' => $futbol->id, 'user_id' => $organizador->id, 'fecha_inicio' => now()->addDays(3), 'cupos' => 8]);
        $local = Equipo::create(['nombre' => 'Los Pumas', 'disciplina_id' => $futbol->id, 'user_id' => $capitan->id, 'integrantes' => 8]);
        $visitante = Equipo::create(['nombre' => 'Los Cóndores', 'disciplina_id' => $futbol->id, 'user_id' => $capitan->id, 'integrantes' => 8]);

        return [$organizador, Partido::create(['torneo_id' => $torneo->id, 'equipo_local_id' => $local->id, 'equipo_visitante_id' => $visitante->id, 'fecha' => now()->addDays(4), 'sede' => 'Estadio'])];
    }
}
