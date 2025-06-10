<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SignInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\DasPosController;
use App\Http\Controllers\CategoryController;

Route::middleware(['signin'])->group(function () {
    Route::get('/', [SignInController::class, 'index'])->name('signin.index');
    Route::post('/authenticate', [SignInController::class, 'authentication'])->name('authentication.process');
});

Route::middleware(['administrator'])->group(function () {
    Route::get('/administrator/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/administrator/pos', [DasPosController::class, 'index'])->name('daspos.index');
    Route::get('/administrator/error-404', [ErrorController::class, 'administrator'])->name('administrator.error');
    Route::get('/administrator/categories', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/administrator/show-category/{id}', [CategoryController::class, 'show'])->name('category.show');
    Route::get('/administrator/edit-category/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/administrator/update-category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::get('/administrator/create-category', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/administrator/store-category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/administrator/delete-category/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
    Route::get('/administrator/status-category/{id}', [CategoryController::class, 'status'])->name('category.status');
});

Route::middleware(['seller'])->group(function () {
    Route::get('/seller/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/seller/error-404', [ErrorController::class, 'seller'])->name('seller.error');
});

// Ruta de cerrar sesión
Route::get('/process/logout', [SignInController::class, 'logout'])->name('logout.process');

// Manejo de rutas mal escrito
Route::fallback(function () {
    if (Session::has('rol')) {
        $rol = Session::get('rol');
        if ($rol === 'Administrador') {
            return redirect()->route('administrator.error');
        } elseif ($rol === 'Vendedor') {
            return redirect()->route('seller.error');
        }
    } else {
        return redirect()->route('signin.index');
    }
});
