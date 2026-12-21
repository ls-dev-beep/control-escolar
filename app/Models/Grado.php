<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grado extends Model
{
    protected $fillable = ['nombre', 'nivel_educativo', 'orden'];

    public function grupos(): HasMany
    {
        return $this->hasMany(Grupo::class);
    }

    public function materias(): HasMany
    {
        return $this->hasMany(Materia::class);
    }
}
