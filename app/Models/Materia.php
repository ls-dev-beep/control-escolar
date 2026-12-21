<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Materia extends Model
{
    protected $fillable = ['nombre', 'clave', 'creditos', 'grado_id', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'creditos' => 'integer'];
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class);
    }

    public function docentes(): BelongsToMany
    {
        return $this->belongsToMany(Docente::class, 'docente_materia_grupo', 'materia_id', 'docente_id');
    }
}
