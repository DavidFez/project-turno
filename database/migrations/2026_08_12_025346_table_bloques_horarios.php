<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bloques_horarios', function (Blueprint $table) {
            $table->id();
            $table->time('hora_inicio');              // Ej: 13:00:00
            $table->time('hora_fin');                 // Ej: 13:30:00
            $table->integer('limite_capacidad');      // Cantidad máxima de cupos por franja
            $table->boolean('esta_publicado')->default(true); // Publicado por Admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bloques_horarios');
    }
};
