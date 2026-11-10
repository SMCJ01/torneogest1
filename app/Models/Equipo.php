<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $fillable = ['nombre', 'disciplina_id', 'user_id', 'integrantes'];

    public function disciplina()
    {
        return $this->belongsTo(Disciplina::class);
    }

    // Capitán del equipo
    public function capitan()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
