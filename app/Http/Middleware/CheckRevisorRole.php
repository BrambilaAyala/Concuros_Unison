<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckRevisorRole
{
    /**
     * Verifica que el usuario autenticado en el guard revisor posea alguno de los roles permitidos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        $user = Auth::guard('revisor')->user();

        if (!$user) {
            return redirect()->route('admin');
        }

        // El Administrador tiene acceso completo a todas las secciones del sistema
        if ($user->esAdministrador()) {
            return $next($request);
        }

        foreach ($roles as $role) {
            if (strcasecmp($role, 'Revisor') === 0 && $user->esRevisor()) {
                return $next($request);
            }
            if (strcasecmp($role, 'Credencializacion') === 0 && $user->esCredencializacion()) {
                return $next($request);
            }
        }

        // Si un usuario de Credencialización intenta entrar al dashboard raíz, redirigirlo a su vista permitida
        if ($user->esCredencializacion() && $request->routeIs('revisores.index')) {
            return redirect()->route('revisores.lista-inscritos');
        }

        abort(403, 'Acceso Denegado: Tu nivel de acceso (' . $user->etiquetaRol() . ') no tiene permiso para ingresar a esta sección.');
    }
}
