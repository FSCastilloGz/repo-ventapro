<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SignInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ErrorController;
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
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;


Route::middleware(['signin'])->group(function () {
    Route::get('/', [SignInController::class, 'index'])->name('signin.index');
    Route::post('/authenticate', [SignInController::class, 'authentication'])->name('authentication.process');
});

Route::middleware(['user'])->group(function () {
    //Ruta para el error
    Route::get('/error-404', [ErrorController::class, 'administrator'])->name('error');
    
    //Ruta para el panel principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // Rutas para el POS
    rutaConPermiso('ver_pos', '/pos', [PosController::class, 'index'], 'pos.index');
    Route::post('/store-pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/{id}/receipt-pdf', [PosController::class, 'receiptPdf'])->name('pos.receipt');

    // Rutas para el perfil
    rutaConPermiso('ver_perfil', '/account/overview', [ProfileController::class, 'index'], 'profile.index');
    Route::get('/account/setting', [ProfileController::class, 'setting'])->name('profile.setting');
    Route::post('/update-profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/update-profile-user/{id}', [ProfileController::class, 'updateuser'])->name('profileuser.update');
    Route::post('/update-profile-password/{id}', [ProfileController::class, 'updatepassword'])->name('profilepassword.update');


    // Rutas para la gestión de categorías
    rutaConPermiso('ver_categoria', '/categories', [CategoryController::class, 'index'], 'category.index');
    Route::get('/show-category/{id}', [CategoryController::class, 'show'])->name('category.show');
    Route::get('/edit-category/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/update-category/{id}', [CategoryController::class, 'update'])->name('category.update');
    // Route::get('/create-category', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/store-category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/delete-category/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
    Route::get('/status-category/{id}', [CategoryController::class, 'status'])->name('category.status');
    rutaConPermiso('crear_categoria', '/create-category', [CategoryController::class, 'create'], 'category.create');
    // rutaConPermiso('Editar Categoría', '/edit-category/{id}', [CategoryController::class, 'edit'], 'category.edit');


    // Rutas para la gestión de marcas
    rutaConPermiso('ver_marca', '/brands', [BrandController::class, 'index'], 'brand.index');
    Route::get('/create-brand', [BrandController::class, 'create'])->name('brand.create');
    Route::post('/store-brand', [BrandController::class, 'store'])->name('brand.store');
    Route::get('/edit-brand/{id}', [BrandController::class, 'edit'])->name('brand.edit');
    Route::post('/update-brand/{id}', [BrandController::class, 'update'])->name('brand.update');
    Route::get('/delete-brand/{id}', [BrandController::class, 'destroy'])->name('brand.delete');
    Route::get('/status-brand/{id}', [BrandController::class, 'status'])->name('brand.status');
    Route::get('/show-brand/{id}', [BrandController::class, 'show'])->name('brand.show');

    // Rutas para la gestión de presentaciones
    rutaConPermiso('ver_presentacion', '/presentations', [PresentationController::class, 'index'], 'presentation.index');
    Route::get('/create-presentation', [PresentationController::class, 'create'])->name('presentation.create');
    Route::post('/store-presentation', [PresentationController::class, 'store'])->name('presentation.store');
    Route::get('/edit-presentation/{id}', [PresentationController::class, 'edit'])->name('presentation.edit');
    Route::post('/update-presentation/{id}', [PresentationController::class, 'update'])->name('presentation.update');
    Route::get('/delete-presentation/{id}', [PresentationController::class, 'destroy'])->name('presentation.delete');
    Route::get('/show-presentation/{id}', [PresentationController::class, 'show'])->name('presentation.show');
    Route::get('/status-presentation/{id}', [PresentationController::class, 'status'])->name('presentation.status');

    // Rutas para la gestion de productos
    rutaConPermiso('ver_producto', '/products', [ProductController::class, 'index'], 'product.index');
    Route::get('/create-product', [ProductController::class, 'create'])->name('product.create');
    Route::get('/create-service', [ProductController::class, 'create_service'])->name('service.create');
    Route::post('/store-product', [ProductController::class, 'store'])->name('product.store');
    Route::post('/store-service', [ProductController::class, 'store_service'])->name('service.store');
    Route::get('/edit-product/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/update-product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::post('/update-service/{id}', [ProductController::class, 'update_service'])->name('service.update');
    Route::get('/delete-product/{id}', [ProductController::class, 'destroy'])->name('product.delete');
    Route::get('/show-product/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/status-product/{id}', [ProductController::class, 'status'])->name('product.status');

    // Rutas para la gestion de proveedores
    rutaConPermiso('ver_proveedor', '/providers', [ProviderController::class, 'index'], 'provider.index');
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
    rutaConPermiso('ver_cliente', '/customers', [CustomerController::class, 'index'], 'customer.index');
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
    rutaConPermiso('ver_empleado', '/employees', [EmployeeController::class, 'index'], 'employee.index');
    Route::get('/create-employee', [EmployeeController::class, 'create'])->name('employee.create');
    Route::post('/store-employee', [EmployeeController::class, 'store'])->name('employee.store');
    Route::get('/edit-employee/{id}', [EmployeeController::class, 'edit'])->name('employee.edit');
    Route::post('/update-employee/{id}', [EmployeeController::class, 'update'])->name('employee.update');
    Route::get('/delete-employee/{id}', [EmployeeController::class, 'destroy'])->name('employee.delete');
    Route::get('/show-employee/{id}', [EmployeeController::class, 'show'])->name('employee.show');
    Route::get('/status-employee/{id}', [EmployeeController::class, 'status'])->name('employee.status');

    // Rutas para la gestion de orden de compra
    rutaConPermiso('ver_orden_compra', '/purchase-orders', [PurchaseOrderController::class, 'index'], 'purchase.order.index');
    Route::get('/create-purchase-order', [PurchaseOrderController::class, 'create'])->name('purchase.order.create');
    Route::post('/store-purchase-order', [PurchaseOrderController::class, 'store'])->name('purchase.order.store');
    Route::get('/edit-purchase-order/{id}', [PurchaseOrderController::class, 'edit'])->name('purchase.order.edit');
    Route::post('/update-purchase-order/{id}', [PurchaseOrderController::class, 'update'])->name('purchase.order.update');
    Route::get('/delete-purchase-order/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase.order.delete');
    Route::get('/show-purchase-order/{id}', [PurchaseOrderController::class, 'show'])->name('purchase.order.show');


    // Rutas para la gestion de compra
    rutaConPermiso('ver_compra', '/purchase', [PurchaseController::class, 'index'], 'purchase.index');
    Route::get('/create-purchase', [PurchaseController::class, 'create'])->name('purchase.create');
    Route::post('/store-purchase', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/edit-purchase/{id}', [PurchaseController::class, 'edit'])->name('purchase.edit');
    Route::post('/update-purchase/{id}', [PurchaseController::class, 'update'])->name('purchase.update');
    Route::get('/delete-purchase/{id}', [PurchaseController::class, 'destroy'])->name('purchase.delete');
    Route::get('/show-purchase/{id}', [PurchaseController::class, 'show'])->name('purchase.show');
    Route::get('/status-purchase/{id}', [PurchaseController::class, 'status'])->name('purchase.status');

    // Rutas para la gestion de venta
    rutaConPermiso('ver_venta', '/sale', [SaleController::class, 'index'], 'sale.index');
    Route::get('/create-sale', [SaleController::class, 'create'])->name('sale.create');
    Route::post('/store-sale', [SaleController::class, 'store'])->name('sale.store');
    Route::get('/edit-sale/{id}', [SaleController::class, 'edit'])->name('sale.edit');
    Route::post('/update-sale/{id}', [SaleController::class, 'update'])->name('sale.update');
    Route::get('/delete-sale/{id}', [SaleController::class, 'destroy'])->name('sale.delete');
    Route::get('/show-sale/{id}', [SaleController::class, 'show'])->name('sale.show');
    Route::get('/sale/{id}/receipt-pdf', [SaleController::class, 'receiptPdf'])->name('sale.receipt');
    Route::get('/status-sale/{id}', [SaleController::class, 'status'])->name('sale.status');


    // Rutas para la gestion de kardex
    rutaConPermiso('ver_kardex', '/kardex', [KardexController::class, 'index'], 'kardex.index');
    Route::get('/kardex/{id}', [KardexController::class, 'show']);

    // Rutas para la gestion de configuracion
    rutaConPermiso('ver_ajuste', '/setting', [SettingController::class, 'index'], 'setting.index');
    Route::post('/update-setting', [SettingController::class, 'update'])->name('setting.update');

    // Rutas para la gestion de usuarios
    rutaConPermiso('ver_usuario', '/user', [UserController::class, 'index'], 'user.index');
    Route::get('/create-user', [UserController::class, 'create'])->name('user.create');
    Route::post('/store-user', [UserController::class, 'store'])->name('user.store');
    Route::get('/edit-user/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/update-user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('/delete-user/{id}', [UserController::class, 'destroy'])->name('user.delete');
    Route::get('/show-user/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/status-user/{id}', [UserController::class, 'status'])->name('user.status');


    // Rutas para la gestion de permisos
    rutaConPermiso('ver_permiso', '/permission', [PermissionController::class, 'index'], 'permission.index');

    // Rutas para la gestion de rol
    rutaConPermiso('ver_rol', '/rol', [RolController::class, 'index'], 'rol.index');
    Route::get('/create-rol', [RolController::class, 'create'])->name('rol.create');
    Route::post('/store-rol', [RolController::class, 'store'])->name('rol.store');
    Route::get('/edit-rol/{id}', [RolController::class, 'edit'])->name('rol.edit');
    Route::post('/update-rol/{id}', [RolController::class, 'update'])->name('rol.update');
    Route::get('/delete-rol/{id}', [RolController::class, 'destroy'])->name('rol.delete');
    Route::get('/show-rol/{id}', [RolController::class, 'show'])->name('rol.show');
    Route::get('/status-rol/{id}', [RolController::class, 'status'])->name('rol.status');

    rutaConPermiso('ver_registro', '/activity-logs', [ActivityLogController::class, 'index'], 'register.index');



});


// Ruta de cerrar sesión
Route::get('/process/logout', [SignInController::class, 'logout'])->name('logout.process');

// Manejo de rutas mal escrito
Route::fallback(function () {
    if (Session::has('rol')) {
        return redirect()->route('error');
    } else {
        return redirect()->route('signin.index');
    }
});
