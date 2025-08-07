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
                Carbon::setlocale('es');

        Blade::if('permiso', function ($permiso) {
        $usuario = Session::get('usu');
        return $usuario->hasPermiso($permiso);
    });
    }
}
