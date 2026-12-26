@extends('dashboard.app')
@section('title', 'Editar empleado')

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
                            Editar empleado</h1>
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
                            @permiso('ver_empleado')
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted"><a href="{{ route('employee.index') }}"
                                    class="text-muted text-hover-primary">Empleados</a></li>
                            <!--end::Item-->
                            @endpermiso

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
                    <form id="kt_docs_formvalidation_text" class="form d-flex flex-column flex-lg-row"
                        action="{{ route('employee.update', ['id' => $id]) }}" method="POST" autocomplete="off"
                        enctype="multipart/form-data">
                        @csrf                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                            <!--begin::Thumbnail settings-->
                            <div class="card card-flush py-4 ">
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
                                <div class="card-body text-center pt-0 fv-row">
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
                                    <!--begin::Image input-->
                                    @if ($empleado_pena_imagen == null)
                                        <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3"
                                            data-kt-image-input="true">
                                            <!--begin::Preview existing avatar-->
                                            <div class="image-input-wrapper w-150px h-150px">
                                            </div>
                                            <!--end::Preview existing avatar-->
                                            <!--begin::Label-->
                                            <label
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                title="Cambiar avatar">
                                                <!--begin::Icon-->
                                                <i class="ki-duotone ki-pencil fs-7">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <!--end::Icon-->
                                                <!--begin::Inputs-->
                                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                                <input type="hidden" name="avatar_remove" />
                                                <!--end::Inputs-->
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Cancel-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                title="cancelar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Cancel-->
                                            <!--begin::Remove-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                title="Eliminar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Remove-->
                                        </div>
                                    @else
                                        <div class="image-input  image-input-outline image-input-placeholder mb-3"
                                            data-kt-image-input="true">
                                            <!--begin::Preview existing avatar-->
                                            <div class="image-input-wrapper w-150px h-150px"
                                                style="background-image: url('{{ asset('storage/' . $empleado_pena_imagen) }}');">
                                            </div>
                                            <!--end::Preview existing avatar-->
                                            <!--begin::Label-->
                                            <label
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                title="Cambiar avatar">
                                                <!--begin::Icon-->
                                                <i class="ki-duotone ki-pencil fs-7">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <!--end::Icon-->
                                                <!--begin::Inputs-->
                                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                                <input type="hidden" name="avatar_remove" />
                                                <!--end::Inputs-->
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Cancel-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                title="cancelar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Cancel-->
                                            <!--begin::Remove-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                title="Eliminar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Remove-->
                                        </div>
                                    @endif
                                    <!--end::Image input-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7">Establezca la imagen. Solo se aceptan archivos de imagen *.png, *.jpg y *. jpeg.</div>
                                    <!--end::Description-->
                                </div> <!--end::Card body-->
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
                                    <!--begin::Card toolbar-->
                                    {{-- <div class="card-toolbar">
                                        <div class="rounded-circle bg-success w-15px h-15px"
                                            id="kt_ecommerce_add_category_status"></div>
                                    </div> --}}
                                    <!--begin::Card toolbar-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-2" data-control="select2"
                                        data-hide-search="true" data-placeholder="Seleccione una opción"
                                        id="kt_ecommerce_add_category_status_select" name="employee_status">
                                        <option value="1" {{ $empleado_estado == 1 ? 'selected="selected"' : '' }}>Activo
                                        </option>
                                        <option value="0" {{ $empleado_estado == 0 ? 'selected="selected"' : '' }}>Inactivo
                                        </option>
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7">Establezca el estado del producto.</div>
                                    <!--end::Description-->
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
                                                <!--begin::Input group-->
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class="required form-label">Nombre</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="name"
                                                        class="form-control form-control-solid mb-2" placeholder="Nombre"
                                                        value="{{$empleado_nombre}}" />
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
                                                            <label class=" form-label">Apellido paterno</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="lastname_patern"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Apellido paterno" value="{{$empleado_apellido_paterno}}" />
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
                                                            <label class=" form-label">Apellido materno</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="lastname_matern"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Apellido materno" value="{{$empleado_apellido_materno}}" />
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
                                                <!--end::Input group-->
                                                <div class="row row-cols-1 row-cols-md-2">
                                                    <!--begin::Col-->
                                                    <div class="col">
                                                        <!--begin::Input group-->
                                                        <div class="mb-10 fv-row">
                                                            <!--begin::Label-->
                                                            <label class=" form-label">Tipo de
                                                                documento</label>
                                                            <!--end::Label-->
                                                            <!--begin::Select2-->
                                                            <select class="form-select form-select-solid"
                                                                name="type_document" data-control="select2"
                                                                data-placeholder="Seleccione una opción"
                                                                data-allow-clear="true">
                                                                <option value=""></option>
                                                                <option value="{{$empleado_id_nombre_documento}}" selected>{{$empleado_nombre_documento}}</option>
                                                                @foreach ($types_documents as $type_document)
                                                                    <option
                                                                        value="{{ $type_document->id_tipo_documento }}">
                                                                        {{ $type_document->nombre_documento }}</option>
                                                                @endforeach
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
                                                            <label class=" form-label">Numero de
                                                                documento</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="number_document"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Numero de documento" value="{{$empleado_numero_documento}}" />
                                                            <!--end::Input-->
                                                            <!--begin::Description-->
                                                            <div class="text-muted fs-7">Se requiere un numero de documento  único.</div>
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
                                                    <label class=" form-label">Cargo</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="cargo"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Correo electronico" value="{{$empleado_cargo}}" />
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
                                                    <label class=" form-label">Correo electronico</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="email"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Correo electronico" value="{{$empleado_pena_correo_electronico}}" />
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
                                                            <label class=" form-label">Denominacion de 
                                                                sexo</label>
                                                            <!--end::Label-->
                                                            <!--begin::Select2-->
                                                            <select class="form-select form-select-solid" name="sex"
                                                                data-control="select2"
                                                                data-placeholder="Seleccione una opción"
                                                                data-allow-clear="true">
                                                                <option value=""></option>
                                                                <option value="{{$empleado_id_denominacion_sexo}}" selected>{{$empleado_denominacion_sexo}}</option>
                                                                @foreach ($sexs as $sex)
                                                                    <option value="{{ $sex->id_sexo }}">
                                                                        {{ $sex->denominacion_sexo }}</option>
                                                                @endforeach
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
                                                            <label class=" form-label">Fecha de nacimiento</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input name="date_birthday"
                                                                class="form-control form-control-solid"
                                                                placeholder="Fecha de nacimiento" id="kt_datepicker_2" value="{{$empleado_fecha_nacimiento}}"/>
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
                                                            <label class=" form-label">Telefono</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input name="phone" id="kt_inputmask_2"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Telefono" value="{{$empleado_numero_telefono}}" />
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
                                                            <label class=" form-label">Operador</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="operator"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Operador" value="{{$empleado_operador}}" />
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
                                                            <label class=" form-label">Detalle de via</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="detail_via"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Detalle de via" value="{{$empleado_detalle_via}}" />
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
                                                            <label class=" form-label">Numero</label>
                                                            <!--end::Label-->
                                                            <!--begin::Input-->
                                                            <input type="text" name="number"
                                                                class="form-control form-control-solid mb-2"
                                                                placeholder="Numero" value="{{$empleado_numero}}" />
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
                                                                        <label class=" form-label">Denominacion de
                                                                            via</label>
                                                                        <!--end::Label-->
                                                                        <!--begin::Select2-->
                                                                        <select class="form-select form-select-solid"
                                                                            name="denomination_via" data-control="select2"
                                                                            data-placeholder="Seleccione una opción"
                                                                            data-allow-clear="true">
                                                                            <option></option>
                                                                            <option value="{{$empleado_id_denominacion_via}}" selected>{{$empleado_denominacion_via}}</option>
                                                                            @foreach ($types_vias as $type_via)
                                                                                <option
                                                                                    value="{{ $type_via->id_tipo_via }}">
                                                                                    {{ $type_via->denominacion_via }}
                                                                                </option>
                                                                            @endforeach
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
                                                                        <label class=" form-label">Denominacion de
                                                                            zona</label>
                                                                        <!--end::Label-->
                                                                        <!--begin::Select2-->
                                                                        <select class="form-select form-select-solid"
                                                                            name="denomination_area"
                                                                            data-control="select2"
                                                                            data-placeholder="Seleccione una opción"
                                                                            data-allow-clear="true">
                                                                            <option></option>
                                                                            <option value="{{$empleado_id_denominacion_zona}}" selected>{{$empleado_denominacion_zona}}</option>
                                                                            @foreach ($types_zonas as $type_zona)
                                                                                <option
                                                                                    value="{{ $type_zona->id_tipo_zona }}">
                                                                                    {{ $type_zona->denominacion_zona }}
                                                                                </option>
                                                                            @endforeach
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
                                                                    <input type="text" name="ubigeo"
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Ubigeo" value="{{$empleado_ubigeo}}" />
                                                                    <input type="text" name="department"
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Departamento" value="{{$empleado_departamento}}" />
                                                                </div>
                                                                <!--end::Input-->
                                                                <!--begin::Input-->
                                                                <div class="d-flex gap-3">
                                                                    <input type="text" name="province"
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Provincia" value="{{$empleado_provincia}}" />
                                                                    <input type="text" name="district"
                                                                        class="form-control form-control-solid mb-2"
                                                                        placeholder="Distrito" value="{{$empleado_distrito}}" />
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
                                <a class="btn btn-light-primary me-5" href="{{ route('employee.index') }}">Regresar</a>
                                <!--end::Button-->
                                <!--begin::Button-->
                                <button type="submit" id="kt_docs_formvalidation_text_submit"
                                    class="btn btn-light-success">
                                    <span class="indicator-label">Guardar cambios</span>
                                    <span class="indicator-progress">Por favor espera...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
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
    <script>
        $("#kt_datepicker_2").flatpickr({
            dateFormat: "d/m/Y" // opcional, para usar formato europeo
        });
    </script>

    <script>
        // Define form element
        const form = document.getElementById('kt_docs_formvalidation_text');

        // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
        var validator = FormValidation.formValidation(
            form, {
                fields: {
                    'name': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 24,
                                message: 'El nombre  debe tener entre 3 y 24 caracteres'
                            },

                        }
                    },
                    'lastname_patern': {
                        validators: {
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El apellido paterno debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'lastname_matern': {
                        validators: {
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El apellido materno debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'number_document': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El numero de documento no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'email': {
                        validators: {
                            stringLength: {
                                max: 50,
                                message: 'El correo electronico no debe exceder los 50 caracteres'
                            },
                        }
                    },
                    'sex': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la seleccion'
                            }
                        }
                    },

                    'phone': {
                        validators: {
                            stringLength: {
                                max: 11,
                                message: 'El numero de telefono no debe exceder los 11 caracteres'
                            },
                        }
                    },
                    'operator': {
                        validators: {
                            stringLength: {
                                max: 20,
                                message: 'El precio de la categoría no debe exceder los 20 caracteres'
                            },
                        }
                    },
                    'detail_via': {
                        validators: {
                            stringLength: {
                                max: 24,
                                message: 'El detalle de via no debe exceder los 24 caracteres'
                            },
                        }
                    },
                    'number': {
                        validators: {
                            regexp: {
                                regexp: /^[0-9]+$/,
                                message: 'El numero de via solo puede contener números enteros'
                            },
                            stringLength: {
                                max: 10,
                                message: 'La cantidad del almacen no debe exceder los 10 caracteres'
                            },
                        }
                    },
                    'ubigeo': {
                        validators: {
                            stringLength: {
                                min:6,
                                max:6,
                                message: 'El ubigeo tiene que tener 6 caracteres'
                            },
                        }
                    },
                    'province': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'La provincia no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'department': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El departamento no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'district': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El distrito no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'avatar': {
                        validators: {
                            file: {
                                extension: 'jpg,jpeg,png',
                                type: 'image/jpeg,image/png,image/jpg',
                                message: 'El archivo seleccionado no es válido'
                            },
                        }
                    },
                    'kt_inputmask_2': {
                        validators: {
                            stringLength: {
                                max: 11,
                                message: 'El numero de telefono no debe exceder los 11 caracteres'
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
