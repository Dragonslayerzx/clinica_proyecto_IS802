<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('dni', 20)->unique();
            $table->date('fecha_nacimiento');
            $table->enum('sexo', ['masculino', 'femenino', 'otro'])->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('telefono_emergencia', 20)->nullable();
            $table->string('contacto_emergencia')->nullable();
            $table->text('direccion')->nullable();
            $table->timestamps();
            $table->engine = 'InnoDB'; // Establece el motor de la tabla a InnoDB
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
