<?php

namespace App\Policies;

use App\Models\Alumno;
use App\Models\User;

class AlumnoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esStaff();
    }

    public function view(User $user, Alumno $alumno): bool
    {
        if ($user->esStaff()) {
            return true;
        }

        if ($user->esAlumno()) {
            return $user->alumno?->id === $alumno->id;
        }

        if ($user->esDocente()) {
            return $alumno->grupos()
                ->whereHas('grupo.asignacionesDocente', fn ($q) => $q->where('docente_id', $user->docente?->id))
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->esStaff();
    }

    public function update(User $user, Alumno $alumno): bool
    {
        return $user->esStaff();
    }

    public function delete(User $user, Alumno $alumno): bool
    {
        return $user->esAdmin();
    }

    public function darDeBaja(User $user, Alumno $alumno): bool
    {
        return $user->esStaff();
    }
}
