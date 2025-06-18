<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SignInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\DasPosController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\PresentationController;

Route::middleware(['signin'])->group(function () {
    Route::get('/', [SignInController::class, 'index'])->name('signin.index');
    Route::post('/authenticate', [SignInController::class, 'authentication'])->name('authentication.process');
});

Route::middleware(['administrator'])->group(function () {
    Route::get('/administrator/dashboard', [DashboardController::class, 'index'])->name('administrator.dashboard.index');
    Route::get('/administrator/pos', [DasPosController::class, 'index'])->name('administrator.daspos.index');
    Route::get('/administrator/error-404', [ErrorController::class, 'administrator'])->name('administrator.error');

    // Rutas para la gestión de categorías
    Route::get('/administrator/categories', [CategoryController::class, 'index'])->name('administrator.category.index');
    Route::get('/administrator/show-category/{id}', [CategoryController::class, 'show'])->name('administrator.category.show');
    Route::get('/administrator/edit-category/{id}', [CategoryController::class, 'edit'])->name('administrator.category.edit');
    Route::post('/administrator/update-category/{id}', [CategoryController::class, 'update'])->name('administrator.category.update');
    Route::get('/administrator/create-category', [CategoryController::class, 'create'])->name('administrator.category.create');
    Route::post('/administrator/store-category', [CategoryController::class, 'store'])->name('administrator.category.store');
    Route::get('/administrator/delete-category/{id}', [CategoryController::class, 'destroy'])->name('administrator.category.delete');
    Route::get('/administrator/status-category/{id}', [CategoryController::class, 'status'])->name('administrator.category.status');

    // Rutas para la gestión de productos
    Route::get('/administrator/products', [ProductController::class, 'index'])->name('product.index');

    // Rutas para la gestión de marcas
    Route::get('/administrator/brands', [BrandController::class, 'index'])->name('administrator.brand.index');
    Route::get('/administrator/create-brand', [BrandController::class, 'create'])->name('administrator.brand.create');
    Route::post('/administrator/store-brand', [BrandController::class, 'store'])->name('administrator.brand.store');
    Route::get('/administrator/edit-brand/{id}', [BrandController::class, 'edit'])->name('administrator.brand.edit');
    Route::post('/administrator/update-brand/{id}', [BrandController::class, 'update'])->name('administrator.brand.update');
    Route::get('/administrator/delete-brand/{id}', [BrandController::class, 'destroy'])->name('administrator.brand.delete');
    Route::get('/administrator/status-brand/{id}', [BrandController::class, 'status'])->name('administrator.brand.status');
    Route::get('/administrator/show-brand/{id}', [BrandController::class, 'show'])->name('administrator.brand.show');

    // Rutas para la gestión de presentaciones
    Route::get('/administrator/presentations', [PresentationController::class, 'index'])->name('administrator.presentation.index');
    Route::get('/administrator/create-presentation', [PresentationController::class, 'create'])->name('administrator.presentation.create');
    Route::post('/administrator/store-presentation', [PresentationController::class, 'store'])->name('administrator.presentation.store');
    Route::get('/administrator/edit-presentation/{id}', [PresentationController::class, 'edit'])->name('administrator.presentation.edit');
    Route::post('/administrator/update-presentation/{id}', [PresentationController::class, 'update'])->name('administrator.presentation.update');
    Route::get('/administrator/delete-presentation/{id}', [PresentationController::class, 'destroy'])->name('administrator.presentation.delete');
    Route::get('/administrator/show-presentation/{id}', [PresentationController::class, 'show'])->name('administrator.presentation.show');
    Route::get('/administrator/status-presentation/{id}', [PresentationController::class, 'status'])->name('administrator.presentation.status');

    // Rutas para la gestion de productos
    Route::get('/administrator/products', [ProductController::class, 'index'])->name('administrator.product.index');
    Route::get('/administrator/create-product', [ProductController::class, 'create'])->name('administrator.product.create');
    Route::post('/administrator/store-product', [ProductController::class, 'store'])->name('administrator.product.store');
    Route::get('/administrator/edit-product/{id}', [ProductController::class, 'edit'])->name('administrator.product.edit');
    Route::post('/administrator/update-product/{id}', [ProductController::class, 'update'])->name('administrator.product.update');
    Route::get('/administrator/delete-product/{id}', [ProductController::class, 'destroy'])->name('administrator.product.delete');
    Route::get('/administrator/show-product/{id}', [ProductController::class, 'show'])->name('administrator.product.show');
    Route::get('/administrator/status-product/{id}', [ProductController::class, 'status'])->name('administrator.product.status');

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
