<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: MetronicProduct Version: 8.2.6
Purchase: https://1.envato.market/EA4JP
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html lang="en">
<!--begin::Head-->

<head>

    <title>@yield('title')</title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />
    @yield('meta')
    <link rel="canonical" href="http://preview.keenthemes.comdashboards/ecommerce.html" />
    <link rel="shortcut icon" href="{{ asset('media/logos/favicon.ico') }}" />
    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Vendor Stylesheets(used for this page only)-->
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('plugins/custom/vis-timeline/vis-timeline.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    <script>
        // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }
    </script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default"
    data-kt-app-page-loading-enabled="true" data-kt-app-page-loading="on" data-kt-app-sidebar-minimize="on">
    <!--begin::Page loading(append to body)-->
    <div class="page-loader flex-column">
        <img alt="Logo" class="theme-light-show max-h-50px" src="{{ asset('media/logos/ventapro_light.svg') }}">
        <img alt="Logo" class="theme-dark-show max-h-50px" src="{{ asset('media/logos/ventapro.svg') }}">

        <div class="d-flex align-items-center mt-5">
            <span class="spinner-border text-primary" role="status"></span>
            <span class="text-muted fs-6 fw-semibold ms-5"> Cargando ...</span>
        </div>
    </div>
    <!--end::Page loading-->
    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <!--end::Theme mode setup on page load-->
    <!--begin::App-->
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <!--begin::Page-->
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <!--begin::Header-->
            @include('layouts.administrator_header')
            <!--end::Header-->
            <!--begin::Wrapper-->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <!--begin::Sidebar-->
                @include('layouts.administrator_sidebar')
                <!--end::Sidebar-->
                <!--begin::Main-->
                @yield('content')

                <!--end:::Main-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!--end::App-->
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    text: `{!! implode('<br>', $errors->all()) !!}`,
                    icon: "error",
                    buttonsStyling: true,
                    confirmButtonText: "¡Ok lo tengo!",
                    customClass: {
                        confirmButton: "btn btn-light-primary",
                    }
                });
            });
        </script>
    @endif

    @if (session('Error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    text: "{{ session('Error') }}",
                    icon: "error",
                    buttonsStyling: true,
                    confirmButtonText: "¡Ok lo tengo!",
                    customClass: {
                        confirmButton: "btn btn-light-primary",
                    }
                });
            });
        </script>
    @endif

    @if (session('Success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    text: "{{ session('Success') }}",
                    icon: "success",
                    buttonsStyling: false,
                    confirmButtonText: "¡Ok lo tengo!",
                    customClass: {
                        confirmButton: "btn btn-light-primary",
                    }
                });
            });
        </script>
    @endif
    @php
        use Illuminate\Support\Facades\DB;

        $records = DB::select('CALL sp_view_registro()');

    @endphp
    @permiso('ver_registro')
    <!--begin::Activities drawer-->
    <div id="kt_activities" class="bg-body" data-kt-drawer="true" data-kt-drawer-name="activities"
        data-kt-drawer-activate="true" data-kt-drawer-overlay="true"
        data-kt-drawer-width="{default:'300px', 'lg': '400px'}" data-kt-drawer-direction="end"
        data-kt-drawer-toggle="#kt_activities_toggle" data-kt-drawer-close="#kt_activities_close">
        <div class="card shadow-none border-0 rounded-0">
            <!--begin::Header-->
            <div class="card-header" id="kt_activities_header">
                <h3 class="card-title fw-bold text-gray-900">Registros de actividad</h3>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary me-n5"
                        id="kt_activities_close">
                        <i class="ki-duotone ki-cross fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                </div>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body position-relative" id="kt_activities_body">
                <!--begin::Content-->
                <div id="kt_activities_scroll" class="position-relative scroll-y me-n5 pe-5" data-kt-scroll="true"
                    data-kt-scroll-height="auto" data-kt-scroll-wrappers="#kt_activities_body"
                    data-kt-scroll-dependencies="#kt_activities_header, #kt_activities_footer"
                    data-kt-scroll-offset="5px">
                    <!--begin::Timeline items-->
                    <div class="timeline timeline-border-dashed">
                        @foreach ($records as $record)
                            <!--begin::Timeline item-->
                            <div class="timeline-item">
                                <!--begin::Timeline line-->
                                <div class="timeline-line"></div>
                                <!--end::Timeline line-->
                                <!--begin::Timeline icon-->
                                <div class="timeline-icon me-4">
                                    <i class="ki-duotone {{ $record->icono }} fs-2 text-gray-500">
                                        @for ($i = 1; $i <= $record->paths; $i++)
                                            <span class="path{{ $i }}"></span>
                                        @endfor
                                    </i>
                                </div>
                                <!--end::Timeline icon-->
                                <!--begin::Timeline content-->
                                <div class="timeline-content mb-10 mt-n1">
                                    <!--begin::Timeline heading-->
                                    <div class="overflow-auto pe-3">
                                        <!--begin::Title-->
                                        <div class="fs-5 fw-semibold mb-2">{{$record->modulo}}: {{$record->accion}}</div>
                                        <!--end::Title-->
                                        <!--begin::Description-->
                                        <div class="d-flex align-items-center mt-1 fs-6">
                                            <!--begin::Info-->
                                            <div class="text-muted me-2 fs-7">Hecho a las {{$record->creado_en}} por</div>
                                            <!--end::Info-->
                                            <!--begin::User-->
                                            <div class="symbol symbol-circle symbol-25px" data-bs-toggle="tooltip"
                                                data-bs-boundary="window" data-bs-placement="top"
                                                title="{{$record->nombre}} {{$record->apellido_paterno}}">
                                                <img src="{{ asset('storage/' . $record->imagen) }}" alt="img" />
                                            </div>
                                            <!--end::User-->
                                        </div>
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Timeline heading-->
                                </div>
                                <!--end::Timeline content-->
                            </div>
                            <!--end::Timeline item-->
                        @endforeach
                    </div>
                    <!--end::Timeline items-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer py-5 text-center" id="kt_activities_footer">
                <a href="{{route('register.index')}}" class="btn btn-bg-body text-primary">Ver todas las actividades
                    <i class="ki-duotone ki-arrow-right fs-3 text-primary">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i></a>
            </div>
            <!--end::Footer-->
        </div>
    </div>
    <!--end::Activities drawer-->
    @endpermiso
    <!--begin::Scrolltop-->
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
    </div>
    <!--end::Scrolltop-->
    @php
        $app_categories = DB::select('CALL sp_view_Categoria()');
        $app_products = DB::select('CALL sp_view_producto()');
        $app_brands = DB::select('CALL sp_view_marca()');
        $app_presentations = DB::select('CALL sp_view_unidad_medida()');
        $app_providers = DB::select('CALL sp_view_proveedor()');
        $app_purchaseorders = DB::select('CALL sp_view_orden_compra()');
        $app_purchases = DB::select('CALL sp_view_compra()');
        $app_customers = DB::select('CALL sp_view_cliente()');
        $app_sales = DB::select('CALL sp_view_venta()');

        $id_actor = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_actor]);
        $user = $users[0];
        $user_id_empleado = $user->id_empleado;
        $app_employees = DB::select('CALL sp_view_empleado(?)', [$user_id_empleado]);

        $id_usuario = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_usuario]);
        $user = $users[0];
        $user_id_actor = $user->id_actor;
        $user_id_rol_usuario = $user->id_rol_usuario;

        $app_users = DB::select('CALL sp_view_usuario(?)', [$user_id_actor]);

        $app_roles = DB::select('CALL sp_view_rol(?)', [$user_id_rol_usuario]);


    @endphp
    <!--begin::Javascript-->
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="{{ asset('plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="{{ asset('plugins/custom/fslightbox/fslightbox.bundle.js') }}"></script>
    <script src="{{ asset('plugins/custom/formrepeater/formrepeater.bundle.js') }}"></script>
    <script>
        var KTLayoutSearch_header = function() {
            var searchWrapper, mainPanel, resultsPanel, emptyPanel;
            var preferencesPanel, preferencesButton, preferencesClose;
            var advancedPanel, advancedButton, advancedCancel;
            var searchInstance;

            // Ejemplo de datos a buscar (puedes reemplazar por tus datos reales)
            const items = [
                {
                    name: "Comercio",
                    url: "{{ route('dashboard.index') }}",
                    description: 'Ver',
                    icon: 'ki-element-11',
                    paths: 4,
                    category: 'Inicio',
                    image: null
                },
                @permiso('ver_pos')
                    {
                        name: "POS",
                        url: "{{ route('pos.index') }}",
                        description: 'Ver',
                        icon: 'ki-handcart',
                        paths: 0,
                        category: 'Inicio',
                        image: null
                    },
                @endpermiso
                @permiso('ver_perfil')
                    {
                        name: "Perfil",
                        url: "{{ route('profile.index') }}",
                        description: 'Ver',
                        icon: 'ki-address-book',
                        paths: 3,
                        category: 'Inicio',
                        image: null
                    },
                @endpermiso
                @permiso('editar_perfil')
                    {
                        name: "Editar perfil",
                        url: "{{ route('profile.setting') }}",
                        description: 'Editar',
                        icon: 'ki-message-edit',
                        paths: 2,
                        category: 'Inicio',
                        image: null
                    },
                @endpermiso
                @permiso('ver_categoria')
                    {
                        name: "Categorias",
                        url: "{{ route('category.index') }}",
                        description: 'Ver',
                        icon: 'ki-price-tag',
                        paths: 3,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('crear_categoria')
                    {
                        name: "Crear categorias",
                        url: "{{ route('category.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('ver_producto')
                    {
                        name: "Productos",
                        url: "{{ route('product.index') }}",
                        description: 'Ver',
                        icon: 'ki-package',
                        paths: 3,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('crear_producto')
                    {
                        name: "Crear productos",
                        url: "{{ route('product.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('ver_marca')
                    {
                        name: "Marcas",
                        url: "{{ route('brand.index') }}",
                        description: 'Ver',
                        icon: 'ki-barcode',
                        paths: 8,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('crear_marca')
                    {
                        name: "Crear marcas",
                        url: "{{ route('brand.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('ver_presentacion')
                    {
                        name: "Presentaciones",
                        url: "{{ route('presentation.index') }}",
                        description: 'Ver',
                        icon: 'ki-lots-shopping',
                        paths: 8,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('crear_presentacion')
                    {
                        name: "Crear presentaciones",
                        url: "{{ route('presentation.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Inventario',
                        image: null
                    },
                @endpermiso
                @permiso('ver_proveedor')
                    {
                        name: "Proveedores",
                        url: "{{ route('provider.index') }}",
                        description: 'Ver',
                        icon: 'ki-truck',
                        paths: 5,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('crear_proveedor_natural')
                    {
                        name: "Crear proveedores natural",
                        url: "{{ route('provider.natural.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('crear_proveedor_legal')
                    {
                        name: "Crear proveedores legal",
                        url: "{{ route('provider.legal.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('ver_orden_compra')
                    {
                        name: "Ordenes de compras",
                        url: "{{ route('purchase.order.index') }}",
                        description: 'Ver',
                        icon: 'ki-courier',
                        paths: 3,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('crear_orden_compra')
                    {
                        name: "Crear ordenes de compras",
                        url: "{{ route('purchase.order.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('ver_compra')
                    {
                        name: "Compras",
                        url: "{{ route('purchase.index') }}",
                        description: 'Ver',
                        icon: 'ki-delivery-3',
                        paths: 3,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('crear_compra')
                    {
                        name: "Crear compras",
                        url: "{{ route('purchase.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Compra',
                        image: null
                    },
                @endpermiso
                @permiso('ver_cliente')
                    {
                        name: "Clientes",
                        url: "{{ route('customer.index') }}",
                        description: 'Ver',
                        icon: 'ki-people',
                        paths: 5,
                        category: 'Venta',
                        image: null
                    },
                @endpermiso
                @permiso('crear_cliente_natural')
                    {
                        name: "Crear clientes natural",
                        url: "{{ route('customer.natural.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Venta',
                        image: null
                    },
                @endpermiso
                @permiso('crear_cliente_legal')
                    {
                        name: "Crear clientes legal",
                        url: "{{ route('customer.legal.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Venta',
                        image: null
                    },
                @endpermiso
                @permiso('ver_venta')
                    {
                        name: "Ventas",
                        url: "{{ route('sale.index') }}",
                        description: 'Ver',
                        icon: 'ki-basket',
                        paths: 4,
                        category: 'Venta',
                        image: null
                    },
                @endpermiso
                @permiso('crear_venta')
                    {
                        name: "Crear ventas",
                        url: "{{ route('sale.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Venta',
                        image: null
                    },
                @endpermiso
                @permiso('ver_cardex')
                    {
                        name: "Cardex",
                        url: "{{ route('kardex.index') }}",
                        description: 'Ver',
                        icon: 'ki-arrow-right-left',
                        paths: 2,
                        category: 'Movimiento',
                        image: null
                    },
                @endpermiso
                @permiso('ver_ajuste')
                    {
                        name: "Ajustes",
                        url: "{{ route('setting.index') }}",
                        description: 'Ver',
                        icon: 'ki-setting-2',
                        paths: 2,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('ver_empleado')
                    {
                        name: "Empleados",
                        url: "{{ route('employee.index') }}",
                        description: 'Ver',
                        icon: 'ki-profile-user',
                        paths: 4,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('crear_empleado')
                    {
                        name: "Crear empleados",
                        url: "{{ route('employee.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('ver_usuario')
                    {
                        name: "Usuarios",
                        url: "{{ route('user.index') }}",
                        description: 'Ver',
                        icon: 'ki-user',
                        paths: 2,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('crear_usuario')
                    {
                        name: "Crear usuario",
                        url: "{{ route('user.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('ver_rol')
                    {
                        name: "Roles",
                        url: "{{ route('rol.index') }}",
                        description: 'Ver',
                        icon: 'ki-user-tick',
                        paths: 3,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('crear_rol')
                    {
                        name: "Crear rol",
                        url: "{{ route('rol.create') }}",
                        description: 'Crear',
                        icon: 'ki-add-item',
                        paths: 3,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('ver_permiso')
                    {
                        name: "Permisos",
                        url: "{{ route('permission.index') }}",
                        description: 'Ver',
                        icon: 'ki-key',
                        paths: 2,
                        category: 'Otro',
                        image: null
                    },
                @endpermiso
                @permiso('editar_categoria')
                    @foreach ($app_categories as $app_category)
                        {
                            name: "{{ $app_category->nombre_categoria }}",
                            url: "{{ route('category.edit', $app_category->id_categoria) }}",
                            description: '{{ \Illuminate\Support\Str::limit($app_category->descripcion, 30) }}',
                            icon: null,
                            paths: null,
                            category: 'Categorias',
                            image: '{{ asset('storage/' . $app_category->imagen) }}',
                            imagen: '{{ $app_category->imagen }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_producto')
                    @foreach ($app_products as $app_product)
                        {
                            name: "{{ $app_product->nombre_producto }}",
                            url: "{{ route('product.edit', $app_product->id_producto) }}",
                            description: '{{ $app_product->sku }}',
                            icon: null,
                            paths: null,
                            category: 'Productos',
                            image: '{{ asset('storage/' . $app_product->imagen) }}',
                            imagen: '{{ $app_product->imagen }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_marca')
                    @foreach ($app_brands as $app_brand)
                        {
                            name: "{{ $app_brand->nombre_marca }}",
                            url: "{{ route('brand.edit', $app_brand->id_marca) }}",
                            description: '{{ \Illuminate\Support\Str::limit($app_brand->descripcion, 30) }}',
                            icon: 'ki-pencil',
                            paths: 2,
                            category: 'Marcas',
                            image: null
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_presentacion')
                    @foreach ($app_presentations as $app_presentation)
                        {
                            name: "{{ $app_presentation->unidad_medida }}",
                            url: "{{ route('presentation.edit', $app_presentation->id_unidad_medida) }}",
                            description: '{{ \Illuminate\Support\Str::limit($app_presentation->descripcion, 30) }}',
                            icon: 'ki-pencil',
                            paths: 2,
                            category: 'Presentaciones',
                            image: null
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_proveedor')
                    @foreach ($app_providers as $app_provider)
                        @if($app_provider->tipo_proveedor == 1)
                            {
                                name: "{{ $app_provider->nombre }}",
                                url: "{{ route('provider.natural.edit', $app_provider->id_proveedor) }}",
                                description: "{{ $app_provider->numero_documento }}",
                                icon: null,
                                paths: null,
                                category: "Proveedores",
                                image: "{{ asset('storage/' . $app_provider->pena_imagen) }}"
                            },
                        @else
                            {
                                name: "{{ $app_provider->nombre_comercial }}",
                                url: "{{ route('provider.legal.edit', $app_provider->id_proveedor) }}",
                                description: "{{ $app_provider->numero_documento }}",
                                icon: null,
                                paths: null,
                                category: "Proveedores",
                                image: "{{ asset('storage/' . $app_provider->peju_imagen) }}"
                            },
                        @endif
                    @endforeach
                @endpermiso
                @permiso('editar_orden_compra')
                    @foreach ($app_purchaseorders as $app_purchaseorder)
                        {
                            name: "{{$app_purchaseorder->serie}}-{{ str_pad($app_purchaseorder->numero_comprobante, 7, '0', STR_PAD_LEFT) }}",
                            url: "{{ route('purchase.order.edit', $app_purchaseorder->id_compra) }}",
                            description: '{{ $app_purchaseorder->nombre_comprobante }}',
                            icon: null,
                            paths: null,
                            category: 'Ordenes de compras',
                            image: '{{ asset('storage/' . $app_purchaseorder->imagen_visible) }}',
                            imagen: '{{ $app_purchaseorder->imagen_visible }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_compra')
                    @foreach ($app_purchases as $app_purchase)
                        {
                            name: "{{$app_purchase->serie}}-{{ str_pad($app_purchase->numero_comprobante, 7, '0', STR_PAD_LEFT) }}",
                            url: "{{ route('purchase.order.edit', $app_purchase->id_compra) }}",
                            description: '{{ $app_purchase->nombre_comprobante }}',
                            icon: null,
                            paths: null,
                            category: 'Compras',
                            image: '{{ asset('storage/' . $app_purchase->imagen_visible) }}',
                            imagen: '{{ $app_purchase->imagen_visible }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_cliente')
                    @foreach ($app_customers as $app_customer)
                        @if($app_customer->tipo_cliente == 1)
                            {
                                name: "{{ $app_customer->nombre }}",
                                url: "{{ route('customer.natural.edit', $app_customer->id_cliente) }}",
                                description: "{{ $app_customer->numero_documento }}",
                                icon: null,
                                paths: null,
                                category: "Clientes",
                                image: "{{ asset('storage/' . $app_customer->pena_imagen) }}"
                            },
                        @else
                            {
                                name: "{{ $app_customer->nombre_comercial }}",
                                url: "{{ route('customer.legal.edit', $app_customer->id_cliente) }}",
                                description: "{{ $app_customer->numero_documento }}",
                                icon: null,
                                paths: null,
                                category: "Clientes",
                                image: "{{ asset('storage/' . $app_customer->peju_imagen) }}"
                            },
                        @endif
                    @endforeach
                @endpermiso
                @permiso('editar_venta')
                    @foreach ($app_sales as $app_sale)
                        {
                            name: "{{$app_sale->serie}}-{{ str_pad($app_sale->numero_comprobante, 7, '0', STR_PAD_LEFT) }}",
                            url: "{{ route('sale.edit', $app_sale->id_venta) }}",
                            description: '{{ $app_sale->nombre_comprobante }}',
                            icon: null,
                            paths: null,
                            category: 'Ventas',
                            image: '{{ asset('storage/' . $app_sale->imagen_visible) }}',
                            imagen: '{{ $app_sale->imagen_visible }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_empleado')
                    @foreach ($app_employees as $app_employee)
                        {
                            name: "{{ $app_employee->nombre }}",
                            url: "{{ route('employee.edit', $app_employee->id_empleado) }}",
                            description: '{{ $app_employee->numero_documento }}',
                            icon: null,
                            paths: null,
                            category: 'Empleados',
                            image: '{{ asset('storage/' . $app_employee->pena_imagen) }}',
                            imagen: '{{ $app_employee->pena_imagen }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_usuario')
                    @foreach ($app_users as $app_user)
                        {
                            name: "{{ $app_user->usuario }}",
                            url: "{{ route('employee.edit', $app_user->id_usuario) }}",
                            description: '{{ $app_user->nombre_rol_usuario }}',
                            icon: null,
                            paths: null,
                            category: 'Usuarios',
                            image: '{{ asset('storage/' . $app_user->pena_imagen) }}',
                            imagen: '{{ $app_user->pena_imagen }}'
                        },
                    @endforeach
                @endpermiso
                @permiso('editar_rol')
                    @foreach ($app_roles as $app_rol)
                        {
                            name: "{{ $app_rol->nombre_rol_usuario }}",
                            url: "{{ route('employee.edit', $app_rol->id_rol_usuario) }}",
                            description: 'Editar',
                            icon: 'ki-pencil',
                            paths: 2,
                            category: 'Roles',
                            image: null
                        },
                    @endforeach
                @endpermiso
            ];
            var handleSearchProcess = function(event) {
                const query = event.inputElement.value.trim().toLowerCase();
                mainPanel.classList.add("d-none");

                const filtered = items.filter(po =>
                    po.name.toLowerCase().includes(query) ||
                    po.description.toLowerCase().includes(query) ||
                    po.category.toLowerCase().includes(query)
                );

                const resultsContainer = resultsPanel.querySelector('.scroll-y');
                resultsContainer.innerHTML = '';

                if (filtered.length === 0) {
                    resultsPanel.classList.add("d-none");
                    emptyPanel.classList.remove("d-none");
                } else {
                    resultsPanel.classList.remove("d-none");
                    emptyPanel.classList.add("d-none");

                    // Agrupar por categoría
                    const grouped = new Map();
                    filtered.forEach(po => {
                        if (!grouped.has(po.category)) {
                            grouped.set(po.category, []);
                        }
                        grouped.get(po.category).push(po);
                    });

                    // Renderizar por grupo
                    grouped.forEach((groupItems, category) => {
                        const categoryTitle = document.createElement('h3');
                        categoryTitle.className = 'fs-5 text-muted m-0 pb-5';
                        categoryTitle.setAttribute('data-kt-search-element', 'category-title');
                        categoryTitle.textContent = category;
                        resultsContainer.appendChild(categoryTitle);

                        groupItems.forEach(po => {
                            const item = document.createElement('a');
                            const primeraLetra = po.name.charAt(0);
                            let pathsHTML = '';
                            for (let i = 1; i <= po.paths; i++) {
                                pathsHTML += `<span class="path${i}"></span>`;
                            }

                            let symbolContent = '';
                            if (po.icon) {
                                symbolContent = `
                                <span class="symbol-label bg-light-primary">
                                    <i class="ki-duotone ${po.icon} fs-2 text-primary">
                                        ${pathsHTML}
                                    </i>
                                </span>
                            `;
                            } else if (po.image) {
                                if (po.imagen == '') {
                                    symbolContent = `
                                    <div class="symbol symbol-25px">
                                        <div class="symbol-label fs-2 fw-semibold bg-light-primary text-primary">${primeraLetra}</div>
                                    </div>
                                    `;
                                }
                                else {
                                    symbolContent = `
                                    <span class="symbol-label bg-light">
                                        <img src="${po.image}" alt="${po.name}" class="w-100 h-100 object-fit-cover" />
                                    </span>`;
                                }
                            }
                            if (po.description){
                                descriptionContent = po.description;
                            }
                            else {
                                descriptionContent = 'No disponible';
                            }

                            item.className =
                                'd-flex text-gray-900 text-hover-primary align-items-center mb-5';
                            item.href = '#';
                            item.innerHTML = `
                                <div class="d-flex align-items-center mb-5">
                                    <div class="symbol symbol-40px me-4">
                                        ${symbolContent}
                                    </div>
                                    <div class="d-flex flex-column">
                                        <a href="${po.url}" class="fs-6 text-gray-800 text-hover-primary fw-semibold">${po.name}</a>
                                        <span class="fs-7 text-muted fw-semibold">${descriptionContent}</span>
                                    </div>
                                </div>
                            `;
                            resultsContainer.appendChild(item);
                        });
                    });
                }

                event.complete(); // Finaliza la búsqueda
            };

            var handleSearchClear = function() {
                mainPanel.classList.remove("d-none");
                resultsPanel.classList.add("d-none");
                emptyPanel.classList.add("d-none");
            };


            return {
                init: function() {
                    var root = document.querySelector("#kt_header_search_header");

                    if (root) {
                        searchWrapper = root.querySelector('[data-kt-search-element="wrapper"]');
                        mainPanel = root.querySelector('[data-kt-search-element="main"]');
                        resultsPanel = root.querySelector('[data-kt-search-element="results"]');
                        emptyPanel = root.querySelector('[data-kt-search-element="empty"]');
                        preferencesPanel = root.querySelector('[data-kt-search-element="preferences"]');
                        preferencesButton = root.querySelector('[data-kt-search-element="preferences-show"]');
                        preferencesClose = root.querySelector('[data-kt-search-element="preferences-dismiss"]');
                        advancedPanel = root.querySelector('[data-kt-search-element="advanced-options-form"]');
                        advancedButton = root.querySelector(
                            '[data-kt-search-element="advanced-options-form-show"]');
                        advancedCancel = root.querySelector(
                            '[data-kt-search-element="advanced-options-form-cancel"]');

                        searchInstance = new KTSearch(root);
                        searchInstance.on("kt.search.process", handleSearchProcess);
                        searchInstance.on("kt.search.clear", handleSearchClear);

                        // Preferencias
                        if (preferencesPanel) {
                            preferencesButton?.addEventListener("click", function() {
                                searchWrapper.classList.add("d-none");
                                preferencesPanel.classList.remove("d-none");
                            });

                            preferencesClose?.addEventListener("click", function() {
                                searchWrapper.classList.remove("d-none");
                                preferencesPanel.classList.add("d-none");
                            });
                        }

                        // Opciones avanzadas
                        if (advancedPanel) {
                            advancedButton?.addEventListener("click", function() {
                                searchWrapper.classList.add("d-none");
                                advancedPanel.classList.remove("d-none");
                            });

                            advancedCancel?.addEventListener("click", function() {
                                searchWrapper.classList.remove("d-none");
                                advancedPanel.classList.add("d-none");
                            });
                        }
                    }
                }
            };
        }();

        KTUtil.onDOMContentLoaded((function() {
            KTLayoutSearch_header.init()
        }));
    </script>
    <!--end::Global Javascript Bundle-->
    @stack('scripts')
    <!--end::Javascript-->

</body>
<!--end::Body-->

</html>
