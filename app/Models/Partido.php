<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partido extends Model
{
    protected $table = 'partidos';

    protected $fillable = ['torneo_id', 'equipo_local_id', 'equipo_visitante_id', 'ronda', 'fecha', 'sede', 'goles_local', 'goles_visitante', 'observaciones', 'estado'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    /** @return BelongsTo<Torneo, $this> */
    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    /** @return BelongsTo<Equipo, $this> */
    public function local(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    /** @return BelongsTo<Equipo, $this> */
    public function visitante(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_visitante_id');
    }
}
