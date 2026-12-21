<?php

namespace App\Providers;

use App\Models\Alumno;
use App\Models\Tutor;
use App\Policies\AlumnoPolicy;
use App\Policies\TutorPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Alumno::class => AlumnoPolicy::class,
        Tutor::class => TutorPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
