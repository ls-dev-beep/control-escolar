<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoGenerado extends Model
{
    protected $fillable = [
        'solicitud_id', 'ruta_archivo', 'hash_archivo',
        'expires_at', 'creado_por_id',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime'];
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(SolicitudDocumento::class, 'solicitud_id');
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por_id');
    }
}
