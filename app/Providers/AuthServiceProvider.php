<?php

namespace App\Providers;

use App\Models\Alumno;
use App\Policies\AlumnoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Alumno::class => AlumnoPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
