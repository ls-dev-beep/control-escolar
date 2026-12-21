<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SolicitudDocumento extends Model
{
    protected $fillable = [
        'alumno_id', 'tipo_documento', 'estado',
        'solicitado_por_id', 'entregado_por_id',
        'fecha_solicitud', 'fecha_entrega',
    ];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'date',
            'fecha_entrega' => 'date',
        ];
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function solicitadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'solicitado_por_id');
    }

    public function entregadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entregado_por_id');
    }

    public function documentoGenerado(): HasOne
    {
        return $this->hasOne(DocumentoGenerado::class, 'solicitud_id');
    }
}
