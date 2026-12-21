<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CicloEscolar extends Model
{
    protected $table = 'ciclos_escolares';

    protected $fillable = ['nombre', 'fecha_inicio', 'fecha_fin', 'activo'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(Grupo::class);
    }

    public function periodos(): HasMany
    {
        return $this->hasMany(PeriodoEvaluacion::class);
    }

    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    public static function vigente(): ?self
    {
        return static::activo()->first();
    }
}
