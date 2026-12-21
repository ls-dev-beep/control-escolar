<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grupo extends Model
{
    protected $fillable = [
        'grado_id', 'ciclo_escolar_id', 'nombre_grupo',
        'capacidad', 'tutor_docente_id', 'activo',
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'capacidad' => 'integer'];
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class);
    }

    public function cicloEscolar(): BelongsTo
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }

    public function tutorDocente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'tutor_docente_id');
    }

    public function alumnos(): BelongsToMany
    {
        return $this->belongsToMany(Alumno::class, 'grupo_alumno', 'grupo_id', 'alumno_id')
            ->withPivot(['ciclo_escolar_id', 'fecha_asignacion', 'activo'])
            ->wherePivot('activo', true);
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class);
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function asignacionesDocente(): HasMany
    {
        return $this->hasMany(DocenteMateriaGrupo::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->grado->nombre}° {$this->nombre_grupo}";
    }
}
