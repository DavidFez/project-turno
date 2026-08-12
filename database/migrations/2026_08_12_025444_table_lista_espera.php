<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lista_espera', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bloque_horario_id')->constrained('bloques_horarios')->cascadeOnDelete();
            $table->date('fecha_solicitada');
            $table->enum('estado', ['esperando', 'asignado', 'expirado', 'cancelado'])->default('esperando');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lista_espera');
    }
};
