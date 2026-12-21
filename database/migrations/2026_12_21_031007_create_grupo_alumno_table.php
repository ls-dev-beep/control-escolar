<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupo_alumno', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_id')->constrained('grupos');
            $table->foreignId('alumno_id')->constrained('alumnos');
            $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares');
            $table->date('fecha_asignacion');
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->unique(['alumno_id', 'ciclo_escolar_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupo_alumno');
    }
};
