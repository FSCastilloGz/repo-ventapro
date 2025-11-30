@extends('dashboard.app')
@section('title', 'Panel')

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <!--begin::Toolbar container-->
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                            Comercio</h1>
                        <!--end::Title-->
                        <!--begin::Breadcrumb-->
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('dashboard.index') }}" class="text-muted text-hover-primary">Hogar</a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">Inicio</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                    <!--begin::Actions-->
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <!--begin::Secondary button-->
                        @permiso('ver_venta')
                        <a href="{{ route('sale.index') }}" class="btn btn-sm fw-bold btn-secondary">Administrar Ventas</a>
                        @endpermiso
                        <!--end::Secondary button-->
                        <!--begin::Primary button-->
                        @permiso('crear_producto')
                        <a href="{{ route('product.create') }}" class="btn btn-sm fw-bold btn-light-success">Agregar Producto</a>
                        @endpermiso
                        <!--end::Primary button-->
                    </div>
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!--begin::Row-->
                    <div class="row gy-5 g-xl-10">
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90 mb-xl-10 bg-light-primary">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-primary me-2 lh-1 ls-n2" data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_clientes }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-people fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Clientes</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        @permiso('ver_cliente')
                                            <a href="{{ route('customer.index') }}" class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-primary">
                                                <i class="ki-duotone ki-eye fs-5 me-1"></i>
                                                Ver más
                                            </a>
                                            <div class="text-gray-700">
                                                <i class="fas fa-angle-right fs-5"></i>
                                            </div>
                                        @else
                                            <span class="text-muted fs-6">Sin acceso</span>
                                        @endpermiso
                                    </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90  mb-xl-10 bg-light-info">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-info me-2 lh-1 ls-n2" data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_compras }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-delivery-3 fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Compras</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_compra')
                                    <a href="{{ route('purchase.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-info">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90 mb-5 mb-xl-10 bg-light-dark">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-gray-500 me-2 lh-1 ls-n2"
                                                data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_categorias }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-price-tag fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Categorias</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_categoria')
                                    <a href="{{ route('category.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-dark">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90 mb-5 mb-xl-10 bg-light-warning">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-warning me-2 lh-1 ls-n2"
                                                data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_marcas }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-barcode fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                                <span class="path6"></span>
                                                <span class="path7"></span>
                                                <span class="path8"></span>

                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Marcas</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_marca')
                                    <a href="{{ route('brand.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-warning">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->

                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                    <!--begin::Row-->
                    <div class="row gy-5 g-xl-10">
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90  mb-xl-10 bg-light-danger">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-danger me-2 lh-1 ls-n2"
                                                data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_proveedores }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-truck fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>

                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Proveedores</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_proveedor')
                                    <a href="{{ route('provider.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-danger">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90  mb-xl-10 bg-light-warning">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-warning me-2 lh-1 ls-n2"
                                                data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_ventas }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-basket fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>

                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Ventas</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_venta')
                                    <a href="{{ route('sale.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-warning">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90 mb-5 mb-xl-10 bg-light-success">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-success me-2 lh-1 ls-n2"
                                                data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_productos }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-package fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Producto</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_producto')
                                    <a href="{{ route('product.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-success">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-3 col-lg-6 col-xl-6 col-xxl-3 ">
                            <!--begin::Card widget 4-->
                            <div class="card card-flush h-md-90 mb-5 mb-xl-10 bg-light-primary">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span class="fs-2hx fw-bold text-primary me-2 lh-1 ls-n2"
                                                data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_presentaciones }}">0</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Subtitle-->
                                        <div class="d-flex align-items-center pt-2">
                                            <i class="ki-duotone ki-lots-shopping fs-2 text-gray-700 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                                <span class="path6"></span>
                                                <span class="path7"></span>
                                                <span class="path8"></span>
                                            </i>
                                            <span class="fw-semibold text-gray-700 fs-6">Presentaciones</span>
                                        </div>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Card footer-->
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    @permiso('ver_presentacion')
                                    <a href="{{ route('presentation.index') }}"
                                        class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-primary">
                                        <i class="ki-duotone ki-eye fs-5 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Ver más
                                    </a>
                                    <div class="text-gray-700">
                                        <i class="fas fa-angle-right fs-5"></i>
                                    </div>
                                    @else
                                    <span class="text-muted fs-6">Sin acceso</span>
                                    @endpermiso
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Card widget 4-->

                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                    <!--begin::Row-->
                    <div class="row gx-5 gx-xl-10 mb-xl-10">
                        <!--begin::Col-->
                        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-10">
                            <!--begin::Chart widget 5-->
                            <div class="card card-flush h-md-100">
                                <!--begin::Header-->
                                <div class="card-header flex-nowrap pt-5">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-900">Categorías de mayor venta
                                            mensual</span>
                                    </h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-5 ps-6">
                                    <div id="kt_charts_widget_5" class="min-h-auto"></div>
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Chart widget 5-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-10">
                            <!--begin::Card widget 6-->
                            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">
                                        <!--begin::Info-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Currency-->
                                            <span class="fs-4 fw-semibold text-gray-500 me-1 align-self-start">S/.</span>
                                            <!--end::Currency-->
                                            <!--begin::Amount-->
                                            <span
                                                class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">{{ $valor }}</span>
                                            <!--end::Amount-->
                                        </div>
                                        <!--end::Info-->
                                        <!--begin::Subtitle-->
                                        <span class="text-gray-500 pt-1 fw-semibold fs-6">Ventas promedio ultimos 7
                                            dias</span>
                                        <!--end::Subtitle-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Card body-->
                                <div class="card-body d-flex align-items-end px-0 pb-0">
                                    <!--begin::Chart-->
                                    <div id="kt_card_widget_6_chart" class="w-100" style="height: 100px"></div>
                                    <!--end::Chart-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card widget 6-->
                            <!--begin::Card widget 7-->
                            <div class="card card-flush h-md-50 mb-xl-10">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <div class="card-title d-flex flex-column">

                                        <!--begin::Clientes nuevos-->
                                        <span
                                            class="fs-2hx fw-bold text-gray-900 lh-1">{{ $total_nuevos_clientes }}</span>
                                        <span class="text-gray-500 pt-1 fw-semibold fs-6 mb-20">Nuevos clientes este
                                            mes</span>
                                        <!--end::Clientes nuevos-->

                                        <!--begin::Órdenes-->
                                        <div class="d-flex align-items-center">
                                            <span
                                                class="fs-2hx fw-bold text-gray-900 me-2 lh-1">{{ $total_compras_mes }}</span>
                                        </div>
                                        <span class="text-gray-500 pt-1 fw-semibold fs-6">Órdenes de compra de este
                                            mes</span>
                                        <!--end::Órdenes-->

                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                            </div>
                            <!--end::Card widget 7-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-lg-12 col-xl-12 col-xxl-6 mb-5 mb-xl-0">
                            <!--begin::Chart widget 3-->
                            <div class="card card-flush overflow-hidden h-md-100">
                                <!--begin::Header-->
                                <div class="card-header py-5">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-900">Ventas de este mes</span>
                                    </h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Card body-->
                                <div class="card-body d-flex justify-content-between flex-column pb-1 px-0">
                                    <!--begin::Statistics-->
                                    <div class="px-9 mb-5">
                                        <!--begin::Statistics-->
                                        <div class="d-flex mb-2">
                                            <span class="fs-4 fw-semibold text-gray-500 me-1">S/.</span>
                                            <span
                                                class="fs-2hx fw-bold text-gray-800 me-2 lh-1 ls-n2">{{ $valor_total }}</span>
                                        </div>
                                        <!--end::Statistics-->
                                        <!--begin::Description-->
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Statistics-->
                                    <!--begin::Chart-->
                                    <div id="kt_charts_widget_3" class="min-h-auto ps-4 pe-6" style="height: 300px">
                                    </div>
                                    <!--end::Chart-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Chart widget 3-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                    <!--begin::Row-->
                    <div class="row gy-5 g-xl-10">
                        <!--begin::Col-->
                        <div class="col-xl-4">
                            <div class="card card-flush h-md-100">
                                <!--begin::Header-->
                                <div class="card-header pt-7">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-800">Productos de venta más
                                            vendida</span>
                                    </h3>
                                    <!--end::Title-->

                                    <!--begin::Toolbar-->
                                    <!--end::Toolbar-->
                                </div>
                                <!--end::Header-->

                                <!--begin::Body-->
                                <div class="card-body pt-4">
                                    <!--begin::Table container-->
                                    <div class="table-responsive">
                                        <!--begin::Table-->
                                        <table class="table table-row-dashed align-middle gs-0 gy-4 my-0">
                                            <!--begin::Table head-->
                                            <thead>
                                                <tr class="fs-7 fw-bold text-gray-500 border-bottom-0">
                                                    <th class="p-0 w-50px pb-1">ARTÍCULO</th>
                                                    <th class="ps-0 min-w-140px"></th>
                                                    <th class="text-end min-w-140px p-0 pb-1">PRECIO TOTAL</th>
                                                </tr>
                                            </thead>
                                            <!--end::Table head-->

                                            <!--begin::Table body-->
                                            <tbody>
                                                @foreach ($productos_top as $producto)
                                                    <tr>
                                                        <td>
                                                            @if ($producto->imagen)
                                                                
                                                            <img src="{{ asset('storage/' . $producto->imagen) }}"
                                                                class="w-50px" alt="">
                                                            @else
                                                            <div class="symbol w-50px symbol-50px overflow-hidden me-3">
                                                                <a @permiso('editar_producto') href="{{ route('product.edit', $producto->id_producto) }}" @endpermiso>
                                                                    <div
                                                                        class="symbol-label fs-3 bg-light-danger text-danger">
                                                                        {{ substr($producto->nombre_producto, 0, 1) }} </div>
                                                                </a>
                                                            </div>
                                                                
                                                            @endif
                                                        </td>
                                                        <td class="ps-0">
                                                            <a 
                                                            @permiso('editar_producto')
                                                            href="{{ route('product.edit', $producto->id_producto) }}"
                                                            @endpermiso
                                                                class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6 text-start pe-0">
                                                                {{ $producto->nombre_producto }}
                                                            </a>
                                                            <span
                                                                class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">
                                                                Vendidos: {{ $producto->total_vendido }}
                                                            </span>
                                                            <span
                                                                class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">
                                                                SKU: {{ $producto->sku }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="text-gray-800 fw-bold d-block fs-6 ps-0 text-end">
                                                                S/ {{ number_format($producto->precio, 2) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <!--end::Table body-->
                                        </table>
                                    </div>
                                    <!--end::Table-->
                                </div>
                                <!--end::Body-->
                            </div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-xl-8">
                            <!--begin::Table Widget 5-->
                            <div class="card card-flush h-xl-100">
                                <!--begin::Card header-->
                                <div class="card-header pt-7">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-900">Informe de stock</span>
                                    </h3>
                                    <!--end::Title-->
                                    <!--begin::Actions-->
                                    <div class="card-toolbar">
                                        <!--begin::Filters-->
                                        <div class="d-flex flex-stack flex-wrap gap-4">
                                            <!--begin::Destination-->
                                            <div class="d-flex align-items-center fw-bold">
                                                <!--begin::Label-->
                                                <div class="text-muted fs-7 me-2">Categoría</div>
                                                <!--end::Label-->
                                                <!--begin::Select-->
                                                <select
                                                    class="form-select form-select-transparent text-gray-900 fs-7 lh-1 fw-bold py-0 ps-3 w-auto "
                                                    data-control="select2" data-hide-search="true"
                                                    data-dropdown-css-class="w-150px"
                                                    data-kt-table-widget-5="filter_categoria"
                                                    data-placeholder="Seleccione una opción">
                                                    <option></option>
                                                    <option value="Show All" selected="selected">Mostrar todo</option>
                                                    @foreach ($active_categories as $active_category)
                                                        <option value="{{ $active_category->id_categoria }}">
                                                            {{ $active_category->nombre_categoria }}</option>
                                                    @endforeach
                                                </select>
                                                <!--end::Select-->
                                            </div>
                                            <!--end::Destination-->
                                            <!--begin::Status-->
                                            <div class="d-flex align-items-center fw-bold">
                                                <!--begin::Label-->
                                                <div class="text-muted fs-7 me-2">Estado</div>
                                                <!--end::Label-->
                                                <!--begin::Select-->
                                                <select
                                                    class="form-select form-select-transparent text-gray-900 fs-7 lh-1 fw-bold py-0 ps-3 w-auto"
                                                    data-control="select2" data-hide-search="true"
                                                    data-dropdown-css-class="w-150px"
                                                    data-placeholder="Seleccione una opción"
                                                    data-kt-table-widget-5="filter_status">
                                                    <option></option>
                                                    <option value="Show All" selected="selected">Mostrar todo</option>
                                                    <option value="En stock">En stock</option>
                                                    <option value="Agotado">Agotado</option>
                                                    <option value="Stock bajo">Stock bajo</option>
                                                </select>
                                                <!--end::Select-->
                                            </div>
                                            <!--end::Status-->
                                            <!--begin::Search-->
                                            @permiso('ver_producto')
                                            <a href="{{ route('product.index') }}" class="btn btn-light-info btn-sm">Ver el stock</a>
                                            @endpermiso
                                            <!--end::Search-->
                                        </div>
                                        <!--begin::Filters-->
                                    </div>
                                    <!--end::Actions-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body">
                                    <!--begin::Table-->
                                    <div class="table-responsive">

                                        <table class="table align-middle table-row-dashed fs-6 gy-3"
                                            id="kt_datatable_example">
                                            <!--begin::Table head-->
                                            <thead>
                                                <!--begin::Table row-->
                                                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                                    <th class="min-w-150px">Artículo</th>
                                                    <th class="text-end pe-3 min-w-100px">SKU de producto</th>
                                                    <th class="text-end pe-3 min-w-150px">Fecha agregada</th>
                                                    <th class="text-end pe-3 min-w-100px">Precio</th>
                                                    <th class="text-end pe-3 min-w-100px">Estado</th>
                                                    <th class="text-end pe-0 min-w-75px">Cantidad</th>
                                                </tr>
                                                <!--end::Table row-->
                                            </thead>
                                            <!--end::Table head-->
                                            <!--begin::Table body-->
                                            <tbody class="fw-bold text-gray-600">
                                                @foreach ($productos as $producto)
                                                    <tr>
                                                        <td data-filter="{{ $producto->id_categoria }}">
                                                            <a @permiso('editar_producto') href="{{ route('product.edit', $producto->id_producto) }}" @endpermiso
                                                                class="text-gray-900 text-hover-primary">
                                                                {{ $producto->nombre_producto }}
                                                            </a>
                                                        </td>
                                                        <td class="text-end">{{ $producto->sku }}</td>
                                                        <td class="text-end">
                                                            {{ \Carbon\Carbon::parse($producto->creado_en)->format('d M, Y') }}
                                                        </td>
                                                        <td class="text-end">S/ {{ number_format($producto->precio, 2) }}
                                                        </td>
                                                        <td class="text-end" data-filter="{{ $producto->estado_stock }}">
                                                            @php
                                                                $badgeClass = match ($producto->estado_stock) {
                                                                    'En stock' => 'badge-light-primary',
                                                                    'Stock bajo' => 'badge-light-warning',
                                                                    'Agotado' => 'badge-light-danger',
                                                                };
                                                            @endphp
                                                            <span
                                                                class="badge py-3 px-4 fs-7 {{ $badgeClass }}">{{ $producto->estado_stock }}</span>
                                                        </td>
                                                        <td class="text-end">
                                                            <span
                                                                class="text-gray-900 fw-bold">{{ $producto->stock_total }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <!--end::Table body-->
                                        </table>
                                    </div>
                                    <!--end::Table-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Table Widget 5-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
        <!--begin::Footer-->
        @include('layouts.administrator_footer')
        <!--end::Footer-->
    </div>
@endsection

@push('scripts')
    <!--begin::Vendors Javascript(used for this page only)-->
    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    {{-- <script src="{{ asset('js/widgets.bundle.js') }}"></script> --}}

    <script>
        // Datos dinámicos desde Laravel
        var ventasLabels = @json($labels);
        var ventasData = @json($values);

        var KTCardsWidget6 = {
            init: function() {
                ! function() {
                    var e = document.getElementById("kt_card_widget_6_chart");
                    if (e) {
                        var t = parseInt(KTUtil.css(e, "height")),
                            a = KTUtil.getCssVariableValue("--bs-gray-500"),
                            l = KTUtil.getCssVariableValue("--bs-border-dashed-color"),
                            r = KTUtil.getCssVariableValue("--bs-primary"),
                            o = KTUtil.getCssVariableValue("--bs-gray-300"),
                            i = new ApexCharts(e, {
                                series: [{
                                    name: "Ventas",
                                    data: ventasData
                                }],
                                chart: {
                                    fontFamily: "inherit",
                                    type: "bar",
                                    height: t,
                                    toolbar: {
                                        show: !1
                                    },
                                    sparkline: {
                                        enabled: !0
                                    }
                                },
                                plotOptions: {
                                    bar: {
                                        horizontal: !1,
                                        columnWidth: ["55%"],
                                        borderRadius: 6
                                    }
                                },
                                legend: {
                                    show: !1
                                },
                                dataLabels: {
                                    enabled: !1
                                },
                                stroke: {
                                    show: !0,
                                    width: 9,
                                    colors: ["transparent"]
                                },
                                xaxis: {
                                    axisBorder: {
                                        show: !1
                                    },
                                    axisTicks: {
                                        show: !1,
                                        tickPlacement: "between"
                                    },
                                    categories: ventasLabels,

                                    labels: {
                                        show: !1,
                                        style: {
                                            colors: a,
                                            fontSize: "12px"
                                        }
                                    },
                                    crosshairs: {
                                        show: !1
                                    }
                                },
                                yaxis: {
                                    labels: {
                                        show: !1,
                                        style: {
                                            colors: a,
                                            fontSize: "12px"
                                        }
                                    }
                                },
                                fill: {
                                    type: "solid"
                                },
                                states: {
                                    normal: {
                                        filter: {
                                            type: "none",
                                            value: 0
                                        }
                                    },
                                    hover: {
                                        filter: {
                                            type: "none",
                                            value: 0
                                        }
                                    },
                                    active: {
                                        allowMultipleDataPointsSelection: !1,
                                        filter: {
                                            type: "none",
                                            value: 0
                                        }
                                    }
                                },
                                tooltip: {
                                    style: {
                                        fontSize: "12px"
                                    },
                                    x: {
                                        formatter: function(e) {
                                            return "Mes: " + e
                                        }
                                    },
                                    y: {
                                        formatter: function(e) {
                                            return e + " soles"
                                        }
                                    }
                                },
                                colors: [r, o],
                                grid: {
                                    padding: {
                                        left: 10,
                                        right: 10
                                    },
                                    borderColor: l,
                                    strokeDashArray: 4,
                                    yaxis: {
                                        lines: {
                                            show: !0
                                        }
                                    }
                                }
                            });
                        setTimeout((function() {
                            i.render()
                        }), 300)
                    }
                }()
            }
        };
        "undefined" != typeof module && (module.exports = KTCardsWidget6),
            KTUtil.onDOMContentLoaded((function() {
                KTCardsWidget6.init()
            }));
    </script>
    <script>
        var ventasMesLabels = @json($labels_mensual);
        var ventasMesData = @json($values_mensual);

        var KTChartsWidget3 = function() {
            var e = {
                    self: null,
                    rendered: !1
                },
                t = function(e) {
                    var t = document.getElementById("kt_charts_widget_3");
                    if (t) {
                        var a = parseInt(KTUtil.css(t, "height")),
                            l = KTUtil.getCssVariableValue("--bs-gray-500"),
                            r = KTUtil.getCssVariableValue("--bs-border-dashed-color"),
                            o = KTUtil.getCssVariableValue("--bs-success"),
                            i = {
                                series: [{
                                    name: "Ventas",
                                    data: ventasMesData
                                }],
                                chart: {
                                    fontFamily: "inherit",
                                    type: "area",
                                    height: a,
                                    toolbar: {
                                        show: !1
                                    }
                                },
                                plotOptions: {},
                                legend: {
                                    show: !1
                                },
                                dataLabels: {
                                    enabled: !1
                                },
                                fill: {
                                    type: "gradient",
                                    gradient: {
                                        shadeIntensity: 1,
                                        opacityFrom: .4,
                                        opacityTo: 0,
                                        stops: [0, 80, 100]
                                    }
                                },
                                stroke: {
                                    curve: "smooth",
                                    show: !0,
                                    width: 3,
                                    colors: [o]
                                },
                                xaxis: {
                                    categories: ventasMesLabels,
                                    axisBorder: {
                                        show: !1
                                    },
                                    axisTicks: {
                                        show: !1
                                    },
                                    tickAmount: 6,
                                    labels: {
                                        rotate: 0,
                                        rotateAlways: !0,
                                        style: {
                                            colors: l,
                                            fontSize: "12px"
                                        }
                                    },
                                    crosshairs: {
                                        position: "front",
                                        stroke: {
                                            color: o,
                                            width: 1,
                                            dashArray: 3
                                        }
                                    },
                                    tooltip: {
                                        enabled: !0,
                                        formatter: void 0,
                                        offsetY: 0,
                                        style: {
                                            fontSize: "12px"
                                        }
                                    }
                                },
                                yaxis: {
                                    tickAmount: 5,
                                    min: 0,
                                    max: 100,
                                    labels: {
                                        style: {
                                            colors: l,
                                            fontSize: "12px"
                                        },
                                        formatter: function(e) {
                                            return "S/ " + e.toFixed(0);
                                        }
                                    }
                                },
                                states: {
                                    normal: {
                                        filter: {
                                            type: "none",
                                            value: 0
                                        }
                                    },
                                    hover: {
                                        filter: {
                                            type: "none",
                                            value: 0
                                        }
                                    },
                                    active: {
                                        allowMultipleDataPointsSelection: !1,
                                        filter: {
                                            type: "none",
                                            value: 0
                                        }
                                    }
                                },
                                tooltip: {
                                    style: {
                                        fontSize: "12px"
                                    },
                                    y: {
                                        formatter: function(e) {
                                            return "S/ " + e.toFixed(2);
                                        }
                                    }
                                },
                                colors: [KTUtil.getCssVariableValue("--bs-success")],
                                grid: {
                                    borderColor: r,
                                    strokeDashArray: 4,
                                    yaxis: {
                                        lines: {
                                            show: !0
                                        }
                                    }
                                },
                                markers: {
                                    strokeColor: o,
                                    strokeWidth: 3
                                }
                            };
                        e.self = new ApexCharts(t, i),
                            setTimeout((function() {
                                e.self.render(),
                                    e.rendered = !0
                            }), 200)
                    }
                };
            return {
                init: function() {
                    t(e),
                        KTThemeMode.on("kt.thememode.change", (function() {
                            e.rendered && e.self.destroy(),
                                t(e)
                        }))
                }
            }
        }();
        "undefined" != typeof module && (module.exports = KTChartsWidget3),
            KTUtil.onDOMContentLoaded((function() {
                KTChartsWidget3.init()
            }));
    </script>
    <script>
        const categorias = @json($labels_categorias);
        const ventas = @json($data_categorias);

        var KTChartsWidget5 = function() {
            var e = {
                    self: null,
                    rendered: !1
                },
                t = function(e) {
                    var t = document.getElementById("kt_charts_widget_5");
                    if (t) {
                        var a = KTUtil.getCssVariableValue("--bs-border-dashed-color"),
                            l = {
                                series: [{
                                    data: ventas,
                                    show: !1
                                }],
                                chart: {
                                    type: "bar",
                                    height: 400,
                                    toolbar: {
                                        show: !1
                                    }
                                },
                                plotOptions: {
                                    bar: {
                                        borderRadius: 4,
                                        horizontal: !0,
                                        distributed: !0,
                                        barHeight: 23
                                    }
                                },
                                dataLabels: {
                                    enabled: !1
                                },
                                legend: {
                                    show: !1
                                },
                                colors: ["#3E97FF", "#F1416C", "#50CD89", "#FFC700", "#7239EA", "#50CDCD", "#3F4254"],
                                xaxis: {
                                    categories: categorias,
                                    labels: {
                                        formatter: function(e) {
                                            return e
                                        },
                                        style: {
                                            colors: KTUtil.getCssVariableValue("--bs-gray-400"),
                                            fontSize: "14px",
                                            fontWeight: "600",
                                            align: "left"
                                        }
                                    },
                                    axisBorder: {
                                        show: !1
                                    }
                                },
                                yaxis: {
                                    labels: {
                                        style: {
                                            colors: KTUtil.getCssVariableValue("--bs-gray-800"),
                                            fontSize: "14px",
                                            fontWeight: "600"
                                        },
                                        offsetY: 2,
                                        align: "left"
                                    }
                                },
                                grid: {
                                    borderColor: a,
                                    xaxis: {
                                        lines: {
                                            show: !0
                                        }
                                    },
                                    yaxis: {
                                        lines: {
                                            show: !1
                                        }
                                    },
                                    strokeDashArray: 4
                                }
                            };
                        e.self = new ApexCharts(t, l),
                            setTimeout((function() {
                                e.self.render(),
                                    e.rendered = !0
                            }), 200)
                    }
                };
            return {
                init: function() {
                    t(e),
                        KTThemeMode.on("kt.thememode.change", (function() {
                            e.rendered && e.self.destroy(),
                                t(e)
                        }))
                }
            }
        }();
        "undefined" != typeof module && (module.exports = KTChartsWidget5),
            KTUtil.onDOMContentLoaded((function() {
                KTChartsWidget5.init()
            }));
    </script>
    <script>
        $(document).ready(function() {
            const datatable = $('#kt_datatable_example').DataTable({
                info: false,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [
                    [2, 'desc']
                ], // Ordenar por fecha agregada
                columnDefs: [{
                        targets: [1, 2, 3, 4, 5],
                        className: 'text-end'
                    }, // Alineación derecha
                    {
                        targets: 0,
                        className: 'text-start'
                    } // Alineación izquierda
                ]
            });

            // Filtro por Estado
            $('[data-kt-table-widget-5="filter_status"]').on('change', function() {
                const estado = $(this).val();
                if (estado === 'Show All' || estado === '') {
                    datatable.column(4).search('').draw();
                } else {
                    datatable.column(4).search(estado).draw();
                }
            });

            // Filtro por Categoría (si decides implementarlo)
            $('[data-kt-table-widget-5="filter_categoria"]').on('change', function() {
                const categoria = $(this).val();
                if (categoria === 'Show All' || categoria === '') {
                    datatable.column(0).search('').draw();
                } else {
                    datatable.column(0).search(categoria).draw();
                }
            });
        });
    </script>
    <!--end::Custom Javascript-->
@endpush
