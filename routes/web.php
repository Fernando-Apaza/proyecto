<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

// Ruta inicial del proyecto, redirige a (bienvenido)
Route::get('/', [ProfileController::class, 'home'])->name('/');

// Ruta que devuelve la página de bienvenido 
Route::get('/bienvenido', function () {
    return view('bienvenido');
})->middleware(['auth', 'verified'])->name('bienvenido');

// middleware (auth -> que estén logueados) (verified -> que su email este verificado [Por ahora no está implementado])
Route::get('/animales', [AnimalController::class, 'index'])->middleware(['auth', 'verified'])->name('animales');

Route::get('/detalles/{id}', [AnimalController::class, 'detallesAnimal'])->middleware(['auth', 'verified'])->name('detalles');

// Cambiar las rutas con parámetros a post y modificar los enlaces para convertilos a botones y colocarlos dentro de un form 
Route::get('/anadir_fav/{animal_id}', [ProfileController::class, 'anadir_fav'])->middleware(['auth', 'verified'])->name('anadir_fav');

// Ruta para la página de favoritos
Route::get('/favoritos', [ProfileController::class, 'favoritos'])->middleware(['auth', 'verified'])->name('favoritos');

// Ruta para la página de solicitud de adopción
Route::get('/solicitud/{animal_id}', [ProfileController::class, 'mostrarSolicitud'])->middleware(['auth', 'verified'])->name('solicitud');
Route::post('/solicitud/{animal_id}', [ProfileController::class, 'generarSolicitud'])->middleware(['auth', 'verified'])->name('solicitud_post');

// Ruta para eliminar solicitudes
Route::get('/eliminar_solicitud/{id}', [SolicitudController::class, 'eliminarSolicitud'])->middleware(['auth', 'verified'])->name('eliminar_solicitud');

// Ruta para listar solicitudes de cada usuario
Route::get('/lista_solicitudes', [ProfileController::class, 'lista_solicitudes'])->middleware(['auth', 'verified'])->name('lista_solicitudes');

// Ruta para el perfil del usuario
Route::get('/perfil', [ProfileController::class, 'perfil'])->middleware(['auth', 'verified'])->name('perfil');

// Ruta para eliminar el usuario
//Route::get('/eliminar_perfil', [ProfileController::class, 'eliminar_perfil'])->middleware(['auth', 'verified']);
Route::delete('/eliminar_perfil', [ProfileController::class, 'destroy'])->middleware(['auth', 'verified'])->name('eliminar_perfil');

// Ruta para actualizar el perfil de usuario
Route::patch('/actualizar_perfil', [ProfileController::class, 'update'])->middleware(['auth', 'verified'])->name('actualizar_perfil');

// Rutas exclusivas del admin
Route::get('/solicitudes_admin', [SolicitudController::class, 'solicitudes_admin'])->middleware(['auth', 'verified', 'admin'])->name('solicitudes_admin');
Route::patch('/solicitudes/{solicitud}/aceptar', [SolicitudController::class, 'aceptar'])->middleware(['auth', 'verified', 'admin'])->name('aceptar_solicitud');
Route::patch('/solicitudes/{solicitud}/rechazar', [SolicitudController::class, 'rechazar'])->middleware(['auth', 'verified', 'admin'])->name('rechazar_solicitud');


// Por falta de tiempo no implementaré estas rutas
/*
Route::get('/actualizar_index/{animal_id}', [AnimalController::class, 'edit'])->middleware(['auth', 'verified', 'admin'])->name('actualizar_index');
Route::patch('/actualizar_animal/{animal}', [AnimalController::class, 'update'])->middleware(['auth', 'verified', 'admin'])->name('actualizar_animal');
*/
/*
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
*/

require __DIR__.'/auth.php';
