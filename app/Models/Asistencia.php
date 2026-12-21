<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $fillable = [
        'alumno_id', 'grupo_id', 'fecha', 'estado', 'justificada',
        'motivo', 'registrado_por_id', 'justificado_por_id', 'validado_por_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'justificada' => 'boolean',
        ];
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class);
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }

    public function justificadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'justificado_por_id');
    }

    public function validadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validado_por_id');
    }
}
