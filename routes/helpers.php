<?php
use Illuminate\Support\Facades\Route;

if (!function_exists('rutaConPermiso')) {
    function rutaConPermiso($permiso, $uri, $action, $name, $method = 'get')
    {
        Route::middleware(["permiso:$permiso"])->group(function () use ($uri, $action, $name, $method) {
            Route::$method($uri, $action)->name($name);
        });
    }
}