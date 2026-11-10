<?php

namespace Tests\Feature;

use App\Models\Disciplina;
use App\Models\Equipo;
use App\Models\Torneo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuloParticipanteTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_participante_crea_un_equipo(): void
    {
        $participante = User::factory()->create(['rol' => 'participante']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);

        $this->actingAs($participante)->post('/participante/equipos', [
            'nombre' => 'Los Pumas',
            'disciplina_id' => $futbol->id,
            'integrantes' => 8,
        ])->assertRedirect('/participante/equipos');

        $this->assertDatabaseHas('equipos', ['nombre' => 'Los Pumas', 'user_id' => $participante->id]);
    }

    public function test_no_se_crea_un_equipo_sin_nombre(): void
    {
        $participante = User::factory()->create(['rol' => 'participante']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);

        $this->actingAs($participante)->post('/participante/equipos', [
            'nombre' => '',
            'disciplina_id' => $futbol->id,
            'integrantes' => 8,
        ])->assertSessionHasErrors('nombre');

        $this->assertDatabaseCount('equipos', 0);
    }

    public function test_el_participante_solicita_una_inscripcion(): void
    {
        $participante = User::factory()->create(['rol' => 'participante']);
        $futbol = Disciplina::create(['nombre' => 'Fútbol']);
        $torneo = Torneo::create(['nombre' => 'Copa Test', 'disciplina_id' => $futbol->id, 'fecha_inicio' => '2026-12-01', 'cupos' => 8]);
        $equipo = Equipo::create(['nombre' => 'Los Pumas', 'disciplina_id' => $futbol->id, 'user_id' => $participante->id, 'integrantes' => 8]);

        $this->actingAs($participante)->post('/participante/inscripciones', [
            'torneo_id' => $torneo->id,
            'equipo_id' => $equipo->id,
            'acepta_reglamento' => '1',
        ])->assertRedirect('/participante/inscripciones');

        $this->assertDatabaseHas('inscripciones', ['torneo_id' => $torneo->id, 'equipo_id' => $equipo->id, 'estado' => 'Pendiente']);
    }

    public function test_un_organizador_no_entra_al_modulo_participante(): void
    {
        $organizador = User::factory()->create(['rol' => 'organizador']);

        $this->actingAs($organizador)->get('/participante/equipos')->assertForbidden();
    }
}
