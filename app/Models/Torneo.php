<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Torneo extends Model
{
    public const FORMATOS = [
        'round_robin' => 'Round-robin (todos contra todos)',
        'eliminacion_directa' => 'Eliminación directa',
        'grupos' => 'Fase de grupos + eliminación directa',
    ];

    protected $table = 'torneos';

    protected $fillable = ['nombre', 'descripcion', 'disciplina_id', 'user_id', 'formato', 'fecha_inicio', 'fecha_fin', 'cupos', 'visibilidad', 'estado'];

    /** @return BelongsTo<Disciplina, $this> */
    public function disciplina(): BelongsTo
    {
        return $this->belongsTo(Disciplina::class);
    }

    /** @return BelongsTo<User, $this> */
    public function organizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return HasMany<Inscripcion, $this> */
    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class);
    }

    /** @return HasMany<Partido, $this> */
    public function partidos(): HasMany
    {
        return $this->hasMany(Partido::class);
    }
}
