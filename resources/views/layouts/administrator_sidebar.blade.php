<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
        <!--begin::Logo image-->
        <a href="{{ route('dashboard.index') }}">
            <img alt="Logo" src="{{ asset('media/logos/Vector_2.svg') }}" class="h-25px app-sidebar-logo-default" />
            <img alt="Logo" src="{{ asset('media/logos/Vector.svg') }}" class="h-20px app-sidebar-logo-minimize" />
        </a>
        <!--end::Logo image-->
        <!--begin::Sidebar toggle-->
        <div id="kt_app_sidebar_toggle"
            class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate"
            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
            data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-duotone ki-black-left-line fs-3 rotate-180">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
        <!--end::Sidebar toggle-->
    </div>
    <!--end::Logo-->
    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <!--begin::Menu wrapper-->
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
            <!--begin::Scroll wrapper-->
            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true"
                data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px"
                data-kt-scroll-save-state="true">
                <!--begin::Menu-->
                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
                    data-kt-menu="true" data-kt-menu-expand="false">
                    <!--begin:Menu item-->
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">INICIO</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="{{ request()->routeIs('dashboard.index') ? 'menu-link active' : 'menu-link' }}"
                            href="{{ route('dashboard.index') }}">
                            <span class="menu-icon">
                                <i class="ki-duotone ki-element-11 fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                </i>
                            </span>
                            <span class="menu-title">Comercio</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_pos')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('pos.index') ? 'menu-link active' : 'menu-link' }}"
                                href="{{ route('pos.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-handcart fs-2">
                                    </i>
                                </span>
                                <span class="menu-title">POS</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_perfil')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('profile.index') ? 'menu-link active' : 'menu-link' }}"
                                href="{{ route('profile.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-address-book fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Perfil</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    @permiso('ver_categoria' || 'ver_producto' || 'ver_marca' || 'ver_presentacion')
                    <!--begin:Menu item-->
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">INVENTARIO</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    @endpermiso
                    <!--begin:Menu item-->
                    @permiso('ver_categoria')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('category.index') ||
                            request()->routeIs('category.create') ||
                            request()->routeIs('category.edit') ||
                            request()->routeIs('category.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('category.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-price-tag fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Categorias</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_producto')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('product.index') ||
                            request()->routeIs('product.create') ||
                            request()->routeIs('product.edit') ||
                            request()->routeIs('product.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('product.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-package fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Productos</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_marca')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('brand.index') || request()->routeIs('brand.create') || request()->routeIs('brand.edit') || request()->routeIs('brand.show') ? 'menu-link active' : 'menu-link' }}"
                                href="{{ route('brand.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-barcode fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                        <span class="path5"></span>
                                        <span class="path6"></span>
                                        <span class="path7"></span>
                                        <span class="path8"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Marcas</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_presentacion')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('presentation.index') ||
                            request()->routeIs('presentation.create') ||
                            request()->routeIs('presentation.edit') ||
                            request()->routeIs('presentation.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('presentation.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-lots-shopping fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                        <span class="path5"></span>
                                        <span class="path6"></span>
                                        <span class="path7"></span>
                                        <span class="path8"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Presentaciones</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_proveedor' || 'ver_orden_compra' || 'ver_compra')
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">COMPRAS</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    @endpermiso
                    <!--begin:Menu item-->
                    @permiso('ver_proveedor')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('provider.index') ||
                            request()->routeIs('provider.natural.create') ||
                            request()->routeIs('provider.legal.create') ||
                            request()->routeIs('provider.natural.edit') ||
                            request()->routeIs('provider.legal.edit') ||
                            request()->routeIs('provider.natural.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('provider.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-truck fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                        <span class="path5"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Proveedores</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_orden_compra')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('purchase.order.index') ||
                            request()->routeIs('purchase.order.create') ||
                            request()->routeIs('purchase.order.edit') ||
                            request()->routeIs('purchase.order.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('purchase.order.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-courier fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Ordenes de compra</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_compra')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('purchase.index') ||
                            request()->routeIs('purchase.create') ||
                            request()->routeIs('purchase.edit') ||
                            request()->routeIs('purchase.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('purchase.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-delivery-3 fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Compras</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    @permiso('ver_cliente' || 'ver_venta')
                    <!--begin:Menu item-->
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">VENTAS</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    @endpermiso
                    <!--begin:Menu item-->
                    @permiso('ver_cliente')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('customer.index') ||
                            request()->routeIs('customer.natural.create') ||
                            request()->routeIs('customer.legal.create') ||
                            request()->routeIs('customer.natural.edit') ||
                            request()->routeIs('customer.legal.edit') ||
                            request()->routeIs('customer.natural.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('customer.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-people fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                        <span class="path5"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Clientes</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_venta')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('sale.index') ||
                            request()->routeIs('sale.create') ||
                            request()->routeIs('sale.edit') ||
                            request()->routeIs('sale.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('sale.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-basket fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Ventas</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    @permiso('ver_kardex')
                    <!--begin:Menu item-->
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">MOVIMIENTOS</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    @endpermiso
                    <!--begin:Menu item-->
                    @permiso('ver_kardex')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('kardex.index') ? 'menu-link active' : 'menu-link' }}"
                                href="{{ route('kardex.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-arrow-right-left fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Kardex</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    @permiso('ver_ajuste' || 'ver_empleado' || 'ver_usuario' || 'ver_rol'|| 'ver_permiso' ||'ver_registro')
                    <!--begin:Menu item-->
                    <div class="menu-item pt-5">
                        <!--begin:Menu content-->
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">OTROS</span>
                        </div>
                        <!--end:Menu content-->
                    </div>
                    <!--end:Menu item-->
                    @endpermiso
                    <!--begin:Menu item-->
                    @permiso('ver_ajuste')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('setting.index') ? 'menu-link active' : 'menu-link' }}"
                                href="{{ route('setting.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-setting-2 fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Ajustes</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_empleado')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('employee.index') ||
                            request()->routeIs('employee.create') ||
                            request()->routeIs('employee.edit') ||
                            request()->routeIs('employee.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('employee.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-profile-user fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Empleados</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_usuario')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('user.index') ||
                            request()->routeIs('user.create') ||
                            request()->routeIs('user.edit') ||
                            request()->routeIs('user.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('user.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-user fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Usuarios</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_rol')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('rol.index') ||
                            request()->routeIs('rol.create') ||
                            request()->routeIs('rol.edit') ||
                            request()->routeIs('rol.show')
                                ? 'menu-link active'
                                : 'menu-link' }}"
                                href="{{ route('rol.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-user-tick fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Roles</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_permiso')
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="{{ request()->routeIs('permission.index') ? 'menu-link active' : 'menu-link' }}"
                                href="{{ route('permission.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-key fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Permisos</span>
                            </a>
                            <!--end:Menu link-->
                        </div>
                    @endpermiso
                    @permiso('ver_registro')
                    <!--end:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="{{ request()->routeIs('register.index') ? 'menu-link active' : 'menu-link' }}"
                            href="{{ route('register.index') }}">
                            <span class="menu-icon">
                                <i class="ki-duotone ki-calendar-search fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                </i>
                            </span>
                            <span class="menu-title">Registros de actividad</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    @endpermiso
                </div>
                <!--end::Menu-->
            </div>
            <!--end::Scroll wrapper-->
        </div>
        <!--end::Menu wrapper-->
    </div>
    <!--end::sidebar menu-->
</div>
