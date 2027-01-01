<?php

namespace App\Providers;

use App\Models\Alumno;
use App\Models\CicloEscolar;
use App\Models\Docente;
use App\Models\Grupo;
use App\Policies\AlumnoPolicy;
use App\Policies\CicloEscolarPolicy;
use App\Policies\DocentePolicy;
use App\Policies\GrupoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Alumno::class => AlumnoPolicy::class,
        Grupo::class => GrupoPolicy::class,
        CicloEscolar::class => CicloEscolarPolicy::class,
        Docente::class => DocentePolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
