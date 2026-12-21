<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos');
            $table->foreignId('materia_id')->constrained('materias');
            $table->foreignId('grupo_id')->constrained('grupos');
            $table->foreignId('periodo_evaluacion_id')->constrained('periodos_evaluacion');
            $table->decimal('valor', 4, 2);
            $table->text('observaciones')->nullable();
            $table->foreignId('registrado_por_id')->constrained('users');
            $table->foreignId('actualizado_por_id')->nullable()->constrained('users');
            $table->timestamps();
            $table->unique(['alumno_id', 'materia_id', 'periodo_evaluacion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
