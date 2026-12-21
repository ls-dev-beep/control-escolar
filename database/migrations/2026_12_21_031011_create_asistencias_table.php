<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos');
            $table->foreignId('grupo_id')->constrained('grupos');
            $table->date('fecha');
            $table->enum('estado', ['presente', 'ausente']);
            $table->boolean('justificada')->default(false);
            $table->text('motivo')->nullable();
            $table->foreignId('registrado_por_id')->constrained('users');
            $table->foreignId('justificado_por_id')->nullable()->constrained('users');
            $table->foreignId('validado_por_id')->nullable()->constrained('users');
            $table->timestamps();
            $table->unique(['alumno_id', 'grupo_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
