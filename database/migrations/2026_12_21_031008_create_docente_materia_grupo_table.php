<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docente_materia_grupo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docente_id')->constrained('docentes');
            $table->foreignId('materia_id')->constrained('materias');
            $table->foreignId('grupo_id')->constrained('grupos');
            $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares');
            $table->timestamps();
            $table->unique(['docente_id', 'materia_id', 'grupo_id', 'ciclo_escolar_id'], 'uniq_dmg_ciclo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docente_materia_grupo');
    }
};
