<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    protected $table = 'disciplinas';

    protected $fillable = ['nombre', 'modalidad', 'puntos_victoria', 'puntos_empate', 'permite_empate'];

    protected function casts(): array
    {
        return [
            'permite_empate' => 'boolean',
        ];
    }
}
