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
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\KardexController;

Route::middleware(['signin'])->group(function () {
    Route::get('/', [SignInController::class, 'index'])->name('signin.index');
    Route::post('/authenticate', [SignInController::class, 'authentication'])->name('authentication.process');
});

Route::middleware(['administrator'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/pos', [DasPosController::class, 'index'])->name('daspos.index');
    Route::get('/error-404', [ErrorController::class, 'administrator'])->name('error');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    // Rutas para la gestión de categorías
    Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/show-category/{id}', [CategoryController::class, 'show'])->name('category.show');
    Route::get('/edit-category/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/update-category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::get('/create-category', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/store-category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/delete-category/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
    Route::get('/status-category/{id}', [CategoryController::class, 'status'])->name('category.status');

    // Rutas para la gestión de productos
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');

    // Rutas para la gestión de marcas
    Route::get('/brands', [BrandController::class, 'index'])->name('brand.index');
    Route::get('/create-brand', [BrandController::class, 'create'])->name('brand.create');
    Route::post('/store-brand', [BrandController::class, 'store'])->name('brand.store');
    Route::get('/edit-brand/{id}', [BrandController::class, 'edit'])->name('brand.edit');
    Route::post('/update-brand/{id}', [BrandController::class, 'update'])->name('brand.update');
    Route::get('/delete-brand/{id}', [BrandController::class, 'destroy'])->name('brand.delete');
    Route::get('/status-brand/{id}', [BrandController::class, 'status'])->name('brand.status');
    Route::get('/show-brand/{id}', [BrandController::class, 'show'])->name('brand.show');

    // Rutas para la gestión de presentaciones
    Route::get('/presentations', [PresentationController::class, 'index'])->name('presentation.index');
    Route::get('/create-presentation', [PresentationController::class, 'create'])->name('presentation.create');
    Route::post('/store-presentation', [PresentationController::class, 'store'])->name('presentation.store');
    Route::get('/edit-presentation/{id}', [PresentationController::class, 'edit'])->name('presentation.edit');
    Route::post('/update-presentation/{id}', [PresentationController::class, 'update'])->name('presentation.update');
    Route::get('/delete-presentation/{id}', [PresentationController::class, 'destroy'])->name('presentation.delete');
    Route::get('/show-presentation/{id}', [PresentationController::class, 'show'])->name('presentation.show');
    Route::get('/status-presentation/{id}', [PresentationController::class, 'status'])->name('presentation.status');

    // Rutas para la gestion de productos
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::get('/create-product', [ProductController::class, 'create'])->name('product.create');
    Route::post('/store-product', [ProductController::class, 'store'])->name('product.store');
    Route::get('/edit-product/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/update-product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/delete-product/{id}', [ProductController::class, 'destroy'])->name('product.delete');
    Route::get('/show-product/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/status-product/{id}', [ProductController::class, 'status'])->name('product.status');

    // Rutas para la gestion de proveedores
    Route::get('/providers', [ProviderController::class, 'index'])->name('provider.index');
    Route::get('/create-natural-provider', [ProviderController::class, 'create_natural'])->name('provider.natural.create');
    Route::get('/create-legal-provider', [ProviderController::class, 'create_legal'])->name('provider.legal.create');
    Route::post('/store-natural-provider', [ProviderController::class, 'store_natural'])->name('provider.natural.store');
    Route::post('/store-legal-provider', [ProviderController::class, 'store_legal'])->name('provider.legal.store');
    Route::get('/edit-natural-provider/{id}', [ProviderController::class, 'edit_natural'])->name('provider.natural.edit');
    Route::get('/edit-legal-provider/{id}', [ProviderController::class, 'edit_legal'])->name('provider.legal.edit');
    Route::post('/update-natural-provider/{id}', [ProviderController::class, 'update_natural'])->name('provider.natural.update');
    Route::post('/update-legal-provider/{id}', [ProviderController::class, 'update_legal'])->name('provider.legal.update');
    Route::get('/delete-provider/{id}', [ProviderController::class, 'destroy'])->name('provider.delete');
    Route::get('/show-provider/{id}', [ProviderController::class, 'show'])->name('provider.show');
    Route::get('/status-provider/{id}', [ProviderController::class, 'status'])->name('provider.status');


    // Rutas para la gestion de clientes
    Route::get('/customers', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('/create-natural-customer', [CustomerController::class, 'create_natural'])->name('customer.natural.create');
    Route::get('/create-legal-customer', [CustomerController::class, 'create_legal'])->name('customer.legal.create');
    Route::post('/store-natural-customer', [CustomerController::class, 'store_natural'])->name('customer.natural.store');
    Route::post('/store-legal-customer', [CustomerController::class, 'store_legal'])->name('customer.legal.store');
    Route::get('/edit-natural-customer/{id}', [CustomerController::class, 'edit_natural'])->name('customer.natural.edit');
    Route::get('/edit-legal-customer/{id}', [CustomerController::class, 'edit_legal'])->name('customer.legal.edit');
    Route::post('/update-natural-customer/{id}', [CustomerController::class, 'update_natural'])->name('customer.natural.update');
    Route::post('/update-legal-customer/{id}', [CustomerController::class, 'update_legal'])->name('customer.legal.update');
    Route::get('/delete-customer/{id}', [CustomerController::class, 'destroy'])->name('customer.delete');
    Route::get('/show-customer/{id}', [CustomerController::class, 'show'])->name('customer.show');
    Route::get('/status-customer/{id}', [CustomerController::class, 'status'])->name('customer.status');


    
    // Rutas para la gestion de empleados
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employee.index');
    Route::get('/create-natural-employee', [EmployeeController::class, 'create'])->name('employee.create');
    Route::post('/store-natural-employee', [EmployeeController::class, 'store'])->name('employee.store');
    Route::get('/edit-natural-employee/{id}', [EmployeeController::class, 'edit'])->name('employee.edit');
    Route::post('/update-natural-employee/{id}', [EmployeeController::class, 'update'])->name('employee.update');
    Route::get('/delete-employee/{id}', [EmployeeController::class, 'destroy'])->name('employee.delete');
    Route::get('/show-employee/{id}', [EmployeeController::class, 'show'])->name('employee.show');
    Route::get('/status-employee/{id}', [EmployeeController::class, 'status'])->name('employee.status');

        // Rutas para la gestion de orden de compra
    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase.order.index');
    Route::get('/create-purchase-order', [PurchaseOrderController::class, 'create'])->name('purchase.order.create');
    Route::post('/store-purchase-order', [PurchaseOrderController::class, 'store'])->name('purchase.order.store');
    Route::get('/edit-purchase-order/{id}', [PurchaseOrderController::class, 'edit'])->name('purchase.order.edit');
    Route::post('/update-purchase-order/{id}', [PurchaseOrderController::class, 'update'])->name('purchase.order.update');
    Route::get('/delete-purchase-order/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase.order.delete');
    Route::get('/show-purchase-order/{id}', [PurchaseOrderController::class, 'show'])->name('purchase.order.show');


    // Rutas para la gestion de compra
    Route::get('/purchase', [PurchaseController::class, 'index'])->name('purchase.index');
    Route::get('/create-purchase', [PurchaseController::class, 'create'])->name('purchase.create');
    Route::post('/store-purchase', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/edit-purchase/{id}', [PurchaseController::class, 'edit'])->name('purchase.edit');
    Route::post('/update-purchase/{id}', [PurchaseController::class, 'update'])->name('purchase.update');
    Route::get('/delete-purchase/{id}', [PurchaseController::class, 'destroy'])->name('purchase.delete');
    Route::get('/show-purchase/{id}', [PurchaseController::class, 'show'])->name('purchase.show');

    // Rutas para la gestion de venta
    Route::get('/sale', [SaleController::class, 'index'])->name('sale.index');
    Route::get('/create-sale', [SaleController::class, 'create'])->name('sale.create');
    Route::post('/store-sale', [SaleController::class, 'store'])->name('sale.store');
    Route::get('/edit-sale/{id}', [SaleController::class, 'edit'])->name('sale.edit');
    Route::post('/update-sale/{id}', [SaleController::class, 'update'])->name('sale.update');
    Route::get('/delete-sale/{id}', [SaleController::class, 'destroy'])->name('sale.delete');
    Route::get('/show-sale/{id}', [SaleController::class, 'show'])->name('sale.show');
    Route::get('/sale/{id}/receipt-pdf', [SaleController::class, 'receiptPdf'])->name('sale.receipt');

    // Rutas para la gestion de kardex
    Route::get('/kardex', [KardexController::class, 'index'])->name('kardex.index');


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
            return redirect()->route('error');
        } elseif ($rol === 'Vendedor') {
            return redirect()->route('seller.error');
        }
    } else {
        return redirect()->route('signin.index');
    }
});
