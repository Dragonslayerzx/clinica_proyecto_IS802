<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpedientesMedicosTable extends Migration
{
    public function up()
    {
        Schema::create('expedientes_medicos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paciente_id')->unique();
            $table->string('presion_arterial')->nullable();
            $table->string('tipo_sangre')->nullable();
            $table->decimal('peso', 5, 2)->nullable();      // en kg
            $table->decimal('altura', 5, 2)->nullable();    // en cm
            $table->json('alergias')->nullable();           // array JSON de alergias
            $table->json('condiciones_medicas')->nullable(); // array JSON de condiciones médicas
            $table->timestamps();

            $table->foreign('paciente_id')->references('id')->on('pacientes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('expedientes_medicos');
    }
}
