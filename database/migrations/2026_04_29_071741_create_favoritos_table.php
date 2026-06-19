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
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();

            // Relación con los usuarios
             $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Relación con los animales
            $table->foreignId('animal_id')->constrained('animals')->onDelete('cascade');

            // Para evitar duplicados y que un usuario no pueda repetir favorito
            $table->unique(['user_id', 'animal_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
