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
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            // Datos principales del animal
            $table->string('nombre');
            $table->string('raza');

            // Para la edad mejor guardar la fecha de nacimiento
            $table->date('fecha_nacimiento');

            $table->enum('sexo', [
                'macho',
                'hembra'
            ]);

            $table->enum('tamano', [
                'pequeño',
                'mediano',
                'grande'
            ]);

            $table->enum('estado', [
                'disponible',
                'reservado',
                'adoptado'
            ])->default('disponible');

            $table->text('descripcion')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
