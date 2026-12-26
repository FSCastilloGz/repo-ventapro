@extends('dashboard.app')
@section('title', 'Ajustes')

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
                            Ajustes</h1>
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
                            <li class="breadcrumb-item text-muted">Otros</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                    <!--begin::Actions-->
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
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
                    <!--begin::Card-->
                    <div class="card card-flush">
                        <!--begin::Card body-->
                        <div class="card-body">
                            <!--begin:::Tabs-->
                            <ul
                                class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-transparent fs-4 fw-semibold mb-15">

                                <!--begin:::Tab item-->
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary d-flex align-items-center pb-5 active"
                                        data-bs-toggle="tab" href="#kt_ecommerce_settings_store">
                                        <i class="ki-duotone ki-shop fs-2 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>Empresa</a>
                                </li>
                                <!--end:::Tab item-->
                                <!--begin:::Tab item-->
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary d-flex align-items-center pb-5"
                                        data-bs-toggle="tab" href="#kt_ecommerce_settings_products">
                                        <i class="ki-duotone ki-package fs-2 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>Avanzado</a>
                                </li>
                                <!--end:::Tab item-->
                            </ul>
                            <!--end:::Tabs-->
                            <!--begin:::Tab content-->
                            <form id="kt_ecommerce_edit_order_form" class="form" action="{{ route('setting.update') }}"
                                method="POST" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <div class="tab-content" id="myTabContent">
                                    <!--begin:::Tab pane-->
                                    <div class="tab-pane fade show active" id="kt_ecommerce_settings_store" role="tabpanel">
                                        <!--begin::Form-->
                                        <!--begin::Heading-->
                                        <div class="row mb-7">
                                            <div class="col-md-9 offset-md-3">
                                                <h2>Ajustes de empresa</h2>
                                            </div>
                                        </div>
                                        <!--end::Heading-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">Nombre de la tienda</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-solid" name="empresa"
                                                    value="{{ $empresa }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso
                                                    />
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">Dueño de la tienda</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-solid"
                                                    name="propietario" value="{{ $propietario }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso
                                                    />
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">RUC</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-solid" name="ruc"
                                                    value="{{ $ruc }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso
                                                    />
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">Direccion</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <textarea class="form-control form-control-solid" name="direccion"
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso
                                                >{{ $direccion }}</textarea>
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">Porcentaje de impuesto de IGV (%)</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-solid"
                                                    name="porcentaje" value="{{ $porcentaje }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso/>
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">Correo electrónico</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <input type="email" class="form-control form-control-solid"
                                                    name="correo" value="{{ $correo }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso/>
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row fv-row mb-7">
                                            <div class="col-md-3 text-md-end">
                                                <!--begin::Label-->
                                                <label class="fs-6 fw-semibold form-label mt-3">
                                                    <span class="required">Teléfono</span>
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <div class="col-md-9">
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-solid"
                                                    name="telefono" value="{{ $telefono }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso/>
                                                <!--end::Input-->
                                            </div>
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <!--end:::Tab pane-->
                                    <!--begin:::Tab pane-->
                                    <div class="tab-pane fade" id="kt_ecommerce_settings_products" role="tabpanel">
                                        <!--begin::Form-->
                                        <form id="kt_ecommerce_settings_general_products" class="form" action="#">
                                            <!--begin::Heading-->
                                            <div class="row mb-7">
                                                <div class="col-md-9 offset-md-3">
                                                    <h2>Ajustes de ordenes de compras</h2>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <!--begin::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span class="required">Serie</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>
                                                <div class="col-md-9">
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control form-control-solid"
                                                        name="orden_compra_serie" value="{{ $orden_compra_serie }}" 
                                                    @permiso('editar_ajuste')
                                                    @else
                                                        readonly
                                                    @endpermiso
                                                        />
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span class="required">Numero</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>
                                                <div class="col-md-9">
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control form-control-solid"
                                                        name="orden_compra_numero" value="{{ $orden_compra_numero }}" 
                                                        @permiso('editar_ajuste')
                                                        @else
                                                            readonly
                                                        @endpermiso
                                                        />
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <!--end::Input group-->
                                            <div class="row fv-row mb-16">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span>IGV por defecto</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>

                                                <div class="col-md-9">
                                                    <div class="d-flex mt-3">
                                                        <!--begin::Radio-->
                                                        <div class="form-check form-check-custom form-check-solid me-5">
                                                            <input class="form-check-input" type="radio" value="1"
                                                                name="orden_compra_igv" id="category_product_count_yes"
                                                                {{ $orden_compra_igv == 1 ? 'checked' : '' }}
                                                            @permiso('editar_ajuste')
                                                            @else
                                                                disabled
                                                            @endpermiso
                                                                >
                                                            <label class="form-check-label"
                                                                for="category_product_count_yes">
                                                                Sí
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid">
                                                            <input class="form-check-input" type="radio" value="0"
                                                                name="orden_compra_igv" id="category_product_count_no"
                                                                {{ $orden_compra_igv == 0 ? 'checked' : '' }}
                                                                @permiso('editar_ajuste')
                                                                @else
                                                                    disabled
                                                                @endpermiso
                                                                >
                                                            <label class="form-check-label"
                                                                for="category_product_count_no">
                                                                no
                                                            </label>
                                                        </div>
                                                        <!--end::Radio-->
                                                    </div>
                                                </div>
                                            </div>
                                            <!--begin::Heading-->
                                            <div class="row mb-7">
                                                <div class="col-md-9 offset-md-3">
                                                    <h2>Ajustes de compras</h2>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <!--begin::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span class="required">Serie</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>
                                                <div class="col-md-9">
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control form-control-solid"
                                                        name="compra_serie" value="{{ $compra_serie }}" 
                                                        @permiso('editar_ajuste')
                                                        @else
                                                            readonly
                                                        @endpermiso
                                                        />
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span class="required">Numero</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>
                                                <div class="col-md-9">
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control form-control-solid"
                                                        name="compra_numero" value="{{ $compra_numero }}" 
                                                        @permiso('editar_ajuste')
                                                        @else
                                                            readonly
                                                        @endpermiso
                                                        />
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <!--end::Input group-->
                                            <div class="row fv-row mb-16">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span>IGV por defecto</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>

                                                <div class="col-md-9">
                                                    <div class="d-flex mt-3">
                                                        <!--begin::Radio-->
                                                        <div class="form-check form-check-custom form-check-solid me-5">
                                                            <input class="form-check-input" type="radio" value="1"
                                                                name="compra_igv" id="compra_igv_yes"
                                                                {{ $compra_igv == 1 ? 'checked' : '' }}
                                                                @permiso('editar_ajuste')
                                                                @else
                                                                    disabled
                                                                @endpermiso
                                                                >
                                                            <label class="form-check-label" for="compra_igv_yes">
                                                                Sí
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid">
                                                            <input class="form-check-input" type="radio" value="0"
                                                                name="compra_igv" id="compra_igv_no"
                                                                {{ $compra_igv == 0 ? 'checked' : '' }}
                                                                @permiso('editar_ajuste')
                                                                @else
                                                                    disabled
                                                                @endpermiso
                                                                >
                                                            <label class="form-check-label" for="compra_igv_no">
                                                                no
                                                            </label>
                                                        </div>
                                                        <!--end::Radio-->
                                                    </div>
                                                </div>
                                            </div>
                                            <!--begin::Heading-->
                                            <div class="row mb-7">
                                                <div class="col-md-9 offset-md-3">
                                                    <h2>Ajustes de venta</h2>
                                                </div>
                                            </div>
                                            <!--end::Heading-->
                                            <!--begin::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span class="required">Serie</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>
                                                <div class="col-md-9">
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control form-control-solid"
                                                        name="venta_serie" value="{{ $venta_serie }}" 
                                                        @permiso('editar_ajuste')
                                                        @else
                                                            readonly
                                                        @endpermiso
                                                                />
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span class="required">Numero</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>
                                                <div class="col-md-9">
                                                    <!--begin::Input-->
                                                    <input type="text" class="form-control form-control-solid"
                                                        name="venta_numero" value="{{ $venta_numero }}"
                                                        @permiso('editar_ajuste')
                                                        @else
                                                            readonly
                                                        @endpermiso
                                                        />
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <!--end::Input group-->
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3">
                                                        <span>IGV por defecto</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>

                                                <div class="col-md-9">
                                                    <div class="d-flex mt-3">
                                                        <!--begin::Radio-->
                                                        <div class="form-check form-check-custom form-check-solid me-5">
                                                            <input class="form-check-input" type="radio" value="1"
                                                                name="venta_igv" id="venta_igv_yes"
                                                                {{ $venta_igv == 1 ? 'checked' : '' }}
                                                                @permiso('editar_ajuste')
                                                                @else
                                                                    disabled
                                                                @endpermiso
                                                                >
                                                            <label class="form-check-label" for="venta_igv_yes">
                                                                Sí
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid">
                                                            <input class="form-check-input" type="radio" value="0"
                                                                name="venta_igv" id="venta_igv_no"
                                                                {{ $venta_igv == 0 ? 'checked' : '' }}
                                                                @permiso('editar_ajuste')
                                                                @else
                                                                    disabled
                                                                @endpermiso
                                                                >
                                                            <label class="form-check-label" for="venta_igv_no">
                                                                no
                                                            </label>
                                                        </div>
                                                        <!--end::Radio-->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row fv-row mb-7">
                                                <div class="col-md-3 text-md-end">
                                                    <!--begin::Label-->
                                                    <label class="fs-6 fw-semibold form-label mt-3 ">
                                                        <span class="required">Comprobante por defecto</span>
                                                    </label>
                                                    <!--end::Label-->
                                                </div>

                                                <div class="col-md-9">
                                            <select class="form-select form-select-solid" data-control="select2"
                                                data-placeholder="Seleccione una opción" name="payment_method"
                                                data-allow-clear="true" 
                                                @permiso('editar_ajuste')
                                                @else
                                                    disabled
                                                @endpermiso>
                                                <option value=""></option>
                                                @foreach ($paymentmethods as $paymentmethod)
                                                    <option value="{{ $paymentmethod->id_tipo_comprobante }}"
                                                        {{ $paymentmethod->id_tipo_comprobante == $tipo_comprobante_id ? 'selected' : '' }}>
                                                        {{ $paymentmethod->nombre_comprobante }}
                                                    </option>
                                                @endforeach
                                            </select>
                                                </div>
                                            </div>
                                        </form>
                                        <!--end::Form-->
                                    </div>
                                    <!--end:::Tab pane-->
                                </div>
                                <!--end:::Tab content-->
                                <div class="row mb-7">
                                    @permiso('editar_ajuste')
                                    <div class="col-md-9 offset-md-3">
                                        <!--begin::Button-->
                                        <button type="submit" data-kt-ecommerce-settings-type="submit"
                                            class="btn btn-light-primary" id="kt_docs_formvalidation_text_submit">
                                            <span class="indicator-label">Guardar</span>
                                            <span class="indicator-progress">Espere por favor...
                                                <span
                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                        <!--end::Button-->
                                    </div>
                                    @endpermiso
                                </div>

                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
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
        <!--begin::Footer-->
        @include('layouts.administrator_footer')
        <!--end::Footer-->
    </div>
