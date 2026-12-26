@extends('dashboard.app')
@section('title', 'Editar rol')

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
                            Editar rol</h1>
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
                            @permiso('ver_rol')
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
                            @endpermiso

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
                    <form id="kt_docs_formvalidation_text" class="form d-flex flex-column flex-lg-row"
                        action="{{ route('rol.update', ['id' => $id]) }}" method="POST" autocomplete="off"
                        enctype="multipart/form-data">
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
                                        data-hide-search="true" data-placeholder="Seleccione una opción"
                                        id="kt_ecommerce_add_category_status_select" name="rol_status">
                                        <option value="1" {{ $estado_rol == 1 ? 'selected' : '' }}>Activo
                                        </option>
                                        <option value="0" {{ $estado_rol == 0 ? 'selected' : '' }}>Inactivo
                                        </option>
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7">Establezca el estado.</div>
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
                                            placeholder="Nombre" value="{{ $nombre_rol_usuario_rol }}" />
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Se requiere un nombre y se recomienda ser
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
                                                                    name="permission[]" value="{{ $permisosPorNombre['ver_pos'] }}"
                                                                    id="kt_roles_select_all"
                                                                    {{ in_array($permisosPorNombre['ver_pos'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_pos'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_perfil'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_perfil'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_perfil'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_perfil'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_perfil'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_perfil'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_categoria'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_categoria'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_categoria'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_categoria'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_categoria'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_categoria'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_categoria'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_categoria'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_categoria'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_categoria'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_categoria'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_categoria'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['eliminar_categoria'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_categoria'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_categoria'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_producto'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_producto'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_producto'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_producto'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_producto'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_producto'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_producto'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_producto'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_producto'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_producto'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_producto'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_producto'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['eliminar_producto'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_producto'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_producto'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_marca'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_marca'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_marca'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_marca'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_marca'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_marca'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_marca'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_marca'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_marca'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_marca'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_marca'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_marca'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['eliminar_marca'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_marca'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_marca'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_presentacion'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_presentacion'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_presentacion'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_presentacion'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_presentacion'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_presentacion'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_presentacion'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_presentacion'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_presentacion'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_presentacion'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_presentacion'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_presentacion'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['eliminar_presentacion'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_presentacion'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_presentacion'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_proveedor'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_proveedor'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_proveedor'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_proveedor'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_proveedor'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_proveedor'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_proveedor'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_proveedor'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_proveedor'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_proveedor'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_proveedor'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_proveedor'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['eliminar_proveedor'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_proveedor'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_proveedor'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_orden_compra'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_orden_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_orden_compra'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_orden_compra'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_orden_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_orden_compra'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_orden_compra'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_orden_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_orden_compra'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_orden_compra'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_orden_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_orden_compra'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_compra'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_compra'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_compra'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_compra'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_compra'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_compra'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_compra'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_compra'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_compra'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_cliente'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_cliente'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_cliente'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_cliente'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_cliente'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_cliente'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_cliente'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_cliente'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_cliente'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_cliente'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_cliente'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_cliente'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label" "="">
                                                                                        Editar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['eliminar_cliente'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_cliente'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_cliente'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_venta'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_venta'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_venta'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['mostrar_venta'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_venta'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_venta'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Mostar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['crear_venta'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_venta'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_venta'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Crear
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->

                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_venta'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_venta'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_venta'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_kardex'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_kardex'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_kardex'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                        value="{{ $permisosPorNombre['ver_ajuste'] }}" name="permission[]"
                                                                        {{ in_array($permisosPorNombre['ver_ajuste'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_ajuste'], $permisosActivados) ? '' : 'disabled' }}>
                                                                    <span class="form-check-label">
                                                                        Ver
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['editar_ajuste'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_ajuste'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_ajuste'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['ver_empleado'] }}" name="permission[]" {{ in_array($permisosPorNombre['ver_empleado'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_empleado'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['mostrar_empleado'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_empleado'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_empleado'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Mostar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['crear_empleado'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_empleado'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_empleado'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Crear
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['editar_empleado'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_empleado'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_empleado'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label" "="">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['eliminar_empleado'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_empleado'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_empleado'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['ver_usuario'] }}" name="permission[]" {{ in_array($permisosPorNombre['ver_usuario'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_usuario'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['mostrar_usuario'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_usuario'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_usuario'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Mostar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['crear_usuario'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_usuario'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_usuario'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Crear
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['editar_usuario'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_usuario'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_usuario'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label" "="">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['eliminar_usuario'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_usuario'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_usuario'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['ver_rol'] }}" name="permission[]" {{ in_array($permisosPorNombre['ver_rol'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_rol'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Ver
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->
                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['mostrar_rol'] }}" name="permission[]" {{ in_array($permisosPorNombre['mostrar_rol'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['mostrar_rol'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label">
                                                                                        Mostar
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['crear_rol'] }}" name="permission[]" {{ in_array($permisosPorNombre['crear_rol'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['crear_rol'], $permisosActivados) ? '' : 'disabled' }} >
                                                                                    <span class="form-check-label">
                                                                                        Crear
                                                                                    </span>
                                                                                </label>
                                                                                <!--end::Checkbox-->

                                                                                <!--begin::Checkbox-->
                                                                                <label class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['editar_rol'] }}" name="permission[]" {{ in_array($permisosPorNombre['editar_rol'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['editar_rol'], $permisosActivados) ? '' : 'disabled' }}>
                                                                                    <span class="form-check-label" "="">
                                                                        Editar
                                                                    </span>
                                                                </label>
                                                                <!--end::Checkbox-->
                                                                <!--begin::Checkbox-->
                                                                <label
                                                                    class="form-check form-check form-check-custom form-check-solid me-5 me-lg-15">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $permisosPorNombre['eliminar_rol'] }}" name="permission[]" {{ in_array($permisosPorNombre['eliminar_rol'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['eliminar_rol'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['ver_permiso'] }}" name="permission[]" {{ in_array($permisosPorNombre['ver_permiso'], $permisosAsignados) ? 'checked' : '' }} {{ in_array($permisosPorNombre['ver_permiso'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                                                    <input class="form-check-input" type="checkbox" value="{{ $permisosPorNombre['ver_registro'] }}" name="permission[]" {{ in_array($permisosPorNombre['ver_registro'], $permisosAsignados) ? 'checked' : '' }}  {{ in_array($permisosPorNombre['ver_registro'], $permisosActivados) ? '' : 'disabled' }}>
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
                                                    <button type="submit" id="kt_docs_formvalidation_text_submit"
                                                        class="btn btn-light-success">
                                                        <span class="indicator-label">Guardar cambios</span>
                                                        <span class="indicator-progress">Por favor espera...
                                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                    </button>
                                                    <!--end::Button-->
                                                </div>

                                                </div>
                                                <!--end::Main column-->
                                            </form>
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
                    // Define form element
                    const form = document.getElementById('kt_docs_formvalidation_text');

                    // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                    var validator = FormValidation.formValidation(
                        form, {
                            fields: {
                                'rol_name': {
                                    validators: {
                                        notEmpty: {
                                            message: 'Se requiere la entrada de texto'
                                        },
                                        stringLength: {
                                            min: 3,
                                            max: 50,
                                            message: 'El nombre de la categoría debe tener entre 3 y 50 caracteres'
                                        },

                                    }
                                },
                                'permission[]': {
                                    validators: {
                                        notEmpty: {
                                            message: 'Se requiere la entrada del checkbox'
                                        }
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
