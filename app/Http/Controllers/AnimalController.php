<?php

namespace App\Http\Controllers;

use App\Models\Animal;

// Controlador de animal
class AnimalController extends Controller {
    
    // Función para realizar una consulta de todos los animales de la BD
    public function index() {

        // Guardamos en la variable
        $animals = Animal::paginate(9);
        $tipo_usuario = auth()->user()->tipo_usuario;

        // Devolvemos la vista con los datos necesarios
        return view('animales', compact('animals', 'tipo_usuario'));
    }

    // Función para consultar los datos de un animal según id
    public function detallesAnimal($id) {

        // Guardamos en la variable, utilizamos findOrFail para que en caso de que no exista el id devuelva error 404
        $animal = Animal::with('imagenes')->findOrFail($id);
        $imagenes = $animal->imagenes;
        
        // Devolvemos la vista con los datos 
        return view('detalles', compact('animal', 'imagenes'));
    }

    // Función que muestra el formulario para actualizar un animal
    public function edit(Animal $animal)
    {
        return view('animal_update', compact('animal'));
    }

    // Función para actualizar el animal
    public function update(Request $request, Animal $animal) {
        // Validamos los datos del animal
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'especie' => ['required', 'string', 'max:255'],
            'raza' => ['nullable', 'string', 'max:255'],
            'edad' => ['nullable', 'integer', 'min:0'],
            'descripcion' => ['nullable', 'string'],
            'estado' => ['required', 'in:disponible,adoptado'],
        ]);

        // Actualizamos los datos
        $animal->update([
            'nombre' => $request->nombre,
            'especie' => $request->especie,
            'raza' => $request->raza,
            'edad' => $request->edad,
            'descripcion' => $request->descripcion,
            'estado' => $request->estado,
        ]);

        return redirect()
            ->route('animales')
            ->with('success', 'Animal actualizado correctamente.');

       
}

}
