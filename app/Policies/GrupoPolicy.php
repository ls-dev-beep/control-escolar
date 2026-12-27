<?php

namespace App\Policies;

use App\Models\Grupo;
use App\Models\User;

class GrupoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esStaff();
    }

    public function view(User $user, Grupo $grupo): bool
    {
        if ($user->esStaff()) {
            return true;
        }

        if ($user->esAlumno()) {
            return $user->alumno?->grupos()
                ->where('grupo_id', $grupo->id)
                ->where('activo', true)
                ->exists() ?? false;
        }

        if ($user->esDocente()) {
            return $grupo->asignacionesDocente()
                ->where('docente_id', $user->docente?->id)
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->esStaff();
    }

    public function update(User $user, Grupo $grupo): bool
    {
        return $user->esStaff();
    }

    public function delete(User $user, Grupo $grupo): bool
    {
        return $user->esAdmin();
    }
}
