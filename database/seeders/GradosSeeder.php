<?php

namespace Database\Seeders;

use App\Models\Grado;
use Illuminate\Database\Seeder;

class GradosSeeder extends Seeder
{
    public function run(): void
    {
        $grados = [
            // Primaria
            ['nombre' => '1°', 'nivel_educativo' => 'Primaria', 'orden' => 1],
            ['nombre' => '2°', 'nivel_educativo' => 'Primaria', 'orden' => 2],
            ['nombre' => '3°', 'nivel_educativo' => 'Primaria', 'orden' => 3],
            ['nombre' => '4°', 'nivel_educativo' => 'Primaria', 'orden' => 4],
            ['nombre' => '5°', 'nivel_educativo' => 'Primaria', 'orden' => 5],
            ['nombre' => '6°', 'nivel_educativo' => 'Primaria', 'orden' => 6],
            // Secundaria
            ['nombre' => '1°', 'nivel_educativo' => 'Secundaria', 'orden' => 7],
            ['nombre' => '2°', 'nivel_educativo' => 'Secundaria', 'orden' => 8],
            ['nombre' => '3°', 'nivel_educativo' => 'Secundaria', 'orden' => 9],
            // Bachillerato
            ['nombre' => '1°', 'nivel_educativo' => 'Bachillerato', 'orden' => 10],
            ['nombre' => '2°', 'nivel_educativo' => 'Bachillerato', 'orden' => 11],
            ['nombre' => '3°', 'nivel_educativo' => 'Bachillerato', 'orden' => 12],
        ];

        foreach ($grados as $grado) {
            Grado::updateOrCreate(
                ['nombre' => $grado['nombre'], 'nivel_educativo' => $grado['nivel_educativo']],
                ['orden' => $grado['orden']]
            );
        }
    }
}
