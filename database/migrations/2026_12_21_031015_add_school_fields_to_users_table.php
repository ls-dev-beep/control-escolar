<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('rol')->default('alumno')->after('password');
            $table->string('telefono')->nullable()->after('rol');
            $table->date('fecha_nacimiento')->nullable()->after('telefono');
            $table->string('genero')->nullable()->after('fecha_nacimiento');
            $table->string('foto')->nullable()->after('genero');
            $table->boolean('activo')->default(true)->after('foto');
            $table->string('two_factor_secret')->nullable()->after('activo');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('password_changed_at')->nullable()->after('two_factor_recovery_codes');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'rol', 'telefono', 'fecha_nacimiento', 'genero', 'foto',
                'activo', 'two_factor_secret', 'two_factor_recovery_codes', 'password_changed_at'
            ]);
        });
    }
};
