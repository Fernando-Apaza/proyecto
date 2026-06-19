<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            // Nuevos campos opcionales
            'telefono' => ['nullable', 'string', 'max:9', 'unique:'.User::class],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'codigo_postal' => ['nullable', 'string', 'max:5'],
        ],
        [
            'fecha_nacimiento.before_or_equal' => 'Es obligatorio ser mayor de edad.'
        ]
    );

        try {
            $user = User::create([
                'name' => $request->name,
                'apellidos' => $request->apellidos,
                'email' => $request->email,
                // Nuevos campos
                'telefono' => $request->telefono,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'codigo_postal' => $request->codigo_postal,
                'password' => Hash::make($request->password),
            ]);

            event(new Registered($user));

            Auth::login($user);

            return redirect(route('bienvenido'))
                ->with('success', 'Se ha registrado correctamente.');

        // Realizamos un try catch para manejar errores inesperados que no sean de validación de datos
        } catch (Throwable $e) {
            // En este caso utilizamos withInput() ya que esto permite que los datos del formulario
            // se mantengan en caso de error inesperado
            return back()->withInput()->with('error', 'Ha ocurrido un error inesperado. Por favor, inténtelo más tarde.');
            
        }
    }
}
