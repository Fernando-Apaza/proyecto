<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('solicitud_adopciones', function (Blueprint $table) {
            $table->id();

            // Relación con el animal
            $table->foreignId('animal_id')->constrained('animals')->cascadeOnDelete();

            // Relación con el usuario
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Estado de la solicitud
            $table->enum('estado', ['pendiente','aceptada','rechazada'])->default('pendiente');

            // Información necesario del usuario para adoptar
            $table->string('telefono');
            $table->string('codigo_postal');
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('email');
            $table->text('descripcion')->nullable();
            $table->unique(['animal_id', 'user_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_adopciones');
    }
};
