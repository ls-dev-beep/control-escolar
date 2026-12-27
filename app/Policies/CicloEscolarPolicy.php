<?php

namespace App\Policies;

use App\Models\CicloEscolar;
use App\Models\User;

class CicloEscolarPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esStaff();
    }

    public function create(User $user): bool
    {
        return $user->esStaff();
    }

    public function update(User $user, CicloEscolar $ciclo): bool
    {
        return $user->esStaff();
    }

    public function delete(User $user, CicloEscolar $ciclo): bool
    {
        return $user->esAdmin();
    }
}
