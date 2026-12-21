<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Docente extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'rfc', 'cedula_profesional', 'especialidad',
        'fecha_ingreso', 'activo',
    ];

    protected $hidden = ['rfc'];

    protected function casts(): array
    {
        return ['fecha_ingreso' => 'date', 'activo' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function materias(): BelongsToMany
    {
        return $this->belongsToMany(Materia::class, 'docente_materia_grupo', 'docente_id', 'materia_id');
    }

    public function grupos(): BelongsToMany
    {
        return $this->belongsToMany(Grupo::class, 'docente_materia_grupo', 'docente_id', 'grupo_id');
    }
}
