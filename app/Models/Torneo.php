<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    protected $table = 'torneos';

    public const FORMATOS = [
        'round_robin' => 'Round-robin (todos contra todos)',
        'eliminacion_directa' => 'Eliminación directa',
        'grupos' => 'Fase de grupos + eliminación directa',
    ];

    protected $fillable = ['nombre', 'descripcion', 'disciplina_id', 'user_id', 'formato', 'fecha_inicio', 'fecha_fin', 'cupos', 'visibilidad', 'estado'];

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function organizador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}
