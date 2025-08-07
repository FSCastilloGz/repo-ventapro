<?php
use Illuminate\Support\Facades\Route;

if (!function_exists('rutaConPermiso')) {
    function rutaConPermiso($permiso, $uri, $action, $name)
    {
        Route::middleware(["permiso:$permiso"])->group(function () use ($uri, $action, $name) {
            Route::get($uri, $action)->name($name);
        });
    }
}