<?php

namespace Database\Seeders;

use App\Models\CicloEscolar;
use App\Models\Docente;
use App\Models\Grado;
use App\Models\Grupo;
use Illuminate\Database\Seeder;

class GruposSeeder extends Seeder
{
    public function run(): void
    {
        $ciclo = CicloEscolar::vigente() ?? CicloEscolar::orderByDesc('fecha_inicio')->first();

        if (! $ciclo) {
            return;
        }

        $docentes = Docente::where('activo', true)->get();

        $grupos = [
            ['grado_nombre' => '1°', 'grado_nivel' => 'Primaria', 'nombre_grupo' => 'A', 'capacidad' => 35],
            ['grado_nombre' => '1°', 'grado_nivel' => 'Primaria', 'nombre_grupo' => 'B', 'capacidad' => 35],
            ['grado_nombre' => '2°', 'grado_nivel' => 'Primaria', 'nombre_grupo' => 'A', 'capacidad' => 35],
            ['grado_nombre' => '6°', 'grado_nivel' => 'Primaria', 'nombre_grupo' => 'A', 'capacidad' => 40],
            ['grado_nombre' => '1°', 'grado_nivel' => 'Secundaria', 'nombre_grupo' => 'A', 'capacidad' => 40],
            ['grado_nombre' => '2°', 'grado_nivel' => 'Secundaria', 'nombre_grupo' => 'B', 'capacidad' => 40],
        ];

        foreach ($grupos as $datos) {
            $grado = Grado::where('nombre', $datos['grado_nombre'])
                ->where('nivel_educativo', $datos['grado_nivel'])
                ->first();

            if (! $grado) {
                continue;
            }

            $tutor = $docentes->random();

            Grupo::updateOrCreate(
                [
                    'grado_id' => $grado->id,
                    'ciclo_escolar_id' => $ciclo->id,
                    'nombre_grupo' => $datos['nombre_grupo'],
                ],
                [
                    'capacidad' => $datos['capacidad'],
                    'tutor_docente_id' => $tutor?->id,
                    'activo' => true,
                ]
            );
        }
    }
}
