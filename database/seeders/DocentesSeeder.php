<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocentesSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = [
            [
                'name' => 'Lucía Méndez García',
                'email' => 'lucia.mendez@control-escolar.test',
                'rfc' => 'MEGL850312ABC',
                'cedula_profesional' => '7890123',
                'especialidad' => 'Matemáticas',
                'fecha_ingreso' => '2020-08-15',
            ],
            [
                'name' => 'Carlos Ruiz Hernández',
                'email' => 'carlos.ruiz@control-escolar.test',
                'rfc' => 'RUHC901105DEF',
                'cedula_profesional' => '8901234',
                'especialidad' => 'Español',
                'fecha_ingreso' => '2019-02-01',
            ],
            [
                'name' => 'Elena Torres Jiménez',
                'email' => 'elena.torres@control-escolar.test',
                'rfc' => 'TOJE880720GHI',
                'cedula_profesional' => '9012345',
                'especialidad' => 'Historia',
                'fecha_ingreso' => '2021-01-10',
            ],
            [
                'name' => 'Roberto Silva Flores',
                'email' => 'roberto.silva@control-escolar.test',
                'rfc' => 'SIFR830930JKL',
                'cedula_profesional' => '7812345',
                'especialidad' => 'Ciencias',
                'fecha_ingreso' => '2018-09-05',
            ],
        ];

        foreach ($docentes as $datos) {
            $user = User::updateOrCreate(
                ['email' => $datos['email']],
                [
                    'name' => $datos['name'],
                    'password' => bcrypt('Password123!'),
                    'rol' => 'docente',
                    'activo' => true,
                    'email_verified_at' => now(),
                ]
            );

            Docente::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'rfc' => $datos['rfc'],
                    'cedula_profesional' => $datos['cedula_profesional'],
                    'especialidad' => $datos['especialidad'],
                    'fecha_ingreso' => $datos['fecha_ingreso'],
                    'activo' => true,
                ]
            );
        }
    }
}