@endsection
@push('scripts')
    <!--begin::Vendors Javascript(used for this page only)-->
    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    <script src="{{ asset('js/setting/setting.js') }}"></script>
    <script>
        // Define form element
        const form = document.getElementById('kt_ecommerce_edit_order_form');

        // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
        var validator = FormValidation.formValidation(
            form, {
                fields: {
                    'empresa': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 100,
                                message: 'El valor debe tener entre 3 y 100 caracteres'
                            },

                        }
                    },
                    'propietario': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 100,
                                message: 'El valor debe tener entre 3 y 100 caracteres'
                            },

                        }
                    },
                    'ruc': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 11,
                                message: 'El valor debe tener entre 3 y 11 caracteres'
                            },

                        }
                    },
                    'direccion': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 100,
                                message: 'El valor debe tener entre 3 y 100 caracteres'
                            },

                        }
                    },
                    'porcentaje': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },

                        }
                    },
                    'correo': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 100,
                                message: 'El valor debe tener entre 3 y 100 caracteres'
                            },

                        }
                    },
                    'telefono': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 16,
                                message: 'El valor debe tener entre 3 y 16 caracteres'
                            },

                        }
                    },
                    'payment_method': {
                        validators: {
                            notEmpty: {
                                message:
                                    "Se requiere tipo de comprobante",
                            },
                        },
                    },
                    'orden_compra_serie': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 10,
                                message: 'El valor debe tener entre 3 y 10 caracteres'
                            },

                        }
                    },
                    'orden_compra_numero': {
                                                validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },


                        }
                },
                    'compra_serie': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 10,
                                message: 'El valor debe tener entre 3 y 10 caracteres'
                            },

                        }
                    },
                    'compra_numero': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },

                        }
                    },
                    'venta_serie': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 10,
                                message: 'El valor debe tener entre 3 y 10 caracteres'
                            },

                        }
                    },
                    'venta_numero': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },

                        }
                    },
                },

                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    bootstrap: new FormValidation.plugins.Bootstrap5({
                        rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
                    })
                }
            }
        );

        // Submit button handler
        const submitButton = document.getElementById('kt_docs_formvalidation_text_submit');
        submitButton.addEventListener('click', function(e) {
            // Prevent default button action
            e.preventDefault();

            // Validate form before submit
            if (validator) {
                validator.validate().then(function(status) {
                    console.log('validated!');

                    if (status == 'Valid') {
                        // Show loading indication
                        submitButton.setAttribute('data-kt-indicator', 'on');

                        // Disable button to avoid multiple click
                        submitButton.disabled = true;

                        // Simulate form submission. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                        setTimeout(function() {
                            // Remove loading indication
                            submitButton.removeAttribute('data-kt-indicator');

                            // Enable button
                            submitButton.disabled = false;

                            form.submit(); // Submit form
                        }, 2000);
                    } else {
                        Swal.fire({
                            text: "Lo siento, parece que hay algunos errores. Por favor, inténtalo de nuevo.",
                            icon: "error",
                            buttonsStyling: true,
                            confirmButtonText: "¡Ok lo tengo!",
                            customClass: {
                                confirmButton: "btn btn-light-primary",
                            }
                        });
                    }
                });
            }
        });
    </script>
    <!--end::Custom Javascript-->
@endpush
