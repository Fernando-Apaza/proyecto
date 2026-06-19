<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// He creado una nueva clase Middleware para comprobar si es admin o no el usuario
// Así puedo controlar a que vistas tiene acceso permitido un usuario
class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->tipo_usuario !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
