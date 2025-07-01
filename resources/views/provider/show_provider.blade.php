@extends('dashboard.app')
@section('title', 'Mostrar Proveedor')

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
                            Mostrar proveedor</h1>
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
                            <li class="breadcrumb-item text-muted">Inventario</li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted"><a href="{{ route('provider.index') }}"
                                    class="text-muted text-hover-primary">Proveedor</a></li>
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
                    <!--begin::Form-->
                    <form id="kt_ecommerce_add_product_form" class="form d-flex flex-column flex-lg-row"
                        data-kt-redirect="apps/ecommerce/catalog/products.html">
                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                            <!--begin::Thumbnail settings-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Imagen</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body text-center pt-0">
                                    <!--begin::Image input-->
                                    <!--begin::Image input placeholder-->
                                    <style>
                                        .image-input-placeholder {
                                            background-image: url('{{ asset('media/svg/files/blank-image.svg') }}');
                                        }

                                        [data-bs-theme="dark"] .image-input-placeholder {
                                            background-image: url('{{ asset('media/svg/files/blank-image-dark.svg') }}');
                                        }
                                    </style>
                                    <!--end::Image input placeholder-->
                                    @if ($proveedor_tipo_proveedor == 1)
                                        @if ($proveedor_pena_imagen == null)
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3"
                                                data-kt-image-input="true">
                                                <!--begin::Preview existing avatar-->
                                                <!--begin::Overlay-->
                                                <div class="image-input-wrapper w-150px h-150px">
                                                </div>
                                                <!--end::Preview existing avatar-->
                                            </div>
                                            <!--end::Image input-->
                                        @else
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-outline image-input-placeholder mb-3"
                                                data-kt-image-input="true">
                                                <!--begin::Preview existing avatar-->
                                                <!--begin::Overlay-->

                                                <a class="d-block overlay" data-fslightbox="lightbox-basic"
                                                    href="{{ asset('storage/' . $proveedor_pena_imagen) }}">
                                                    <div class="image-input-wrapper w-150px h-150px"
                                                        style="background-image: url({{ asset('storage/' . $proveedor_pena_imagen) }})">
                                                    </div>
                                                    <!--begin::Action-->
                                                    <div class="overlay-layer card-rounded bg-dark bg-opacity-25 shadow">
                                                        <i class="bi bi-eye-fill text-white fs-3x"></i>
                                                    </div>
                                                    <!--end::Action-->

                                                </a>
                                                <!--end::Preview existing avatar-->
                                            </div>
                                            <!--end::Image input-->
                                        @endif
                                    @else
                                        @if ($proveedor_peju_imagen == null)
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3"
                                                data-kt-image-input="true">
                                                <!--begin::Preview existing avatar-->
                                                <!--begin::Overlay-->
                                                <div class="image-input-wrapper w-150px h-150px">
                                                </div>
                                                <!--end::Preview existing avatar-->
                                            </div>
                                            <!--end::Image input-->
                                        @else
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-outline image-input-placeholder mb-3"
                                                data-kt-image-input="true">
                                                <!--begin::Preview existing avatar-->
                                                <!--begin::Overlay-->

                                                <a class="d-block overlay" data-fslightbox="lightbox-basic"
                                                    href="{{ asset('storage/' . $proveedor_peju_imagen) }}">
                                                    <div class="image-input-wrapper w-150px h-150px"
                                                        style="background-image: url({{ asset('storage/' . $proveedor_peju_imagen) }})">
                                                    </div>
                                                    <!--begin::Action-->
                                                    <div class="overlay-layer card-rounded bg-dark bg-opacity-25 shadow">
                                                        <i class="bi bi-eye-fill text-white fs-3x"></i>
                                                    </div>
                                                    <!--end::Action-->

                                                </a>
                                                <!--end::Preview existing avatar-->
                                            </div>
                                            <!--end::Image input-->
                                        @endif
                                    @endif
                                    <!--end::Image input-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca la imagen en miniatura del producto.Solo *.png,
                                        *.jpg y
                                        *. JPEG se aceptan archivos de imagen</div> --}}
                                    <!--end::Description-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Thumbnail settings-->
                            <!--begin::Status-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Estado</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-2" data-control="select2"
                                        data-hide-search="true" data-placeholder="Seleccione una opción"
                                        id="kt_ecommerce_add_category_status_select" disabled>
                                        @if ($proveedor_estado == 1)
                                            <option value="published">Activo</option>
                                        @else
                                            <option value="unpublished">Inactivo</option>
                                        @endif
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca el estado del producto. Por defecto, se
                                        establece en "Activo".</div> --}}
                                    <!--end::Description-->
                                    <!--begin::Datepicker-->
                                    <!--end::Datepicker-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Status-->
                        </div>
                        <!--end::Aside column-->
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                            <!--begin::Tab content-->
                            <div class="tab-content">
                                <!--begin::Tab pane-->
                                <div class="tab-pane fade show active" id="kt_ecommerce_add_product_general"
                                    role="tab-panel">
                                    <div class="d-flex flex-column gap-7 gap-lg-10">
                                        <!--begin::General options-->
                                        <div class="card card-flush py-4">
                                            <!--begin::Card header-->
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h2>General</h2>
                                                </div>
                                            </div>
                                            <!--end::Card header-->
                                            <!--begin::Card body-->
                                            <div class="card-body pt-0">
                                                @if ($proveedor_tipo_proveedor == 1)
                                                    <!--begin::Input group-->
                                                    <div class="mb-10 fv-row">
                                                        <!--begin::Label-->
                                                        <label class="required form-label">Nombre del proveedor</label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" name="product_name"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Nombre del producto"
                                                            value="{{ $proveedor_nombre }}" readonly />
                                                        <!--end::Input-->
                                                        <!--begin::Description-->
                                                        {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                        <!--end::Description-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <div class="row row-cols-1 row-cols-md-2">
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Apellido paterno del
                                                                    proveedor</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="provider_lastname_paterno"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="apellido paterno del proveedor"
                                                                    value="{{ $proveedor_apellido_paterno }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->


                                                        </div>
                                                        <!--end::Col-->
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Apellido materno del
                                                                    proveedor</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="provider_lastname_materno"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="Apellido materno del proveedor"
                                                                    value="{{ $proveedor_apellido_materno }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--begin::Input group-->
                                                    <!--end::Input group-->
                                                    <div class="row row-cols-1 row-cols-md-2">
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Tipo de
                                                                    documento</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="provider_lastname_paterno"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="Tipo de documento"
                                                                    value="{{ $proveedor_nombre_documento }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->


                                                        </div>
                                                        <!--end::Col-->
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Numero de
                                                                    documento</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="provider_lastname_materno"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="Numero de documento"
                                                                    value="{{ $proveedor_numero_documento }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--begin::Input group-->
                                                    <div class="mb-10 fv-row">
                                                        <!--begin::Label-->
                                                        <label class="required form-label">Correo electronico del
                                                            proveedor</label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" name="pena_correo_electronico"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Correo electronico del proveedor"
                                                            value="{{ $proveedor_pena_correo_electronico }}" readonly />
                                                        <!--end::Input-->
                                                        <!--begin::Description-->
                                                        {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                        <!--end::Description-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <div class="row row-cols-1 row-cols-md-2">
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Denominacion de
                                                                    sexo</label>
                                                                <!--end::Label-->
                                                                <!--begin::Select2-->
                                                                <select class="form-select form-select-solid mb-2"
                                                                    data-control="select2" data-hide-search="true"
                                                                    data-placeholder="Seleccione una opción"
                                                                    id="kt_ecommerce_add_category_status_select" disabled>
                                                                    <option value="{{ $proveedor_denominacion_sexo }}">
                                                                        {{ $proveedor_denominacion_sexo }}
                                                                    </option>
                                                                </select>
                                                                <!--end::Select2-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->

                                                        </div>
                                                        <!--end::Col-->

                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Fecha de nacimiento del
                                                                    proveedor</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="pena_correo_electronico"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="Fecha de nacimiento del proveedor"
                                                                    value="{{ $proveedor_fecha_nacimiento }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->

                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                @else
                                                                                                    <!--begin::Input group-->
                                                    <div class="mb-10 fv-row">
                                                        <!--begin::Label-->
                                                        <label class="required form-label">Nombre comercial del
                                                            proveedor</label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" name="nombre_comercial"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Nombre comercial del proveedor"
                                                            value="{{ $proveedor_nombre_comercial }}" readonly />
                                                        <!--end::Input-->
                                                        <!--begin::Description-->
                                                        {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                        <!--end::Description-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="mb-10 fv-row">
                                                        <!--begin::Label-->
                                                        <label class="required form-label">Razon social</label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" name="razon_social"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Razon social del proveedor"
                                                            value="{{ $proveedor_razon_social }}" readonly />
                                                        <!--end::Input-->
                                                        <!--begin::Description-->
                                                        {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                        <!--end::Description-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <!--end::Input group-->
                                                    <div class="row row-cols-1 row-cols-md-2">
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Tipo de
                                                                    documento</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="provider_lastname_paterno"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="Tipo de documento"
                                                                    value="{{ $proveedor_nombre_documento }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->


                                                        </div>
                                                        <!--end::Col-->
                                                        <!--begin::Col-->
                                                        <div class="col">
                                                            <!--begin::Input group-->
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="required form-label">Numero de
                                                                    documento</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <input type="text" name="provider_lastname_materno"
                                                                    class="form-control form-control-solid mb-2"
                                                                    placeholder="Numero de documento"
                                                                    value="{{ $proveedor_numero_documento }}" readonly />
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Input group-->
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--begin::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="mb-10 fv-row">
                                                        <!--begin::Label-->
                                                        <label class="required form-label">Sitio web del proveedor</label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" name="sitio_web"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Sitio web del proveedor"
                                                            value="{{ $proveedor_sitio_web }}" readonly />
                                                        <!--end::Input-->
                                                        <!--begin::Description-->
                                                        {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                        <!--end::Description-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <!--begin::Input group-->
                                                    <div class="mb-10 fv-row">
                                                        <!--begin::Label-->
                                                        <label class="required form-label">Correo electronico del
                                                            proveedor</label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" name="peju_correo_electronico"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Correo electronico del proveedor"
                                                            value="{{ $proveedor_peju_correo_electronico }}" readonly />
                                                        <!--end::Input-->
                                                        <!--begin::Description-->
                                                        {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                            to be unique.</div> --}}
                                                        <!--end::Description-->
                                                    </div>
                                                    <!--end::Input group-->
                                                @endif
                                            </div>
                                            <!--end::Card header-->
                                        </div>
                                        <!--end::General options-->
                                        <!--begin::Pricing-->
                                        <div class="card card-flush py-4">
                                            <!--begin::Card header-->
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h2>Telefono</h2>
                                                </div>
                                            </div>
                                            <!--end::Card header-->
                                            <!--begin::Card body-->
                                            <div class="card-body pt-0">
                                                <div class="row row-cols-1 row-cols-md-2">
                                                    <!--begin::Col-->
                                                    <div class="col">
                                                        <!--begin::Input group-->
                                                        <div class="fv-row">
                                                            <!--begin::Label-->
                                                            <label class="required form-label">Telefono</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="price"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="telefono del proveedor"
                                                                value="{{ $proveedor_numero_telefono }}" readonly />
                                                            <!--end::Input-->
                                                            <!--begin::Description-->
                                                            {{-- <div class="text-muted fs-7">Establezca el precio del producto.</div> --}}
                                                            <!--end::Description-->
                                                        </div>
                                                        <!--end::Input group-->

                                                    </div>
                                                    <!--end::Col-->

                                                    <!--begin::Col-->
                                                    <div class="col">
                                                        <!--begin::Input group-->
                                                        <div class="fv-row">
                                                            <!--begin::Label-->
                                                            <label class="required form-label">Operador</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="price"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Operador del telefono"
                                                                value="{{ $proveedor_operador }}" readonly />
                                                            <!--end::Input-->
                                                            <!--begin::Description-->
                                                            {{-- <div class="text-muted fs-7">Establezca el precio del producto.</div> --}}
                                                            <!--end::Description-->
                                                        </div>
                                                        <!--end::Input group-->

                                                    </div>
                                                    <!--end::Col-->
                                                </div>

                                            </div>
                                            <!--end::Card header-->
                                        </div>
                                        <!--end::Pricing-->
                                        <!--begin::Inventory-->
                                        <div class="card card-flush py-4">
                                            <!--begin::Card header-->
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h2>Direccion</h2>
                                                </div>
                                            </div>
                                            <!--end::Card header-->
                                            <!--begin::Card body-->
                                            <div class="card-body pt-0">
                                                <div class="row row-cols-1 row-cols-md-2">
                                                    <!--begin::Col-->
                                                    <div class="col">
                                                        <!--begin::Input group-->
                                                        <div class="mb-10 fv-row">
                                                            <!--begin::Label-->
                                                            <label class="required form-label">Detalle de via</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="sku"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Detalle de via"
                                                                value="{{ $proveedor_detalle_via }}" readonly />
                                                            <!--end::Input-->
                                                            <!--begin::Description-->
                                                            {{-- <div class="text-muted fs-7">Ingrese al producto SKU.</div> --}}
                                                            <!--end::Description-->
                                                        </div>
                                                        <!--end::Input group-->

                                                    </div>
                                                    <!--end::Col-->

                                                    <!--begin::Col-->
                                                    <div class="col">
                                                        <!--begin::Input group-->
                                                        <div class="mb-10 fv-row">
                                                            <!--begin::Label-->
                                                            <label class="required form-label">Numero</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="sku"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Número" value="{{ $proveedor_numero }}"
                                                                readonly />
                                                            <!--end::Input-->
                                                            <!--begin::Description-->
                                                            {{-- <div class="text-muted fs-7">Ingrese al producto SKU.</div> --}}
                                                            <!--end::Description-->
                                                        </div>
                                                        <!--end::Input group-->

                                                    </div>
                                                    <!--end::Col-->
                                                </div>
                                                <!--begin::Accordion-->
                                                <div class="accordion accordion-icon-collapse" id="kt_accordion_3">
                                                    <!--begin::Item-->
                                                    <div class="mb-5">
                                                        <!--begin::Header-->
                                                        <div class="accordion-header py-3 d-flex"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#kt_accordion_3_item_1">
                                                            <span class="accordion-icon">
                                                                <i
                                                                    class="ki-duotone ki-plus-square fs-3 accordion-icon-off"><span
                                                                        class="path1"></span><span
                                                                        class="path2"></span><span
                                                                        class="path3"></span></i>
                                                                <i
                                                                    class="ki-duotone ki-minus-square fs-3 accordion-icon-on"><span
                                                                        class="path1"></span><span
                                                                        class="path2"></span></i>
                                                            </span>
                                                            <h3 class="fs-4 fw-semibold mb-0 ms-4">Avanzado</h3>
                                                        </div>
                                                        <!--end::Header-->

                                                        <!--begin::Body-->
                                                        <div id="kt_accordion_3_item_1" class="fs-6 collapse  ps-10"
                                                            data-bs-parent="#kt_accordion_3">
                                                            <div class="row row-cols-1 row-cols-md-2">

                                                                <!--begin::Col-->
                                                                <div class="col">
                                                                    <!--begin::Input group-->
                                                                    <div class="mb-10 fv-row">
                                                                        <!--begin::Label-->
                                                                        <label class="required form-label">Tipos de
                                                                            via</label>
                                                                        <!--end::Label-->

                                                                        <!--begin::Select2-->
                                                                        <select class="form-select form-select-solid"
                                                                            data-control="select2"
                                                                            data-placeholder="Seleccione una opción" disabled>
                                                                            <option>{{ $proveedor_denominacion_via }}
                                                                            </option>
                                                                        </select>
                                                                        <!--end::Select2-->

                                                                        <!--begin::Description-->
                                                                        {{-- <div class="text-muted fs-7">Ingrese al producto SKU.</div> --}}
                                                                        <!--end::Description-->
                                                                    </div>
                                                                    <!--end::Input group-->

                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col">
                                                                    <!--begin::Input group-->
                                                                    <div class="mb-10 fv-row">
                                                                        <!--begin::Label-->
                                                                        <label class="required form-label">Tipos de
                                                                            zona</label>
                                                                        <!--end::Label-->
                                                                        <!--begin::Select2-->
                                                                        <select class="form-select form-select-solid"
                                                                            data-control="select2"
                                                                            data-placeholder="Seleccione una opción" disabled>
                                                                            <option>{{ $proveedor_denominacion_zona }}
                                                                            </option>
                                                                        </select>
                                                                        <!--end::Select2-->
                                                                        <!--begin::Description-->
                                                                        {{-- <div class="text-muted fs-7">Ingrese al producto SKU.</div> --}}
                                                                        <!--end::Description-->
                                                                    </div>
                                                                    <!--end::Input group-->

                                                                </div>
                                                                <!--end::Col-->

                                                            </div>
                                                            <div class="mb-10 fv-row">
                                                                <!--begin::Label-->
                                                                <label class="form-label">Ubigeo</label>
                                                                <!--end::Label-->
                                                                <!--begin::Input-->
                                                                <div class="d-flex gap-3">
                                                                    <input type="text" name=""
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Ubigeo"
                                                                        value="{{ $proveedor_ubigeo }}" readonly />
                                                                    <input type="text" name=""
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Departamento"
                                                                        value="{{ $proveedor_departamento }}" readonly />
                                                                </div>
                                                                <!--end::Input-->
                                                                <!--begin::Input-->
                                                                <div class="d-flex gap-3">
                                                                    <input type="text" name=""
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Provincia"
                                                                        value="{{ $proveedor_provincia }}" readonly />
                                                                    <input type="text" name=""
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Distrito"
                                                                        value="{{ $proveedor_distrito }}" readonly />
                                                                </div>
                                                                <!--end::Input-->
                                                                <!--begin::Description-->
                                                                {{-- <div class="text-muted fs-7">Ingrese la cantidad del producto.</div> --}}
                                                                <!--end::Description-->
                                                            </div>
                                                        </div>
                                                        <!--end::Body-->
                                                    </div>
                                                    <!--end::Item-->
                                                </div>
                                                <!--end::Accordion-->
                                                <!--end::Card header-->
                                            </div>
                                        </div>
                                        <!--end::Inventory-->
                                    </div>
                                </div>
                                <!--end::Tab pane-->
                            </div>
                            <div class="d-flex justify-content-end">
                                <!--begin::Button-->
                                <a class="btn btn-light-primary" href="{{ route('provider.index') }}">Regresar</a>
                                <!--end::Button-->
                            </div>
                            <!--end::Main column-->
                    </form>
                    <!--end::Form-->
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
    <!--end::Custom Javascript-->
@endpush
