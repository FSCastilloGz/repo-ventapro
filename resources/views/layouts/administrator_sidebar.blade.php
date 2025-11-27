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
                    @permiso(
                        'ver_categoria' ||
                            'crear_categoria' ||
                            'ver_producto' ||
                            'crear_producto' ||
                            'ver_marca' ||
                            'crear_marca' ||
                            'ver_presentacion' ||
                            'crear_presentacion'
                    )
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
                    @permiso('ver_categoria' || 'crear_categoria')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('category.index') ||
                            request()->routeIs('category.create') ||
                            request()->routeIs('category.edit') ||
                            request()->routeIs('category.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-price-tag fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Categorias</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('category.index') ||
                            request()->routeIs('category.create') ||
                            request()->routeIs('category.edit') ||
                            request()->routeIs('category.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_categoria', session('permisos', [])) && in_array('crear_categoria', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_categoria')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('category.index') ||
                                        request()->routeIs('category.edit') ||
                                        request()->routeIs('category.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('category.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_categoria')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('category.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('category.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div>
                            <!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--begin:Menu item-->
                    @permiso('ver_producto' || 'crear_producto')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('product.index') ||
                            request()->routeIs('product.create') ||
                            request()->routeIs('service.create') ||
                            request()->routeIs('product.edit') ||
                            request()->routeIs('product.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-package fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Productos</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('product.index') ||
                            request()->routeIs('product.create') ||
                            request()->routeIs('product.edit') ||
                            request()->routeIs('product.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_producto', session('permisos', [])) && in_array('crear_producto', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_producto')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('product.index') ||
                                        request()->routeIs('product.edit') ||
                                        request()->routeIs('product.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('product.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_producto')

                                    <div data-kt-menu-trigger="click" class="menu-item {{
                                        request()->routeIs('product.create') ||
                                        request()->routeIs('service.create')
                                        ? 'menu-accordion hover show'
                                        : 'menu-accordion' }}">
                                        <!--begin:Menu link-->
                                        <span class="menu-link">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                            <span class="menu-arrow"></span>
                                        </span>
                                        <!--end:Menu link-->
                                        <!--begin:Menu sub-->
                                        <div class="menu-sub menu-sub-accordion {{
                                            request()->routeIs('product.create') ||
                                            request()->routeIs('service.create') 
                                                ? 'menu-active-bg'
                                                : '' }}" style="" kt-hidden-height="84">
                                            <!--begin:Menu item-->
                                            <div class="menu-item">
                                                <!--begin:Menu link-->
                                                <a class="{{ request()->routeIs('product.create') ? 'menu-link active' : 'menu-link' }}"
                                                href="{{ route('product.create') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet"></span>
                                                    </span>
                                                    <span class="menu-title">Producto</span>
                                                </a>
                                                <!--end:Menu link-->
                                            </div>
                                            <!--end:Menu item-->
                                            <!--begin:Menu item-->
                                            <div class="menu-item">
                                                <!--begin:Menu link-->
                                                <a class="{{ request()->routeIs('service.create') ? 'menu-link active' : 'menu-link' }}"
                                                href="{{ route('service.create') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet"></span>
                                                    </span>
                                                    <span class="menu-title">Servicio</span>
                                                </a>
                                                <!--end:Menu link-->
                                            </div>
                                            <!--end:Menu item-->
                                        </div>
                                        <!--end:Menu sub-->
                                    </div>
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_marca' || 'crear_marca')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('brand.index') ||
                            request()->routeIs('brand.create') ||
                            request()->routeIs('brand.edit') ||
                            request()->routeIs('brand.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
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
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('brand.index') ||
                            request()->routeIs('brand.create') ||
                            request()->routeIs('brand.edit') ||
                            request()->routeIs('brand.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_marca', session('permisos', [])) && in_array('crear_marca', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_marca')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('brand.index') || request()->routeIs('brand.edit') || request()->routeIs('brand.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('brand.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_marca')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('brand.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('brand.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_presentacion' || 'crear_presentacion')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('presentation.index') ||
                            request()->routeIs('presentation.create') ||
                            request()->routeIs('presentation.edit') ||
                            request()->routeIs('presentation.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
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
                                <span class="menu-title">Prensentaciones</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('presentation.index') ||
                            request()->routeIs('presentation.create') ||
                            request()->routeIs('presentation.edit') ||
                            request()->routeIs('presentation.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_presentacion', session('permisos', [])) && in_array('crear_presentacion', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_presentacion')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('presentation.index') ||
                                        request()->routeIs('presentation.edit') ||
                                        request()->routeIs('presentation.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('presentation.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_presentacion')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('presentation.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('presentation.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_proveedor' || 'crear_proveedor' || 'ver_orden_compra' || 'crear_orden_compra' || 'ver_compra' || 'crear_compra')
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
                    @permiso('ver_proveedor' || 'crear_proveedor')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('provider.index') ||
                            request()->routeIs('provider.natural.create') ||
                            request()->routeIs('provider.legal.create') ||
                            request()->routeIs('provider.natural.edit') ||
                            request()->routeIs('provider.legal.edit') ||
                            request()->routeIs('provider.natural.show') ||
                            request()->routeIs('provider.legal.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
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
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('provider.index') ||
                            request()->routeIs('provider.natural.create') ||
                            request()->routeIs('provider.legal.create') ||
                            request()->routeIs('provider.natural.edit') ||
                            request()->routeIs('provider.legal.edit') ||
                            request()->routeIs('provider.natural.show') ||
                            request()->routeIs('provider.legal.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_proveedor', session('permisos', [])) && in_array('crear_proveedor', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_proveedor')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('provider.index') ||
                                        request()->routeIs('provider.natural.edit') ||
                                        request()->routeIs('provider.legal.edit') ||
                                        request()->routeIs('provider.natural.show') ||
                                        request()->routeIs('provider.legal.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('provider.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_proveedor')
                                    <div data-kt-menu-trigger="click" class="menu-item {{
                                        request()->routeIs('provider.natural.create') ||
                                        request()->routeIs('provider.legal.create')
                                        ? 'menu-accordion hover show'
                                        : 'menu-accordion' }}">
                                        <!--begin:Menu link-->
                                        <span class="menu-link">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                            <span class="menu-arrow"></span>
                                        </span>
                                        <!--end:Menu link-->
                                        <!--begin:Menu sub-->
                                        <div class="menu-sub menu-sub-accordion {{
                                            request()->routeIs('provider.natural.create') ||
                                            request()->routeIs('provider.legal.create') 
                                                ? 'menu-active-bg'
                                                : '' }}" style="" kt-hidden-height="84">
                                            <!--begin:Menu item-->
                                            <div class="menu-item">
                                                <!--begin:Menu link-->
                                                <a class="{{ request()->routeIs('provider.natural.create') ? 'menu-link active' : 'menu-link' }}"
                                                href="{{ route('provider.natural.create') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet"></span>
                                                    </span>
                                                    <span class="menu-title">Proveedor natural</span>
                                                </a>
                                                <!--end:Menu link-->
                                            </div>
                                            <!--end:Menu item-->
                                            <!--begin:Menu item-->
                                            <div class="menu-item">
                                                <!--begin:Menu link-->
                                                <a class="{{ request()->routeIs('provider.legal.create') ? 'menu-link active' : 'menu-link' }}"
                                                href="{{ route('provider.legal.create') }}">                                                    <span class="menu-bullet">
                                                        <span class="bullet"></span>
                                                    </span>
                                                    <span class="menu-title">Proveedor legal</span>
                                                </a>
                                                <!--end:Menu link-->
                                            </div>
                                            <!--end:Menu item-->
                                        </div>
                                        <!--end:Menu sub-->
                                    </div>
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_orden_compra' || 'crear_orden_compra')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('purchase.order.index') ||
                            request()->routeIs('purchase.order.create') ||
                            request()->routeIs('purchase.order.edit') ||
                            request()->routeIs('purchase.order.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-courier fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Ordenes de compras</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('purchase.order.index') ||
                            request()->routeIs('purchase.order.create') ||
                            request()->routeIs('purchase.order.edit') ||
                            request()->routeIs('purchase.order.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_orden_compra', session('permisos', [])) && in_array('crear_orden_compra', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_orden_compra')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('purchase.order.index') ||
                                        request()->routeIs('purchase.order.edit') ||
                                        request()->routeIs('purchase.order.show')
                                                        ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('purchase.order.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_orden_compra')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{  request()->routeIs('purchase.order.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('purchase.order.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_compra' || 'crear_compra')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('purchase.index') ||
                            request()->routeIs('purchase.create') ||
                            request()->routeIs('purchase.edit') ||
                            request()->routeIs('purchase.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-delivery-3 fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Compras</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('purchase.index') ||
                            request()->routeIs('purchase.create') ||
                            request()->routeIs('purchase.edit') ||
                            request()->routeIs('purchase.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_compra', session('permisos', [])) && in_array('crear_compra', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_compra')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('purchase.index') ||
                                            request()->routeIs('purchase.edit') ||
                                            request()->routeIs('purchase.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('purchase.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_compra')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('purchase.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('purchase.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    @permiso('ver_cliente' || 'crear_cliente' || 'ver_venta' || 'crear_venta')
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
                    @permiso('ver_cliente' || 'crear_cliente')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('customer.index') ||
                            request()->routeIs('customer.natural.create') ||
                            request()->routeIs('customer.legal.create') ||
                            request()->routeIs('customer.natural.edit') ||
                            request()->routeIs('customer.legal.edit') ||
                            request()->routeIs('customer.natural.show') ||
                            request()->routeIs('customer.legal.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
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
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('customer.index') ||
                            request()->routeIs('customer.natural.create') ||
                            request()->routeIs('customer.legal.create') ||
                            request()->routeIs('customer.natural.edit') ||
                            request()->routeIs('customer.legal.edit') ||
                            request()->routeIs('customer.natural.show') ||
                            request()->routeIs('customer.legal.show')
                            ? 'menu-active-bg'
                            : '' }}"
                            @if(in_array('ver_cliente', session('permisos', [])) && in_array('crear_cliente', session('permisos', [])))
                                kt-hidden-height="84"
                            @else
                                kt-hidden-height="42"
                            @endif>
                            @permiso('ver_cliente')
                                <!--begin:Menu item-->
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="{{ request()->routeIs('customer.index') ||
                                        request()->routeIs('customer.natural.edit') ||
                                        request()->routeIs('customer.legal.edit') ||
                                        request()->routeIs('customer.natural.show') ||
                                        request()->routeIs('customer.legal.show') ? 'menu-link active' : 'menu-link' }}"
                                        href="{{ route('customer.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet"></span>
                                        </span>
                                        <span class="menu-title">Ver</span>
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                                <!--end:Menu item-->
                            @endpermiso
                            @permiso('crear_cliente')
                                <div data-kt-menu-trigger="click" class="menu-item {{
                                request()->routeIs('customer.natural.create') ||
                                request()->routeIs('customer.legal.create')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                                    <!--begin:Menu link-->
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet"></span>
                                        </span>
                                        <span class="menu-title">Crear</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <!--end:Menu link-->
                                    <!--begin:Menu sub-->
                                    <div class="menu-sub menu-sub-accordion {{
                                        request()->routeIs('customer.natural.create') ||
                                        request()->routeIs('customer.legal.create') 
                                            ? 'menu-active-bg'
                                            : '' }}" style="" kt-hidden-height="84">
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
                                            <!--begin:Menu link-->
                                            <a class="{{ request()->routeIs('customer.natural.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('customer.natural.create') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet"></span>
                                                </span>
                                                <span class="menu-title">Cliente natural</span>
                                            </a>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
                                            <!--begin:Menu link-->
                                            <a class="{{ request()->routeIs('customer.legal.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('customer.legal.create') }}">                                                    
                                                <span class="menu-bullet">
                                                    <span class="bullet"></span>
                                                </span>
                                                <span class="menu-title">Cliente legal</span>
                                            </a>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
                                    </div>
                                    <!--end:Menu sub-->
                                </div>
                            @endpermiso
                        </div>
                        <!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_venta' || 'crear_venta')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('sale.index') ||
                            request()->routeIs('sale.create') ||
                            request()->routeIs('sale.edit') ||
                            request()->routeIs('sale.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-basket fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Ventas</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('sale.index') ||
                            request()->routeIs('sale.create') ||
                            request()->routeIs('sale.edit') ||
                            request()->routeIs('sale.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_venta', session('permisos', [])) && in_array('crear_venta', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_venta')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('sale.index') ||           
                                        request()->routeIs('sale.edit') ||
                                        request()->routeIs('sale.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('sale.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_venta')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('sale.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('sale.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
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
                    @permiso('ver_ajuste' || 'ver_empleado' || 'crear_empleado' || 'ver_usuario' || 'crear_usuario' || 'ver_rol'  || 'crear_rol' || 'ver_permiso' || 'ver_registro')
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
                    @permiso('ver_empleado' || 'crear_empleado')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('employee.index') ||
                            request()->routeIs('employee.create') ||
                            request()->routeIs('employee.edit') ||
                            request()->routeIs('employee.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-profile-user fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Empleados</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('employee.index') ||
                            request()->routeIs('employee.create') ||
                            request()->routeIs('employee.edit') ||
                            request()->routeIs('employee.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_empleado', session('permisos', [])) && in_array('crear_empleado', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_empleado')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('employee.index') ||
                                            request()->routeIs('employee.edit') ||
                                            request()->routeIs('employee.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('employee.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_empleado')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('employee.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('employee.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_usuario' || 'crear_usuario')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('user.index') ||
                            request()->routeIs('user.create') ||
                            request()->routeIs('user.edit') ||
                            request()->routeIs('user.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-user fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Usuarios</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('user.index') ||
                            request()->routeIs('user.create') ||
                            request()->routeIs('user.edit') ||
                            request()->routeIs('user.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('ver_usuario', session('permisos', [])) && in_array('crear_usuario', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_usuario')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('user.index') ||
                                            request()->routeIs('user.edit') ||
                                            request()->routeIs('user.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('user.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_usuario')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{request()->routeIs('user.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('user.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
                        </div>
                    @endpermiso
                    <!--end:Menu item-->
                    <!--begin:Menu item-->
                    @permiso('ver_rol' || 'crear_rol')
                        <div data-kt-menu-trigger="click"
                            class="menu-item menu-accordion {{ request()->routeIs('rol.index') ||
                            request()->routeIs('rol.create') ||
                            request()->routeIs('rol.edit') ||
                            request()->routeIs('rol.show')
                                ? 'menu-accordion hover show'
                                : 'menu-accordion' }}">
                            <!--begin:Menu link-->
                            <span class="menu-link">
                                <span class="menu-icon">
                                     <i class="ki-duotone ki-user-tick fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Roles</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--end:Menu link-->
                            <!--begin:Menu sub-->
                            <div class="menu-sub menu-sub-accordion {{ request()->routeIs('rol.index') ||
                            request()->routeIs('rol.create') ||
                            request()->routeIs('rol.edit') ||
                            request()->routeIs('rol.show')
                                ? 'menu-active-bg'
                                : '' }}"
                                @if(in_array('crear_rol', session('permisos', [])) && in_array('ver_rol', session('permisos', [])))
                                    kt-hidden-height="84"
                                @else
                                    kt-hidden-height="42"
                                @endif>
                                @permiso('ver_rol')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{ request()->routeIs('rol.index') ||
                                            request()->routeIs('rol.edit') ||
                                            request()->routeIs('rol.show')
                                            ? 'menu-link active'
                                            : 'menu-link' }}"
                                            href="{{ route('rol.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Ver</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                                @permiso('crear_rol')
                                    <!--begin:Menu item-->
                                    <div class="menu-item">
                                        <!--begin:Menu link-->
                                        <a class="{{request()->routeIs('rol.create') ? 'menu-link active' : 'menu-link' }}"
                                            href="{{ route('rol.create') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet"></span>
                                            </span>
                                            <span class="menu-title">Crear</span>
                                        </a>
                                        <!--end:Menu link-->
                                    </div>
                                    <!--end:Menu item-->
                                @endpermiso
                            </div><!--end:Menu sub-->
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
