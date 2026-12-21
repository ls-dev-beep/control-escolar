<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrupoAlumno extends Model
{
    protected $table = 'grupo_alumno';

    protected $fillable = [
        'grupo_id', 'alumno_id', 'ciclo_escolar_id',
        'fecha_asignacion', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_asignacion' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class);
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function cicloEscolar(): BelongsTo
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }
}
