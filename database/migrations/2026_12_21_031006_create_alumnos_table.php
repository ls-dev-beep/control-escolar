<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('curp', 18)->unique();
            $table->string('nia', 20)->unique();
            $table->enum('sexo', ['M', 'F', 'Otro'])->nullable();
            $table->enum('tipo_sangre', ['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'])->nullable();
            $table->text('alergias')->nullable();
            $table->text('direccion')->nullable();
            $table->string('municipio')->nullable();
            $table->string('estado')->nullable();
            $table->string('cp', 5)->nullable();
            $table->foreignId('tutor_id')->nullable()->constrained('tutores')->onDelete('set null');
            $table->boolean('activo')->default(true);
            $table->date('fecha_baja')->nullable();
            $table->text('motivo_baja')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
