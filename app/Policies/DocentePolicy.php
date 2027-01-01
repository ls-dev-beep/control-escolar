<?php

namespace App\Policies;

use App\Models\Docente;
use App\Models\User;

class DocentePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esStaff();
    }

    public function view(User $user, Docente $docente): bool
    {
        if ($user->esStaff()) {
            return true;
        }

        // Un docente puede ver su propia ficha
        if ($user->esDocente() && $user->docente?->id === $docente->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->esStaff();
    }

    public function update(User $user, Docente $docente): bool
    {
        return $user->esStaff();
    }

    public function delete(User $user, Docente $docente): bool
    {
        return $user->esAdmin();
    }
}
