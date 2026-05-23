<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * MIDDLEWARE DE ROLES
 * Filtra el acceso según el rol del usuario autenticado (admin, doctor, paciente).
 * Ejemplo de uso en rutas: ->middleware(['auth', 'role:admin'])
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect('/login');
        }

        // Si el rol del usuario no está en la lista permitida, denegar acceso (403)
        if (! in_array(auth()->user()->role, $roles)) {
            abort(403, 'No tienes permisos para acceder.');
        }

        return $next($request);
    }
}
