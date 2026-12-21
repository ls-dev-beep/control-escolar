<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraAuditoria extends Model
{
    protected $fillable = [
        'usuario_id', 'accion', 'entidad', 'entidad_id',
        'detalles', 'ip', 'user_agent',
    ];

    protected function casts(): array
    {
        return ['detalles' => 'array'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public static function registrar(string $accion, string $entidad, ?int $entidadId = null, ?array $detalles = null): void
    {
        static::create([
            'usuario_id' => auth()->id(),
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $entidadId,
            'detalles' => $detalles,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
