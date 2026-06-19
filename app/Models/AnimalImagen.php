<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AnimalImagen extends Model {
    protected $table = 'animal_imagenes';
    
    // Función para relacionar la tabla imagen con animales
    public function animal() {
        return $this->belongsTo(Animal::class);
    }
}