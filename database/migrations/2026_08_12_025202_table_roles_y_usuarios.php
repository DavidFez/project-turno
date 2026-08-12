<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear la tabla de roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // 'admin', 'colaborador'
            $table->string('nombre_visible');   // 'Administrador', 'Colaborador'
            $table->timestamps();
        });

        // 2. Agregar 'rol_id' y 'cargo' a la tabla 'users'
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('rol_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('roles')
                  ->nullOnDelete();

            $table->string('cargo')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol_id']);
            $table->dropColumn(['rol_id', 'cargo']);
        });

        Schema::dropIfExists('roles');
    }
};
