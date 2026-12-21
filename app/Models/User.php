<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'rol', 'activo',
        'telefono', 'fecha_nacimiento', 'genero', 'foto',
        'two_factor_secret', 'two_factor_recovery_codes',
        'password_changed_at',
    ];

    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'password_changed_at' => 'datetime',
        ];
    }

    // ── Relaciones por tipo de usuario ──

    public function alumno(): HasOne
    {
        return $this->hasOne(Alumno::class);
    }

    public function docente(): HasOne
    {
        return $this->hasOne(Docente::class);
    }

    public function tutor(): HasOne
    {
        return $this->hasOne(Tutor::class);
    }

    // ── Helpers de rol ──

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function esControlEscolar(): bool
    {
        return $this->rol === 'control_escolar';
    }

    public function esDocente(): bool
    {
        return $this->rol === 'docente';
    }

    public function esAlumno(): bool
    {
        return $this->rol === 'alumno';
    }

    public function esTutor(): bool
    {
        return $this->rol === 'tutor';
    }

    public function esStaff(): bool
    {
        return in_array($this->rol, ['admin', 'control_escolar']);
    }
}
