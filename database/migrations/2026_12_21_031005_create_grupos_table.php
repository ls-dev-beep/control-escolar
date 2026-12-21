<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grado_id')->constrained('grados');
            $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares');
            $table->string('nombre_grupo');
            $table->integer('capacidad')->default(40);
            $table->foreignId('tutor_docente_id')->nullable()->constrained('docentes');
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->unique(['grado_id', 'ciclo_escolar_id', 'nombre_grupo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
