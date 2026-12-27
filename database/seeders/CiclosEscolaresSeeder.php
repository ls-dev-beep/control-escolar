<?php

namespace Database\Seeders;

use App\Models\CicloEscolar;
use Illuminate\Database\Seeder;

class CiclosEscolaresSeeder extends Seeder
{
    public function run(): void
    {
        $ciclos = [
            [
                'nombre' => '2025-2026',
                'fecha_inicio' => '2025-08-18',
                'fecha_fin' => '2026-07-17',
                'activo' => false,
            ],
            [
                'nombre' => '2026-2027',
                'fecha_inicio' => '2026-08-17',
                'fecha_fin' => '2027-07-16',
                'activo' => true,
            ],
        ];

        foreach ($ciclos as $ciclo) {
            CicloEscolar::updateOrCreate(
                ['nombre' => $ciclo['nombre']],
                [
                    'fecha_inicio' => $ciclo['fecha_inicio'],
                    'fecha_fin' => $ciclo['fecha_fin'],
                    'activo' => $ciclo['activo'],
                ]
            );
        }
    }
}
