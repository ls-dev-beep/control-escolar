<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            // Datos generales (paso 1 del wizard de inscripción)
            $table->string('nacionalidad', 60)->default('México')->after('nia');
            $table->string('pais_nacimiento', 100)->default('México')->after('nacionalidad');
            $table->string('estado_nacimiento')->nullable()->after('pais_nacimiento');
            $table->string('municipio_nacimiento')->nullable()->after('estado_nacimiento');
            $table->string('correo_personal')->nullable()->after('municipio_nacimiento');
            $table->string('nombre_padre_tutor', 120)->nullable()->after('correo_personal');
            $table->string('imss', 11)->nullable()->after('nombre_padre_tutor');
            $table->boolean('grupo_indigena')->default(false)->after('imss');
            $table->boolean('habla_dialecto')->default(false)->after('grupo_indigena');
            $table->boolean('madre_soltera')->default(false)->after('habla_dialecto');

            // Domicilio (paso 2)
            $table->string('pais', 100)->default('México')->after('direccion');
            $table->string('colonia')->nullable()->after('pais');
            $table->string('poblacion')->nullable()->after('colonia');
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropColumn([
                'nacionalidad', 'pais_nacimiento', 'estado_nacimiento',
                'municipio_nacimiento', 'correo_personal', 'nombre_padre_tutor',
                'imss', 'grupo_indigena', 'habla_dialecto', 'madre_soltera',
                'pais', 'colonia', 'poblacion',
            ]);
        });
    }
};
