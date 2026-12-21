<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Persona de contacto del alumno (paso 3 del wizard de inscripción).
     * Obligatorio: nombre, teléfono y correo.
     */
    public function up(): void
    {
        Schema::create('contactos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            $table->string('nombre', 120);
            $table->string('telefono', 10);
            $table->string('email');
            $table->string('parentesco', 40)->nullable();

            // Domicilio de la persona de contacto (opcional)
            $table->string('calle')->nullable();
            $table->string('colonia')->nullable();
            $table->string('poblacion')->nullable();
            $table->string('cp', 5)->nullable();
            $table->string('pais', 100)->default('México');
            $table->string('estado')->nullable();
            $table->string('municipio')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
