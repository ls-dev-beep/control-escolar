<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contacto extends Model
{
    protected $fillable = [
        'alumno_id', 'nombre', 'telefono', 'email', 'parentesco',
        'calle', 'colonia', 'poblacion', 'cp', 'pais', 'estado', 'municipio',
    ];

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }
}
