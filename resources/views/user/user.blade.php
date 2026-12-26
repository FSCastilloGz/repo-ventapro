@extends('dashboard.app')
@section('title', 'Usuarios')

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
                            Usuarios</h1>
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
                    <div class="card">
                        <!--begin::Card header-->
                        <div class="card-header border-0 pt-6">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <!--begin::Search-->
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-filter="search"
                                        class="form-control form-control-solid w-250px ps-13" placeholder="Buscar" />
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--begin::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar">
                                <!--begin::Toolbar-->
                                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                                    <div class="btn-dos">
                                        <!--begin::Filter-->
                                        <button type="button" class="btn btn-light-primary me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-filter fs-2"><span class="path1"></span><span
                                                    class="path2"></span></i> Filtrar
                                        </button>
                                        <!--begin::Menu 1-->
                                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                                            id="kt-toolbar-filter" style="">
                                            <!--begin::Header-->
                                            <div class="px-7 py-5">
                                                <div class="fs-4 text-gray-900 fw-bold">Opciones de filtro</div>
                                            </div>
                                            <!--end::Header-->

                                            <!--begin::Separator-->
                                            <div class="separator border-gray-200"></div>
                                            <!--end::Separator-->

                                            <!--begin::Content-->
                                            <div class="px-7 py-5">
                                                <!--begin::Input group-->
                                                <div class="mb-10">
                                                    <!--begin::Label-->
                                                    <label class="form-label fs-5 fw-semibold mb-3">Tipo de estado:</label>
                                                    <!--end::Label-->

                                                    <!--begin::Options-->
                                                    <div class="d-flex flex-column flex-wrap fw-semibold"
                                                        data-kt-docs-table-filter="name_type">
                                                        <!--begin::Option-->
                                                        <label
                                                            class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                            <input class="form-check-input" type="radio" name="name_type"
                                                                value="all" checked="checked">
                                                            <span class="form-check-label text-gray-600">
                                                                Todo
                                                            </span>
                                                        </label>
                                                        <!--end::Option-->

                                                        <!--begin::Option-->
                                                        <label
                                                            class="form-check form-check-sm form-check-custom form-check-solid mb-3 me-5">
                                                            <input class="form-check-input" type="radio" name="name_type"
                                                                value="Activo">
                                                            <span class="form-check-label text-gray-600">
                                                                Activo
                                                            </span>
                                                        </label>
                                                        <!--end::Option-->

                                                        <!--begin::Option-->
                                                        <label
                                                            class="form-check form-check-sm form-check-custom form-check-solid mb-3">
                                                            <input class="form-check-input" type="radio" name="name_type"
                                                                value="Inactivo">
                                                            <span class="form-check-label text-gray-600">
                                                                Inactivo
                                                            </span>
                                                        </label>
                                                        <!--end::Option-->
                                                    </div>
                                                    <!--end::Options-->
                                                </div>
                                                <!--end::Input group-->

                                                <!--begin::Actions-->
                                                <div class="d-flex justify-content-end">
                                                    <button type="reset" class="btn btn-light btn-active-light-help me-2"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="reset">Reiniciar</button>

                                                    <button type="submit" class="btn btn-light-primary"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="filter">Aplicar</button>
                                                </div>
                                                <!--end::Actions-->
                                            </div>
                                            <!--end::Content-->
                                        </div>
                                        <!--end::Filter-->

                                    </div>
                                    <div class="btn-uno">
                                        <!--begin::Export dropdown-->
                                        <button type="button" class="btn fw-bold btn-light-info me-3"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-exit-up fs-2"><span class="path1"></span><span
                                                    class="path2"></span></i>
                                            Exportar
                                        </button>
                                        <!--begin::Menu-->
                                        <div id="kt_datatable_example_export_menu"
                                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                            data-kt-menu="true">
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="copy">
                                                    Copiar al portapapeles
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="excel">
                                                    Exportar como Excel
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="csv">
                                                    Exportar como CSV
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="pdf">
                                                    Exportar como PDF
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                        </div>
                                        <!--end::Menu-->
                                        <!--end::Export dropdown-->
                                    </div>
                                    <!--begin::Hide default export buttons-->
                                    <div id="kt_datatable_example_buttons" class="d-none"></div>
                                    <!--end::Hide default export buttons-->
                                    <!--end::Export-->
                                    @permiso('crear_usuario')
                                    <!--begin::Add user-->
                                    <a href="{{ route('user.create') }}" type="button" class="btn btn-light-success">
                                        <i class="ki-duotone ki-add-item fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                        Agregar
                                    </a> 
                                    <!--end::Add user-->
                                    @endpermiso
                                </div>
                                <!--end::Toolbar-->
                                <!--begin::Group actions-->
                                <div class="d-flex justify-content-end align-items-center d-none"
                                    data-kt-user-table-toolbar="selected">
                                    <div class="fw-bold me-5">
                                        <span class="me-2" data-kt-user-table-select="selected_count"></span>Selected
                                    </div>
                                    <button type="button" class="btn btn-danger"
                                        data-kt-user-table-select="delete_selected">Delete Selected</button>
                                </div>
                                <!--end::Group actions-->
                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body py-4">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_example">
                                    <thead>
                                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">

                                            <th class="min-w-125px">Empleado</th>
                                            <th class="min-w-125px">Usuario</th>
                                            <th class="min-w-125px">rol</th>
                                            <th class="min-w-125px">Último inicio de sesión</th>
                                            <th class="min-w-125px">Fecha unida</th>
                                            <th class="min-w-100px">Estado</th>
                                            <th class="text-end min-w-100px">Comportamiento</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-600 fw-semibold">
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Thumbnail-->
                                                        <a 
                                                        @permiso('editar_usuario')
                                                        href="{{ route('user.edit', $user->id_usuario) }}"
                                                        @endpermiso
                                                            class="symbol symbol-50px">
                                                            @if ($user->pena_imagen != null)
                                                                <span class="symbol-label"
                                                                    style="background-image:url('{{ asset('storage/' . $user->pena_imagen) }}');"></span>
                                                            @else
                                                                <div
                                                                    class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                    {{ substr($user->nombre, 0, 1) }}</div>
                                                            @endif
                                                        </a><!--end::Thumbnail-->
                                                        <div class="ms-5"><!--begin::Title--><a
                                                            @permiso('editar_usuario')
                                                                href="{{ route('user.edit', $user->id_usuario) }}"
                                                            @endpermiso
                                                                class="text-gray-800 text-hover-primary fs-5 fw-bold mb-1"
                                                                data-kt-ecommerce-user-filter="user_name"
                                                                id="user_name">{{ $user->nombre }}
                                                                {{ $user->apellido_paterno }}</a>
                                                            <!--end::Title-->
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $user->usuario }}</td>
                                                <td>{{ $user->nombre_rol_usuario }}</td>
                                                <td>
                                                    <div class="badge badge-light fw-bold">
                                                        {{ \Carbon\Carbon::parse($user->inicio)->diffForHumans() }}</div>
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($user->creado_en)->translatedFormat('d \d\e F \d\e Y, g:i a') }}
                                                </td>
                                                <td data-filter="{{ $user->estado_usuario == '1' ? 'Activo' : 'Inactivo' }}"
                                                    class="">
                                                    <!--begin::Badges-->
                                                    <div class="badge badge-light-{{ $user->estado_usuario == '1' ? 'success' : 'danger' }} fw-bold"
                                                        id="user_status_badge">
                                                        {{ $user->estado_usuario == '1' ? 'Activo' : 'Inactivo' }}</div>
                                                    <!--end::Badges-->
                                                </td>
                                                <td class="text-end">
                                                    <a href="#"
                                                        class="btn btn-sm btn-light btn-active-light-primary btn-flex btn-center"
                                                        data-kt-menu-trigger="click"
                                                        data-kt-menu-placement="bottom-end">Acciones
                                                        <i class="ki-duotone ki-down fs-5 ms-1"></i></a>
                                                    <!--begin::Menu-->
                                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                                        data-kt-menu="true">
                                                        @permiso('mostrar_usuario')
                                                        <!--begin::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('user.show', $user->id_usuario) }}"
                                                                class="menu-link px-3">Mostrar</a>
                                                        </div>
                                                        <!--end::Menu item-->
                                                        @endpermiso
                                                        @permiso('editar_usuario')
                                                        <!--begin::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('user.edit', $user->id_usuario) }}"
                                                                class="menu-link px-3">Editar</a>
                                                        </div>
                                                        <!--end::Menu item-->
                                                        @endpermiso
                                                        <!--begin::Menu item-->
                                                        @if ($user->estado_usuario == '1')
                                                            @permiso('editar_usuario')
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('user.status', $user->id_usuario) }}"
                                                                    class="menu-link px-3">Desactivar</a>
                                                            </div>
                                                            @endpermiso
                                                        @else
                                                            @permiso('editar_usuario')
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('user.status', $user->id_usuario) }}"
                                                                    class="menu-link px-3">Activar</a>
                                                            </div>
                                                            @endpermiso
                                                            @if ($user->cantidad_comprobante == 0)
                                                                @permiso('eliminar_usuario')
                                                                <div class="menu-item px-3">
                                                                    <a onclick="showSwalModule('{{ $user->id_usuario }}')"
                                                                        id="Id" class="menu-link px-3"
                                                                        data-kt-filter="delete_row">Eliminar</a>
                                                                </div>
                                                                @endpermiso
                                                            @endif
                                                        @endif
                                                        <!--end::Menu item-->
                                                    </div>
                                                    <!--end::Menu-->
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--end::Table-->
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
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}"></script>

    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    <script src="{{ asset('js/user/user.js') }}"></script>
    <script>
        function showSwalModule(Id) {
            Swal.fire({
                text: "¿Estás seguro de que deseas eliminar este registro?",
                icon: "warning",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "¡Sí, eliminar!",
                cancelButtonText: "Cancelar",
                cancelButtonClass: "btn btn-light-primary",
                customClass: {
                    confirmButton: "btn btn-light-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Replace 'author.destroy' with the actual route name for deletion
                    const deleteUrl = `{{ route('user.delete', ['id' => ':id']) }}`.replace(
                        ':id', Id);

                    // Redirect to the delete URL
                    window.location.href = deleteUrl;
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        text: "Acción cancelada",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "¡Ok lo tengo!",
                        customClass: {
                            confirmButton: "btn btn-light-primary"
                        }
                    });
                }
            });
        }
    </script>
    <!--end::Custom Javascript-->
@endpush
