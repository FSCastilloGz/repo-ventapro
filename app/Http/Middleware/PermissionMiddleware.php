<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$permisosRequeridos): Response
    {
        $usuario = Session::get('usu');

        if ($usuario) {
            foreach ($permisosRequeridos as $permiso) {
                if ($usuario->hasPermiso($permiso)) {
                    return $next($request);
                }
            }
        }

        return redirect()->route('error')->with('notification', 'sin-permiso');
    }
}
