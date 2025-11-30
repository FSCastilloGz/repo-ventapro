@extends('dashboard.app')
@section('title', 'Roles')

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
                            Roles</h1>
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
                    <!--begin::Row-->
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-5 g-xl-9">
                        @foreach ($roles as $rol)
                            <!--begin::Col-->
                            <div class="col-md-4">
                                <!--begin::Card-->
                                <div class="card card-flush h-md-100">
                                    <!--begin::Card header-->
                                    <div class="card-header">
                                        <!--begin::Card title-->
                                        <div class="card-title">
                                            <h2>{{ $rol->nombre_rol_usuario }}</h2>
                                        </div>
                                        <!--end::Card title-->
                                    </div>
                                    <!--end::Card header-->
                                    <!--begin::Card body-->
                                    <div class="card-body pt-1">
                                        <!--begin::Users-->
                                        <div class="fw-bold text-gray-600 mb-5">Usuarios totales con este rol:
                                            {{ $rol->cantidad_usuarios }}</div>
                                        <div class="fw-bold text-gray-600 mb-5">Estado:
                                            {{ $rol->estado == '1' ? 'Activo' : 'Inactivo' }}</div>
                                        <!--end::Users-->
                                        <!--begin::Permissions-->
                                        <div class="d-flex flex-column text-gray-600">
                                            @if (isset($rolesPorPermiso[$rol->id_rol_usuario]))
                                                @foreach ($rolesPorPermiso[$rol->id_rol_usuario] as $permission)
                                                    @if ($loop->index < 6)
                                                        <div class="d-flex align-items-center py-2">
                                                            <span
                                                                class="bullet bg-primary me-3"></span>{{ $permission->nombre }}
                                                        </div>
                                                    @elseif ($loop->index == 6)
                                                        <div class="d-flex align-items-center py-2">
                                                            <span class="bullet bg-warning me-3"></span><em>...y más
                                                                permisos</em>
                                                        </div>
                                                        @break
                                                    @endif
                                                @endforeach
                                            @else
                                                <em>Sin roles</em>
                                            @endif
                                        </div>
                                        <!--end::Permissions-->
                                    </div>
                                    <!--end::Card body-->
                                    <!--begin::Card footer-->
                                    <div class="card-footer text-end flex-wrap pt-0">
                                        
                                        <a href="#"
                                            class="btn btn-light btn-active-light-primary btn-flex btn-center"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Acciones
                                            <i class="ki-duotone ki-down fs-5 ms-1"></i></a>
                                        <!--begin::Menu-->
                                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                            data-kt-menu="true">
                                            @permiso('mostrar_rol')
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="{{ route('rol.show', $rol->id_rol_usuario) }}"
                                                    class="menu-link px-3">Mostrar</a>
                                            </div>
                                            <!--end::Menu item-->
                                            @endpermiso
                                            @permiso('editar_rol')
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3">
                                                <a href="{{ route('rol.edit', $rol->id_rol_usuario) }}"
                                                    class="menu-link px-3">Editar</a>
                                            </div>
                                            <!--end::Menu item-->
                                            @endpermiso
                                            <!--begin::Menu item-->
                                            @if ($rol->estado == '1')
                                                @permiso('editar_rol')
                                                    <div class="menu-item px-3">
                                                        <a href="{{ route('rol.status', $rol->id_rol_usuario) }}"
                                                            class="menu-link px-3">Desactivar</a>
                                                    </div>
                                                @endpermiso
                                            @else
                                                @permiso('editar_rol')
                                                <div class="menu-item px-3">
                                                    <a href="{{ route('rol.status', $rol->id_rol_usuario) }}"
                                                        class="menu-link px-3">Activar</a>
                                                </div>
                                                @endpermiso
                                                @if ($rol->cantidad_usuarios == 0)
                                                    @permiso('eliminar_rol')
                                                    <div class="menu-item px-3">
                                                        <a onclick="showSwalModule('{{ $rol->id_rol_usuario }}')"
                                                            id="Id" class="menu-link px-3"
                                                            data-kt-filter="delete_row">Eliminar</a>
                                                    </div>
                                                    @endpermiso
                                                @endif
                                            @endif
                                            <!--end::Menu item-->
                                        </div>
                                        <!--end::Menu-->
                                    </div>
                                    <!--end::Card footer-->
                                </div>
                                <!--end::Card-->
                            </div>
                            <!--end::Col-->
                        @endforeach
                        <!--begin::Add new card-->
                        @permiso('crear_rol')
                        <div class="col-md-4">
                            <!--begin::Card-->
                            <div class="card h-md-100">
                                <!--begin::Card body-->
                                <div class="card-body d-flex flex-center">
                                    <!--begin::Button-->
                                    <a href="{{ route('rol.create') }}"
                                        class="btn btn-clear d-flex flex-column flex-center">
                                        <!--begin::Illustration-->
                                        <img src="{{ asset('media/illustrations/sketchy-1/4.png') }}" alt=""
                                            class="mw-100 mh-150px mb-7" />
                                        <!--end::Illustration-->
                                        <!--begin::Label-->
                                        <div class="fw-bold fs-3 text-gray-600 text-hover-primary">Agregar un nuevo rol
                                        </div>
                                        <!--end::Label-->
                                    </a>
                                    <!--begin::Button-->
                                </div>
                                <!--begin::Card body-->
                            </div>
                            <!--begin::Card-->
                        </div>
                        @endpermiso
                        <!--begin::Add new card-->
                    </div>
                    <!--end::Row-->
                    <!--begin::Modals-->

                    <!--end::Modals-->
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
    {{-- <script src="{{ asset('js/custom/ventapro/datatable.js') }}"></script> --}}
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
                    const deleteUrl = `{{ route('rol.delete', ['id' => ':id']) }}`.replace(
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
