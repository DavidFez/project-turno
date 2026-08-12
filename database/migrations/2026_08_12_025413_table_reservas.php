<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();

            // Llaves foráneas
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bloque_horario_id')->constrained('bloques_horarios')->cascadeOnDelete();
            $table->foreignId('tipo_descanso_id')->nullable()->constrained('tipos_descanso')->nullOnDelete();
            $table->foreignId('reasignado_por_usuario_id')->nullable()->constrained('users')->nullOnDelete();

            // Datos del turno
            $table->date('fecha_reserva');

            // Máquina de estados
            $table->enum('estado', [
                'pendiente',
                'en_curso',
                'completado',
                'cancelado',
                'no_asistio',
                'reasignado'
            ])->default('pendiente');

            // Marcas de tiempo y check-in
            $table->timestamp('hora_check_in')->nullable();
            $table->timestamp('hora_check_out')->nullable();
            $table->text('observaciones')->nullable();

            $table->timestamps();

            // Evitar reservas duplicadas para el mismo usuario en la misma franja y fecha
            $table->unique(['usuario_id', 'bloque_horario_id', 'fecha_reserva'], 'unica_reserva_usuario_bloque_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
