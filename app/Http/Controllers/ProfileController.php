<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\Solicitud;
use App\Models\Animal;
use App\Models\User;
use Throwable;
use Illuminate\Validation\Rule;

use function Laravel\Prompts\alert;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
   public function update(Request $request): RedirectResponse
{
    $validated = $request->validateWithBag('userUpdate', [
        'name' => ['required', 'string', 'max:255'],
        'apellidos' => ['required', 'string', 'max:255'],
        'telefono' => [
            'nullable',
            'string',
            'max:9',
            Rule::unique('users', 'telefono')->ignore($request->user()->id),
        ],
        'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
        'codigo_postal' => ['nullable', 'string', 'max:5'],
    ],
    [
        'fecha_nacimiento.before_or_equal' => 'Es obligatorio ser mayor de edad.'
    ]
    );

    $user = $request->user();

    $user->fill($validated);

    $user->save();

    return Redirect::route('perfil')
        ->with('success', 'Se ha actualizado el perfil correctamente.');
}

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // validateWithBag guarda los errores con un sobrenombre para no mezclar mismos errores con varios formularios
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password', 'confirmed'],
        ], 
        [
            'password.current_password' => 'La contraseña es incorrecta.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]
        
        );

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/login')->with('success', 'Cuenta eliminada correctamente.');
    }

    /**
     * Añadir un animal favorito al usuario
     */
    public function anadir_fav($animal_id) {

        // Obtenemos el id del usuario
        $user_id = Auth::user()->id;

        // Comprobamos si existe el favorito seleccionado por dicho usuario
        $favorito = DB::table('favoritos')
            ->where('user_id', $user_id)
            ->where('animal_id', $animal_id)
            ->first();

        if ($favorito) {
            // Si ya existe lo eliminamos
            DB::table('favoritos')
                ->where('user_id', $user_id)
                ->where('animal_id', $animal_id)
                ->delete();
        } else {
            // Si no existe lo creamos
            DB::table('favoritos')->insert([
                'user_id' => $user_id,
                'animal_id' => $animal_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back();
    }

    /**
     * Listar todos los favoritos del usuario
     */
    public function favoritos() {
        // Obtenemos el usuario
        $user = Auth::user();
        // Obtenemos los favoritos del usuario, para ello hemos tenido que relacionar ambar tablas con el hadMany y belongToMany
        $favoritos = $user->favoritos;

        // Obtenemos los id de los favoritos y lo pasamos a array
        $favoritosIds = DB::table('favoritos')->where('user_id', $user->id)->pluck('animal_id')->toArray();

        // Devolvemos la vista junto a los datos necesarios
        return view('favoritos', compact('favoritos', 'favoritosIds'));
    }

    /**
     * Función que muestra el perfil del usuario
     */
    public function perfil() {
        $user = Auth::user();

        return view('perfil', ['user'=>$user]);
    }

    /**
     * Función que muestra la página principal según el estado del login del usuario
     */
    public function home() {

        return view('bienvenido');

    }

    /**
     * Función que muestra el formulario de solicitud de adopción
     */
    public function mostrarSolicitud($animal_id) {
        $user = Auth::user();

        return view('solicitud', ['user'=>$user, 'animal_id'=>$animal_id]);
    }

    /**
     * Función que muestra el formulario de solicitud de adopción
     */

    
     public function generarSolicitud(Request $request, $animal_id): RedirectResponse
    {
        Animal::findOrFail($animal_id);

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            // Nuevos campos opcionales
            'telefono' => ['required', 'string', 'max:9'],
            'codigo_postal' => ['required', 'string', 'max:5'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        try {

            $exists = Solicitud::where('animal_id', $animal_id)
                                ->where('user_id', Auth::id())
                                ->exists();

            if ($exists) {
                return back()->with('error', 'Ya has enviado una solicitud para este animal.');
            }

            $solicitud = Solicitud::create([
                'animal_id' => $animal_id,
                'user_id' => Auth::id(),
                'nombre' => $request->nombre,
                'apellidos' => $request->apellidos,
                'email' => $request->email,
                // Nuevos campos
                'telefono' => $request->telefono,
                'codigo_postal' => $request->codigo_postal,
                'descripcion' => ($request->descripcion === "") ? null : $request->descripcion,
                'estado' => 'pendiente',
            ]);

            return redirect(route('animales'))
                ->with('success', 'Solicitud de adopción enviada correctamente.');

        // Realizamos un try catch para manejar errores inesperados que no sean de validación de datos
        } catch (Throwable $e) {
            dd($e->getMessage());
            // En este caso utilizamos withInput() ya que esto permite que los datos del formulario
            // se mantengan en caso de error inesperado
            return back()->withInput()->with('error', 'Ha ocurrido un error inesperado. Por favor, inténtelo más tarde.');
        }
    }

    public function obtenerSolicitudes() {
        $solicitudes = Auth::user()->solicitudes()->with('animal')->get();

        return view('solicitudes', compact('solicitudes'));
    }

    // Función para mostrar la lista de solicitudes del usuario 
    public function lista_solicitudes() {
        $solicitudes = Auth::user()->solicitudes()->with('animal')->get();
        $solicitudes_admin = Solicitud::all();

        $tipo_usuario = Auth::user()->tipo_usuario;

        if($tipo_usuario == 'admin') {
            return view('solicitudes_admin', compact('solicitudes_admin'));
        }
        else {
            return view('lista_solicitudes', compact('solicitudes'));
        }
        
    }

}
