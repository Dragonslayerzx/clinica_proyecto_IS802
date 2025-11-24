<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->date('fecha');
            $table->time('hora');
            $table->time('hora_fin');  // Nuevo campo para la hora de fin
            $table->enum('estado', ['pendiente', 'en_curso', 'finalizada', 'cancelada'])
                ->default('pendiente');
            $table->timestamps();
            //$table->unique(['doctor_id', 'fecha', 'hora'], 'cita_unica_doctor_fecha_hora');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};

