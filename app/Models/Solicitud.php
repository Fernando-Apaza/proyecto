<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    // Necesario porque si no laravel traduce el nombre de la tabla al inglés automáticamente como solicituds
    protected $table = 'solicitud_adopciones';
    protected $fillable = [
        'animal_id',
        'user_id',
        'nombre',
        'apellidos',
        'email',
        'descripcion',
        'estado',
        'telefono',
        'codigo_postal',
        
    ];

    // Funciones para relacionar las solicitudes con usuario y animal
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function animal() {
        return $this->belongsTo(Animal::class);
    }

}