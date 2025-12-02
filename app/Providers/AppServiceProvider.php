<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    Carbon::setLocale('es');

    Blade::if('permiso', function ($permisos) {
        $usuario = Session::get('usu');

        if (!$usuario) {
            return false;
        }

        // Si es un array, recorrer todos los permisos
        if (is_array($permisos)) {
            foreach ($permisos as $permiso) {
                if ($usuario->hasPermiso($permiso)) {
                    return true; // basta con que tenga uno
                }
            }
            return false;
        }

        // Si es un string, validar directamente
        return $usuario->hasPermiso($permisos);
    });
}

}
