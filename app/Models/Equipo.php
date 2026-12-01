<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $fillable = ['nombre', 'disciplina_id', 'user_id', 'integrantes'];

    /** @return BelongsTo<Disciplina, $this> */
    public function disciplina(): BelongsTo
    {
        return $this->belongsTo(Disciplina::class);
    }

    /** @return BelongsTo<User, $this> */
    public function capitan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
