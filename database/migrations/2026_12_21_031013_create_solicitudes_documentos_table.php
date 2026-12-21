<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos');
            $table->string('tipo_documento');
            $table->string('estado')->default('pendiente');
            $table->foreignId('solicitado_por_id')->constrained('users');
            $table->foreignId('entregado_por_id')->nullable()->constrained('users');
            $table->date('fecha_solicitud');
            $table->date('fecha_entrega')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_documentos');
    }
};
