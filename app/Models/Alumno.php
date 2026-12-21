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
        'user_id', 'curp', 'nia', 'nacionalidad', 'pais_nacimiento',
        'estado_nacimiento', 'municipio_nacimiento', 'correo_personal',
        'nombre_padre_tutor', 'imss', 'grupo_indigena', 'habla_dialecto',
        'madre_soltera', 'sexo', 'tipo_sangre', 'alergias',
        'direccion', 'pais', 'colonia', 'poblacion', 'municipio', 'estado', 'cp',
        'activo', 'fecha_baja', 'motivo_baja',
    ];

    protected $hidden = ['curp', 'alergias', 'direccion'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'grupo_indigena' => 'boolean',
            'habla_dialecto' => 'boolean',
            'madre_soltera' => 'boolean',
            'fecha_baja' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contacto(): HasOne
    {
        return $this->hasOne(Contacto::class);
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

    /**
     * Siguiente NIA disponible, en base al último registrado.
     * Conserva el ancho del último (ej. 100001 → 100002).
     */
    public static function siguienteNia(): string
    {
        $ultimo = static::query()
            ->whereNotNull('nia')
            ->orderByRaw('CAST(nia AS UNSIGNED) DESC')
            ->value('nia');

        $siguiente = $ultimo !== null ? ((int) $ultimo) + 1 : 100001;

        return str_pad((string) $siguiente, max(6, strlen((string) $ultimo)), '0', STR_PAD_LEFT);
    }
}
