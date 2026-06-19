<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'raza',
        'fecha_nacimiento',
        'sexo',
        'tamano',
        'estado',
        'descripcion'
    ];

    // Función para calcular la edad de cada animal
    public function getAgeAttribute() {
        // Calculamos la edad usando la clase Carbon muy útil en laravel
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    // Función para relacionar las tablas de animales con favoritos e imagenes
    public function favoritos() {
        return $this->belongsToMany(User::class, 'favoritos');
    }

    public function imagenes() {
        return $this->hasMany(AnimalImagen::class);
    }


}

