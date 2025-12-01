@extends('dashboard.app')
@section('title', 'Mostrar usuario')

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
                            Mostrar usuario</h1>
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
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('user.index') }}" class="text-muted text-hover-primary">Usuarios</a>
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
                                        @if ($estado_user == 1)
                                            <option value="published">Activo</option>
                                        @else
                                            <option value="unpublished">Inactivo</option>
                                        @endif
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca el estado de la categoría. Por defecto, se
                                        establece en "Activo".</div> --}}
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
                                        <label class="required form-label">Empleado</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <div class="border rounded">
                                            <select id="kt_docs_select2_rich_content" class="form-select form-select-solid"
                                                data-placeholder="Seleccione una opción" name="employee"
                                                {{-- data-allow-clear="true"  --}}
                                                disabled>
                                                <option></option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{ $employee->id_empleado }}" 
                                                            @if ($employee->numero_documento)
                                                                data-kt-rich-content-subcontent="{{$employee->numero_documento}}"
                                                            @else
                                                            data-kt-rich-content-subcontent="No disponible"
                                                            @endif
                                                             data-kt-rich-content-icon-symbol="{{ substr($employee->nombre, 0, 1) }}"
                                                        data-kt-rich-content-icon="{{ asset('storage/' . $employee->pena_imagen) }}" {{ $employee->id_actor == $id_actor_user ? 'selected' : '' }}
                                                         data-kt-rich-content = "{{ $employee->pena_imagen }}">
                                                        {{ $employee->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!--end::Editor-->
                                        <!--begin::Description-->
                                        {{-- <div class="text-muted fs-7">Se requiere un nombre y se recomienda ser
                                            único.</div> --}}
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="mb-10 fv-row">
                                        <!--begin::Label-->
                                        <label class="required form-label">Nombre</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="name" class="form-control form-control-solid mb-2"
                                            placeholder="Nombre" value="{{$usuario_user}}" readonly/>
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        {{-- <div class="text-muted fs-7">Se requiere un alias y se recomienda ser
                                            único.</div> --}}
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="mb-10 fv-row">
                                        <!--begin::Label-->
                                        <label class="required form-label">Contraseña</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="confirm_password"
                                            class="form-control form-control-solid mb-2" placeholder="" value="************"  readonly/>
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        {{-- <div class="text-muted fs-7">Se requiere un alias y se recomienda ser
                                            único.</div> --}}
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Rol</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <select class="form-select form-select-solid" data-control="select2" name="rol"
                                            data-placeholder="Seleccione una opción" disabled>
                                            <option></option>
                                            @foreach ($roles as $rol)
                                                <option value="{{ $rol->id_rol_usuario }}" {{ $rol->id_rol_usuario == $id_rol_usuario_user ? 'selected' : '' }}>{{ $rol->nombre_rol_usuario }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <!--end::Editor-->
                                        <!--begin::Description-->
                                        {{-- <div class="text-muted fs-7">Establezca una descripción para la categoría para
                                            mejorar la visibilidad.</div> --}}
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->

                                </div>
                                <!--end::Card header-->
                            </div>
                            <!--end::General options-->
                            <div class="d-flex justify-content-end">
                                <!--begin::Button-->
                                <a class="btn btn-light-primary" href="{{ route('user.index') }}">Regresar</a>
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
        // Format options
        const optionFormat = (item) => {
            if (!item.id) {
                return item.text;
            }

            var span = document.createElement('span');
            var template = '';

            if (item.element.getAttribute('data-kt-rich-content') === '') {

                template += '<div class="d-flex align-items-center">';
                template += '<div class="symbol symbol-40px">';
                template += '<span class="symbol-label bg-light-primary text-primary fs-6 me-3 fw-bolder">' + item.element.getAttribute('data-kt-rich-content-icon-symbol') + '</span>';
                template += '</div>';
                template += '<div class="d-flex flex-column">';
                template += '<span class="fs-4 fw-bold lh-1">' + item.text + '</span>';
                template += '<span class="text-muted fs-7">' + item.element.getAttribute(
                    'data-kt-rich-content-subcontent') + '</span>';
                template += '</div>';
                template += '</div>';

            } else {
                template += '<div class="d-flex align-items-center">';
                template += '<div class="symbol symbol-40px">';
                template += '<img src="' + item.element.getAttribute('data-kt-rich-content-icon') +
                    '" class="symbol me-3" alt="' + item.text + '"/>';
                template += '</div>';
                template += '<div class="d-flex flex-column">';
                template += '<span class="fs-4 fw-bolder lh-1">' + item.text + '</span>';
                template += '<span class="text-muted fs-7">' + item.element.getAttribute(
                    'data-kt-rich-content-subcontent') + '</span>';
                template += '</div>';
                template += '</div>';
            }

            span.innerHTML = template;

            return $(span);
        }

        // Init Select2 --- more info: https://select2.org/
        $('#kt_docs_select2_rich_content').select2({
            placeholder: "Seleccione una opción",
            // minimumResultsForSearch: 5,
            templateSelection: optionFormat,
            templateResult: optionFormat,

        });
    </script>
    <!--end::Custom Javascript-->
@endpush
