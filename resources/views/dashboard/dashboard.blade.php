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
                            <a href="{{ route('product.create') }}" class="btn btn-sm fw-bold btn-light-success">Agregar
                                Producto</a>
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
                                        <a href="{{ route('customer.index') }}"
                                            class="text-gray-700 fw-semibold fs-6 d-flex align-items-center text-hover-primary">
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
    <!-- {{-- <script src="{{ asset('js/widgets.bundle.js') }}"></script> --}} -->
    <!--end::Custom Javascript-->
@endpush
