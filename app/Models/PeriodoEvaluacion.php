<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodoEvaluacion extends Model
{
    protected $table = 'periodos_evaluacion';

    protected $fillable = [
        'ciclo_escolar_id', 'nombre', 'tipo',
        'fecha_inicio', 'fecha_fin', 'cerrado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'cerrado' => 'boolean',
        ];
    }

    public function cicloEscolar(): BelongsTo
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class);
    }

    public function scopeAbierto($query)
    {
        return $query->where('cerrado', false);
    }
}
