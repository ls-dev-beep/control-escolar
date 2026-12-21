<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alumno extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'curp', 'nia', 'sexo', 'tipo_sangre',
        'alergias', 'direccion', 'municipio', 'estado', 'cp',
        'tutor_id', 'activo', 'fecha_baja', 'motivo_baja',
    ];

    protected $hidden = ['curp', 'alergias', 'direccion'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'fecha_baja' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class);
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function grupoActual(): HasOneThrough
    {
        return $this->hasOneThrough(
            Grupo::class,
            GrupoAlumno::class,
            'alumno_id',   // FK en grupo_alumno
            'id',          // FK en grupos
            'id',          // llave local en alumnos
            'grupo_id'     // llave local en grupo_alumno
        )->where('grupo_alumno.activo', true);
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(GrupoAlumno::class);
    }

    public function solicitudesDocumentos(): HasMany
    {
        return $this->hasMany(SolicitudDocumento::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->user?->name ?? 'Sin nombre';
    }
}
