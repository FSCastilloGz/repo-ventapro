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
    rutaConPermiso('ver_pos', '/store-pos', [PosController::class, 'store'], 'pos.store', 'post');
    rutaConPermiso('ver_pos', '/pos/{id}/receipt-pdf', [PosController::class, 'receiptPdf'], 'pos.receipt');

    // Rutas para el perfil
    rutaConPermiso('ver_perfil', '/account/overview', [ProfileController::class, 'index'], 'profile.index');
    rutaConPermiso('editar_perfil', '/account/setting', [ProfileController::class, 'setting'], 'profile.setting');
    rutaConPermiso('editar_perfil', '/update-profile/{id}', [ProfileController::class, 'update'], 'profile.update', 'post');
    rutaConPermiso('editar_perfil', '/update-profile-user/{id}', [ProfileController::class, 'updateuser'], 'profileuser.update', 'post');
    rutaConPermiso('editar_perfil', '/update-profile-password/{id}', [ProfileController::class, 'updatepassword'], 'profilepassword.update', 'post');

    // Rutas para la gestión de categorías
    rutaConPermiso('ver_categoria', '/categories', [CategoryController::class, 'index'], 'category.index');
    rutaConPermiso('mostrar_categoria', '/show-category/{id}', [CategoryController::class, 'show'], 'category.show');
    rutaConPermiso('editar_categoria', '/edit-category/{id}', [CategoryController::class, 'edit'], 'category.edit');
    rutaConPermiso('editar_categoria', '/update-category/{id}', [CategoryController::class, 'update'], 'category.update', 'post');
    rutaConPermiso('crear_categoria', '/create-category', [CategoryController::class, 'create'], 'category.create');
    rutaConPermiso('crear_categoria', '/store-category', [CategoryController::class, 'store'], 'category.store', 'post');
    rutaConPermiso('eliminar_categoria', '/delete-category/{id}', [CategoryController::class, 'destroy'], 'category.delete');
    rutaConPermiso('editar_categoria', '/status-category/{id}', [CategoryController::class, 'status'], 'category.status');


    // Rutas para la gestión de marcas
    rutaConPermiso('ver_marca', '/brands', [BrandController::class, 'index'], 'brand.index');
    rutaConPermiso('crear_marca', '/create-brand', [BrandController::class, 'create'], 'brand.create');
    rutaConPermiso('crear_marca', '/store-brand', [BrandController::class, 'store'], 'brand.store', 'post');
    rutaConPermiso('editar_marca', '/edit-brand/{id}', [BrandController::class, 'edit'], 'brand.edit');
    rutaConPermiso('editar_marca', '/update-brand/{id}', [BrandController::class, 'update'], 'brand.update', 'post');
    rutaConPermiso('eliminar_marca', '/delete-brand/{id}', [BrandController::class, 'destroy'], 'brand.delete');
    rutaConPermiso('editar_marca', '/status-brand/{id}', [BrandController::class, 'status'], 'brand.status');
    rutaConPermiso('mostrar_marca', '/show-brand/{id}', [BrandController::class, 'show'], 'brand.show');

    // Rutas para la gestión de presentaciones
    rutaConPermiso('ver_presentacion', '/presentations', [PresentationController::class, 'index'], 'presentation.index');
    rutaConPermiso('crear_presentacion', '/create-presentation', [PresentationController::class, 'create'], 'presentation.create');
    rutaConPermiso('crear_presentacion', '/store-presentation', [PresentationController::class, 'store'], 'presentation.store', 'post');
    rutaConPermiso('editar_presentacion', '/edit-presentation/{id}', [PresentationController::class, 'edit'], 'presentation.edit');
    rutaConPermiso('editar_presentacion', '/update-presentation/{id}', [PresentationController::class, 'update'], 'presentation.update', 'post');
    rutaConPermiso('eliminar_presentacion', '/delete-presentation/{id}', [PresentationController::class, 'destroy'], 'presentation.delete');
    rutaConPermiso('mostrar_presentacion', '/show-presentation/{id}', [PresentationController::class, 'show'], 'presentation.show');
    rutaConPermiso('editar_presentacion', '/status-presentation/{id}', [PresentationController::class, 'status'], 'presentation.status');

    // Rutas para la gestion de productos
    rutaConPermiso('ver_producto', '/products', [ProductController::class, 'index'], 'product.index');
    rutaConPermiso('crear_producto', '/create-product', [ProductController::class, 'create'], 'product.create');
    rutaConPermiso('crear_producto', '/create-service', [ProductController::class, 'create_service'], 'service.create');
    rutaConPermiso('crear_producto', '/store-product', [ProductController::class, 'store'], 'product.store', 'post');
    rutaConPermiso('crear_producto', '/store-service', [ProductController::class, 'store_service'], 'service.store', 'post');
    rutaConPermiso('editar_producto', '/edit-product/{id}', [ProductController::class, 'edit'], 'product.edit');
    rutaConPermiso('editar_producto', '/update-product/{id}', [ProductController::class, 'update'], 'product.update', 'post');
    rutaConPermiso('editar_producto', '/update-service/{id}', [ProductController::class, 'update_service'], 'service.update', 'post');
    rutaConPermiso('eliminar_producto', '/delete-product/{id}', [ProductController::class, 'destroy'], 'product.delete');
    rutaConPermiso('mostrar_producto', '/show-product/{id}', [ProductController::class, 'show'], 'product.show');
    rutaConPermiso('editar_producto', '/status-product/{id}', [ProductController::class, 'status'], 'product.status');

    // Rutas para la gestion de proveedores
    rutaConPermiso('ver_proveedor', '/providers', [ProviderController::class, 'index'], 'provider.index');
    rutaConPermiso('crear_proveedor', '/create-natural-provider', [ProviderController::class, 'create_natural'], 'provider.natural.create');
    rutaConPermiso('crear_proveedor', '/create-legal-provider', [ProviderController::class, 'create_legal'], 'provider.legal.create');
    rutaConPermiso('crear_proveedor', '/store-natural-provider', [ProviderController::class, 'store_natural'], 'provider.natural.store', 'post');
    rutaConPermiso('crear_proveedor', '/store-legal-provider', [ProviderController::class, 'store_legal'], 'provider.legal.store', 'post');
    rutaConPermiso('editar_proveedor', '/edit-natural-provider/{id}', [ProviderController::class, 'edit_natural'], 'provider.natural.edit');
    rutaConPermiso('editar_proveedor', '/edit-legal-provider/{id}', [ProviderController::class, 'edit_legal'], 'provider.legal.edit');
    rutaConPermiso('editar_proveedor', '/update-natural-provider/{id}', [ProviderController::class, 'update_natural'], 'provider.natural.update', 'post');
    rutaConPermiso('editar_proveedor', '/update-legal-provider/{id}', [ProviderController::class, 'update_legal'], 'provider.legal.update', 'post');
    rutaConPermiso('eliminar_proveedor', '/delete-provider/{id}', [ProviderController::class, 'destroy'], 'provider.delete');
    rutaConPermiso('mostrar_proveedor', '/show-provider/{id}', [ProviderController::class, 'show'], 'provider.show');
    rutaConPermiso('editar_proveedor', '/status-provider/{id}', [ProviderController::class, 'status'], 'provider.status');


    // Rutas para la gestion de clientes
    rutaConPermiso('ver_cliente', '/customers', [CustomerController::class, 'index'], 'customer.index');
    rutaConPermiso('crear_cliente', '/create-natural-customer', [CustomerController::class, 'create_natural'], 'customer.natural.create');
    rutaConPermiso('crear_cliente', '/create-legal-customer', [CustomerController::class, 'create_legal'], 'customer.legal.create');
    rutaConPermiso('crear_cliente', '/store-natural-customer', [CustomerController::class, 'store_natural'], 'customer.natural.store', 'post');
    rutaConPermiso('crear_cliente', '/store-legal-customer', [CustomerController::class, 'store_legal'], 'customer.legal.store', 'post');
    rutaConPermiso('editar_cliente', '/edit-natural-customer/{id}', [CustomerController::class, 'edit_natural'], 'customer.natural.edit');
    rutaConPermiso('editar_cliente', '/edit-legal-customer/{id}', [CustomerController::class, 'edit_legal'], 'customer.legal.edit');
    rutaConPermiso('editar_cliente', '/update-natural-customer/{id}', [CustomerController::class, 'update_natural'], 'customer.natural.update', 'post');
    rutaConPermiso('editar_cliente', '/update-legal-customer/{id}', [CustomerController::class, 'update_legal'], 'customer.legal.update', 'post');
    rutaConPermiso('eliminar_cliente', '/delete-customer/{id}', [CustomerController::class, 'destroy'], 'customer.delete');
    rutaConPermiso('mostrar_cliente', '/show-customer/{id}', [CustomerController::class, 'show'], 'customer.show');
    rutaConPermiso('editar_cliente', '/status-customer/{id}', [CustomerController::class, 'status'], 'customer.status');


    
    // Rutas para la gestion de empleados
    rutaConPermiso('ver_empleado', '/employees', [EmployeeController::class, 'index'], 'employee.index');
    rutaConPermiso('crear_empleado', '/create-employee', [EmployeeController::class, 'create'], 'employee.create');
    rutaConPermiso('crear_empleado', '/store-employee', [EmployeeController::class, 'store'], 'employee.store', 'post');
    rutaConPermiso('editar_empleado', '/edit-employee/{id}', [EmployeeController::class, 'edit'], 'employee.edit');
    rutaConPermiso('editar_empleado', '/update-employee/{id}', [EmployeeController::class, 'update'], 'employee.update', 'post');
    rutaConPermiso('eliminar_empleado', '/delete-employee/{id}', [EmployeeController::class, 'destroy'], 'employee.delete');
    rutaConPermiso('mostrar_empleado', '/show-employee/{id}', [EmployeeController::class, 'show'], 'employee.show');
    rutaConPermiso('editar_empleado', '/status-employee/{id}', [EmployeeController::class, 'status'], 'employee.status');

    // Rutas para la gestion de orden de compra
    rutaConPermiso('ver_orden_compra', '/purchase-orders', [PurchaseOrderController::class, 'index'], 'purchase.order.index');
    rutaConPermiso('crear_orden_compra', '/create-purchase-order', [PurchaseOrderController::class, 'create'], 'purchase.order.create');
    Route::post('/store-purchase-order', [PurchaseOrderController::class, 'store'])->name('purchase.order.store');
    rutaConPermiso('editar_orden_compra', '/edit-purchase-order/{id}', [PurchaseOrderController::class, 'edit'], 'purchase.order.edit');
    rutaConPermiso('editar_orden_compra', '/update-purchase-order/{id}', [PurchaseOrderController::class, 'update'], 'purchase.order.update', 'post');
    // rutaConPermiso('eliminar_orden_compra', '/delete-purchase-order/{id}', [PurchaseOrderController::class, 'destroy'], 'purchase.order.delete');
    rutaConPermiso('mostrar_orden_compra', '/show-purchase-order/{id}', [PurchaseOrderController::class, 'show'], 'purchase.order.show');


    // Rutas para la gestion de compra
    rutaConPermiso('ver_compra', '/purchase', [PurchaseController::class, 'index'], 'purchase.index');
    rutaConPermiso('crear_compra', '/create-purchase', [PurchaseController::class, 'create'], 'purchase.create');
    rutaConPermiso('crear_compra', '/store-purchase', [PurchaseController::class, 'store'], 'purchase.store', 'post');
    rutaConPermiso('editar_compra', '/edit-purchase/{id}', [PurchaseController::class, 'edit'], 'purchase.edit');
    rutaConPermiso('editar_compra', '/update-purchase/{id}', [PurchaseController::class, 'update'], 'purchase.update', 'post');
    // rutaConPermiso('eliminar_compra', '/delete-purchase/{id}', [PurchaseController::class, 'destroy'], 'purchase.delete');
    rutaConPermiso('mostrar_compra', '/show-purchase/{id}', [PurchaseController::class, 'show'], 'purchase.show');
    rutaConPermiso('editar_compra', '/status-purchase/{id}', [PurchaseController::class, 'status'], 'purchase.status');

    // Rutas para la gestion de venta
    rutaConPermiso('ver_venta', '/sale', [SaleController::class, 'index'], 'sale.index');
    rutaConPermiso('crear_venta', '/create-sale', [SaleController::class, 'create'], 'sale.create');
    rutaConPermiso('crear_venta', '/store-sale', [SaleController::class, 'store'], 'sale.store', 'post');
    rutaConPermiso('editar_venta', '/edit-sale/{id}', [SaleController::class, 'edit'], 'sale.edit');
    rutaConPermiso('editar_venta', '/update-sale/{id}', [SaleController::class, 'update'], 'sale.update', 'post');
    // rutaConPermiso('eliminar_venta', '/delete-sale/{id}', [SaleController::class, 'destroy'], 'sale.delete');
    rutaConPermiso('mostrar_venta', '/show-sale/{id}', [SaleController::class, 'show'], 'sale.show');
    rutaConPermiso('ver_venta', '/sale/{id}/receipt-pdf', [SaleController::class, 'receiptPdf'], 'sale.receipt');
    rutaConPermiso('editar_venta', '/status-sale/{id}', [SaleController::class, 'status'], 'sale.status');


    // Rutas para la gestion de kardex
    rutaConPermiso('ver_kardex', '/kardex', [KardexController::class, 'index'], 'kardex.index');
    rutaConPermiso('ver_kardex', '/kardex/{id}', [KardexController::class, 'show'], 'kardex.show');

    // Rutas para la gestion de configuracion
    rutaConPermiso('ver_ajuste', '/setting', [SettingController::class, 'index'], 'setting.index');
    rutaConPermiso('editar_ajuste', '/update-setting', [SettingController::class, 'update'], 'setting.update', 'post');

    // Rutas para la gestion de usuarios
    rutaConPermiso('ver_usuario', '/user', [UserController::class, 'index'], 'user.index');
    rutaConPermiso('crear_usuario', '/create-user', [UserController::class, 'create'], 'user.create');
    rutaConPermiso('crear_usuario', '/store-user', [UserController::class, 'store'], 'user.store', 'post');
    rutaConPermiso('editar_usuario', '/edit-user/{id}', [UserController::class, 'edit'], 'user.edit');
    rutaConPermiso('editar_usuario', '/update-user/{id}', [UserController::class, 'update'], 'user.update', 'post');
    rutaConPermiso('eliminar_usuario', '/delete-user/{id}', [UserController::class, 'destroy'], 'user.delete');
    rutaConPermiso('mostrar_usuario', '/show-user/{id}', [UserController::class, 'show'], 'user.show');
    rutaConPermiso('editar_usuario', '/status-user/{id}', [UserController::class, 'status'], 'user.status');


    // Rutas para la gestion de permisos
    rutaConPermiso('ver_permiso', '/permission', [PermissionController::class, 'index'], 'permission.index');
    rutaConPermiso('ver_permiso', '/status-permission/{id}', [PermissionController::class, 'status'], 'permission.status');

    // Rutas para la gestion de rol
    rutaConPermiso('ver_rol', '/rol', [RolController::class, 'index'], 'rol.index');
    rutaConPermiso('crear_rol', '/create-rol', [RolController::class, 'create'], 'rol.create');
    rutaConPermiso('crear_rol', '/store-rol', [RolController::class, 'store'], 'rol.store', 'post');
    rutaConPermiso('editar_rol', '/edit-rol/{id}', [RolController::class, 'edit'], 'rol.edit');
    rutaConPermiso('editar_rol', '/update-rol/{id}', [RolController::class, 'update'], 'rol.update', 'post');
    rutaConPermiso('eliminar_rol', '/delete-rol/{id}', [RolController::class, 'destroy'], 'rol.delete');
    rutaConPermiso('mostrar_rol', '/show-rol/{id}', [RolController::class, 'show'], 'rol.show');
    rutaConPermiso('editar_rol', '/status-rol/{id}', [RolController::class, 'status'], 'rol.status');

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
