<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    protected $table = 'torneos';

    protected $fillable = ['nombre', 'disciplina_id', 'fecha_inicio', 'cupos', 'estado'];

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}
