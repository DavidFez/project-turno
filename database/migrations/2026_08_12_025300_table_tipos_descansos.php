<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_descanso', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: Siesta, Sueño Profundo, Sueño Leve, Relax
            $table->string('descripcion')->nullable();
            $table->boolean('esta_activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_descanso');
    }
};
