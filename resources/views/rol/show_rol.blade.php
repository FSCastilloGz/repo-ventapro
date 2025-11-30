@extends('dashboard.app')
@section('title', 'Mostrar rol')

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
                            Mostrar rol</h1>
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
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('rol.index') }}" class="text-muted text-hover-primary">Roles</a>
                            </li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <form id="kt_docs_formvalidation_text" class="form d-flex flex-column flex-lg-row">
                        @csrf
                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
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
                                        data-hide-search="true" data-placeholder="Select an option"
                                        id="kt_ecommerce_add_category_status_select" disabled>
                                        @if ($estado_rol == 1)
                                            <option value="published">Activo</option>
                                        @else
                                            <option value="unpublished">Inactivo</option>
                                        @endif
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca el estado , se establece en "Activo".</div> --}}
                                    <!--end::Description-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Status-->
                        </div>
                        <!--end::Aside column-->
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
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
                                        <input type="text" name="rol_name" class="form-control form-control-solid mb-2"
                                            placeholder="Nombre" value="{{$nombre_rol_usuario_rol}}" readonly />
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Se requiere un nombre de rol y se recomienda ser
                                            único.</div>
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row">
                                        <!--begin::Label-->
                                        <label class="fs-5 fw-bold form-label mb-2">Permisos</label>
                                        <!--end::Label-->
                                        <!--begin::Table wrapper-->
                                        <div class="table-responsive">
                                            <!--begin::Table-->
                                            <table class="table align-middle table-row-dashed fs-6 gy-5">
                                                <!--begin::Table body-->
                                                <tbody class="text-gray-600 fw-semibold">
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <td class="text-gray-800">
                                                            Panel de POS </td>
                                                        <td>
                                                            <!--begin::Checkbox-->
                                                            <label
                                                                class="form-check form-check-custom form-check-solid me-9">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="permission[]" value="1"
                                                                    id="kt_roles_select_all"
                                                                    {{ in_array(1, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                <span class="form-check-label" for="kt_roles_select_all">
                                                                    Ver
                                                                </span>
                                                            </label>
                                                            <!--end::Checkbox-->
                                                        </td>
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de perfiles</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="2" name="permission[]"
                                                                        {{ in_array(2, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="45" name="permission[]" {{ in_array(45, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de categorias</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="17" name="permission[]"
                                                                        {{ in_array(17, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="33" name="permission[]" {{ in_array(33, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="19" name="permission[]" {{ in_array(19, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="46" name="permission[]" {{ in_array(46, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="59" name="permission[]" {{ in_array(59, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                                    <span class="form-check-label" "="">
                                                                        Eliminar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de productos</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="16" name="permission[]"
                                                                        {{ in_array(16, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="34" name="permission[]" {{ in_array(34, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="20" name="permission[]" {{ in_array(20, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="47" name="permission[]" {{ in_array(47, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="60" name="permission[]" {{ in_array(60, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                                    <span class="form-check-label" "="">
                                                                        Eliminar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de marcas</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="15" name="permission[]"
                                                                        {{ in_array(15, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="35" name="permission[]" {{ in_array(35, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="21" name="permission[]" {{ in_array(21, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="48" name="permission[]" {{ in_array(48, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="61" name="permission[]" {{ in_array(61, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                                    <span class="form-check-label" "="">
                                                                        Eliminar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de presentaciones</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="14" name="permission[]"
                                                                        {{ in_array(14, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="36" name="permission[]" {{ in_array(36, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="22" name="permission[]" {{ in_array(22, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="49" name="permission[]" {{ in_array(49, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="62" name="permission[]" {{ in_array(62, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                                    <span class="form-check-label" "="">
                                                                        Eliminar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de proveedores</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="13" name="permission[]"
                                                                        {{ in_array(13, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="37" name="permission[]" {{ in_array(37, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="23" name="permission[]" {{ in_array(23, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="50" name="permission[]" {{ in_array(50, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="63" name="permission[]" {{ in_array(63, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                                    <span class="form-check-label" "="">
                                                                        Eliminar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de ordenes de compras</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="12" name="permission[]"
                                                                        {{ in_array(12, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="38" name="permission[]" {{ in_array(38, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="24" name="permission[]" {{ in_array(24, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="51" name="permission[]" {{ in_array(51, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de compras</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="11" name="permission[]"
                                                                        {{ in_array(11, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="39" name="permission[]" {{ in_array(39, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="25" name="permission[]" {{ in_array(25, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="52" name="permission[]" {{ in_array(52, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->

                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de clientes</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="9" name="permission[]"
                                                                        {{ in_array(9, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="40" name="permission[]" {{ in_array(40, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="26" name="permission[]" {{ in_array(26, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="53" name="permission[]" {{ in_array(53, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="64" name="permission[]" {{ in_array(64, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                                    <span class="form-check-label" "="">
                                                                        Eliminar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de ventas</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="10" name="permission[]"
                                                                        {{ in_array(10, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="41" name="permission[]" {{ in_array(41, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="27" name="permission[]" {{ in_array(27, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="54" name="permission[]" {{ in_array(54, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->

                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Kardex</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="8" name="permission[]"
                                                                        {{ in_array(8, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </td>
                                                        <!--end::Options-->
                                                    </tr>
                                                    <!--end::Table row-->
                                                    <!--begin::Table row-->
                                                    <tr>
                                                        <!--begin::Label-->
                                                        <td class="text-gray-800">Gestion de ajuste</td>
                                                        <!--end::Label-->

                                                        <!--begin::Options-->
                                                        <td>
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex">
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="7" name="permission[]"
                                                                        {{ in_array(7, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="55" name="permission[]" {{ in_array(55, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                            </div>
                                                                            <!--end::Wrapper-->
                                                                        </td>
                                                                        <!--end::Options-->
                                                                    </tr>
                                                                    <!--end::Table row-->
                                                                    <!--begin::Table row-->
                                                                    <tr>
                                                                        <!--begin::Label-->
                                                                        <td class="text-gray-800">Gestion de empleados</td>
                                                                        <!--end::Label-->

                                                                        <!--begin::Options-->
                                                                        <td>
                                                                            <!--begin::Wrapper-->
                                                                            <div class="d-flex">
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="6" name="permission[]" {{ in_array(6, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="42" name="permission[]" {{ in_array(42, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Mostar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="28" name="permission[]" {{ in_array(28, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Crear
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="56" name="permission[]" {{ in_array(56, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label" "="">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="65" name="permission[]" {{ in_array(65, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Eliminar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                            </div>
                                                                            <!--end::Wrapper-->
                                                                        </td>
                                                                        <!--end::Options-->
                                                                    </tr>
                                                                    <!--end::Table row-->
                                                                    <!--begin::Table row-->
                                                                    <tr>
                                                                        <!--begin::Label-->
                                                                        <td class="text-gray-800">Gestion de usuarios</td>
                                                                        <!--end::Label-->

                                                                        <!--begin::Options-->
                                                                        <td>
                                                                            <!--begin::Wrapper-->
                                                                            <div class="d-flex">
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="5" name="permission[]" {{ in_array(5, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="43" name="permission[]" {{ in_array(43, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Mostar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="29" name="permission[]" {{ in_array(29, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Crear
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="57" name="permission[]" {{ in_array(57, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label" "="">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="66" name="permission[]" {{ in_array(66, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Eliminar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                            </div>
                                                                            <!--end::Wrapper-->
                                                                        </td>
                                                                        <!--end::Options-->
                                                                    </tr>
                                                                    <!--end::Table row-->
                                                                    <!--begin::Table row-->
                                                                    <tr>
                                                                        <!--begin::Label-->
                                                                        <td class="text-gray-800">Gestion de roles</td>
                                                                        <!--end::Label-->

                                                                        <!--begin::Options-->
                                                                        <td>
                                                                            <!--begin::Wrapper-->
                                                                            <div class="d-flex">
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="4" name="permission[]" {{ in_array(4, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="44" name="permission[]" {{ in_array(44, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Mostar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="30" name="permission[]" {{ in_array(30, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Crear
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="58" name="permission[]" {{ in_array(58, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label" "="">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="67" name="permission[]" {{ in_array(67, $permisosAsignados) ? 'checked' : '' }} disabled>
                                                                    <span class="form-check-label" "="">
                                                                                        Eliminar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                            </div>
                                                                            <!--end::Wrapper-->
                                                                        </td>
                                                                        <!--end::Options-->
                                                                    </tr>
                                                                    <!--end::Table row-->
                                                                    <!--begin::Table row-->
                                                                    <tr>
                                                                        <!--begin::Label-->
                                                                        <td class="text-gray-800">Permisos</td>
                                                                        <!--end::Label-->

                                                                        <!--begin::Options-->
                                                                        <td>
                                                                            <!--begin::Wrapper-->
                                                                            <div class="d-flex">
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="3" name="permission[]" {{ in_array(3, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                            </div>
                                                                            <!--end::Wrapper-->
                                                                        </td>
                                                                        <!--end::Options-->
                                                                    </tr>
                                                                    <!--end::Table row-->
                                                                    <!--begin::Table row-->
                                                                    <tr>
                                                                        <!--begin::Label-->
                                                                        <td class="text-gray-800">Registros de actividades</td>
                                                                        <!--end::Label-->

                                                                        <!--begin::Options-->
                                                                        <td>
                                                                            <!--begin::Wrapper-->
                                                                            <div class="d-flex">
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="18" name="permission[]" {{ in_array(18, $permisosAsignados) ? 'checked' : '' }} disabled >
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                            </div>
                                                                            <!--end::Wrapper-->
                                                                        </td>
                                                                        <!--end::Options-->
                                                                    </tr>
                                                                    <!--end::Table row-->
                                                                </tbody>
                                                                <!--end::Table body-->
                                                            </table>
                                                        <!--end::Table-->
                                                    </div>
                                                    <!--end::Table wrapper-->
                                                </div>
                                                            <!--end::Input group-->
                                                        </div>
                                                        <!--end::Card header-->
                                                    </div>
                                                    <!--end::General options-->
                                                <div class="d-flex justify-content-end">
                                                    <!--begin::Button-->
                                                    <a class="btn btn-light-primary me-5" href="{{ route('rol.index') }}">Regresar</a>
                                                    <!--end::Button-->
                                                    <!--begin::Button-->
                                                    <!--end::Button-->
                                                </div>

                                                </div>
                                                <!--end::Main column-->
                                            </form>
                                        </div>
                                        <!--end::Content container-->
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
