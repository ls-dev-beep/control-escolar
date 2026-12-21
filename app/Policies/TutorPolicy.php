<?php

namespace App\Policies;

use App\Models\Tutor;
use App\Models\User;

class TutorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esStaff();
    }

    public function view(User $user, Tutor $tutor): bool
    {
        if ($user->esStaff()) {
            return true;
        }

        // Un tutor solo se ve a sí mismo
        if ($user->esTutor()) {
            return $user->tutor?->id === $tutor->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->esStaff();
    }

    public function update(User $user, Tutor $tutor): bool
    {
        return $user->esStaff();
    }

    public function delete(User $user, Tutor $tutor): bool
    {
        return $user->esAdmin();
    }
}
