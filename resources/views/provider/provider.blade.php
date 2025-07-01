@extends('dashboard.app')
@section('title', 'Proveedores')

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
                            Proveedores</h1>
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
                            <li class="breadcrumb-item text-muted">Compras</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                    <!--begin::Actions-->
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <!--begin::Secondary button-->
                        <!--end::Secondary button-->
                        <!--begin::Primary button-->
                        <!--begin::Export dropdown-->
                        <button type="button" class="btn btn-sm fw-bold btn-light-info" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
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
                        <!--begin::Hide default export buttons-->
                        <div id="kt_datatable_example_buttons" class="d-none"></div>
                        <!--end::Hide default export buttons-->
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
                    <!--begin::Category-->
                    <div class="card card-flush">
                        <!--begin::Card header-->
                        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <!--begin::Search-->
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-filter="search"
                                        class="form-control form-control-solid w-250px ps-12"
                                        placeholder="Buscar proveedor" />
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--end::Card title-->
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-docs-table-toolbar="base">
                                <!--begin::Filter-->
                                <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-end">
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
                                <!--begin::Menu wrapper-->
                                <div>
                                    <!--begin::Toggle-->
                                    <button type="button" class="btn btn-light-success rotate"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start"
                                        data-kt-menu-offset="30px, 30px">
                                        Agregar proveedor
                                        <span class="svg-icon fs-3 rotate-180 ms-3 me-0"><i
                                                class="ki-duotone ki-plus fs-2"></i></span>
                                    </button>
                                    <!--end::Toggle-->

                                    <!--begin::Menu-->
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-auto min-w-200 mw-300px"
                                        data-kt-menu="true">
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="{{ route('provider.natural.create') }}" class="menu-link px-3">
                                                Agregar persona natural
                                            </a>
                                        </div>
                                        <!--end::Menu item-->

                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="{{ route('provider.legal.create') }}" class="menu-link px-3">
                                                Agregar persona juridica
                                            </a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                </div>
                                <!--end::Dropdown wrapper-->
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <!--begin::Table-->
                            <div class="table-responsive">

                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_example">
                                    <thead>
                                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-250px text-center">Proveedor</th>
                                            <th class="min-w-150px text-center">Direccion</th>
                                            <th class="min-w-150px text-center">Telefono</th>
                                            <th class="min-w-150px text-center">Correo</th>
                                            <th class="min-w-150px text-center">tipo de documento</th>
                                            <th class="min-w-150px text-center">Numero de documento</th>
                                            <th class="min-w-150px text-center">Tipo de proveedor</th>
                                            <th class="min-w-150px text-center">Estado</th>
                                            <th class="text-end min-w-70px">Comportamiento</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @foreach ($providers as $provider)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Thumbnail-->
                                                        @if ($provider->tipo_proveedor == 1)
                                                            <a href="{{ route('provider.natural.edit', $provider->id_proveedor) }}"
                                                                class="symbol symbol-50px">
                                                                @if ($provider->tipo_proveedor == 1)
                                                                    @if ($provider->pena_imagen != null)
                                                                        <span class="symbol-label"
                                                                            style="background-image:url('{{ asset('storage/' . $provider->pena_imagen) }}');"></span>
                                                                    @else
                                                                        <div
                                                                            class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                            {{ substr($provider->nombre, 0, 1) }}</div>
                                                                    @endif
                                                                @else
                                                                    @if ($provider->peju_imagen != null)
                                                                        <span class="symbol-label"
                                                                            style="background-image:url('{{ asset('storage/' . $provider->peju_imagen) }}');"></span>
                                                                    @else
                                                                        <div
                                                                            class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                            {{ substr($provider->nombre_comercial, 0, 1) }}
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                            </a>
                                                        @else
                                                            <a href="{{ route('provider.legal.edit', $provider->id_proveedor) }}"
                                                                class="symbol symbol-50px">
                                                                @if ($provider->tipo_proveedor == 1)
                                                                    @if ($provider->pena_imagen != null)
                                                                        <span class="symbol-label"
                                                                            style="background-image:url('{{ asset('storage/' . $provider->pena_imagen) }}');"></span>
                                                                    @else
                                                                        <div
                                                                            class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                            {{ substr($provider->nombre, 0, 1) }}</div>
                                                                    @endif
                                                                @else
                                                                    @if ($provider->peju_imagen != null)
                                                                        <span class="symbol-label"
                                                                            style="background-image:url('{{ asset('storage/' . $provider->peju_imagen) }}');"></span>
                                                                    @else
                                                                        <div
                                                                            class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                            {{ substr($provider->nombre_comercial, 0, 1) }}
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                            </a>
                                                        @endif
                                                        <!--end::Thumbnail-->
                                                        <div class="ms-5">
                                                            <!--begin::Title-->
                                                            @if ($provider->tipo_proveedor == 1)
                                                                <a href="{{ route('provider.natural.edit', $provider->id_proveedor) }}"
                                                                    class="text-gray-800 text-hover-primary fs-5 fw-bold mb-1"
                                                                    data-kt-ecommerce-category-filter="category_name"
                                                                    id="category_name">{{ $provider->nombre }}</a>
                                                            @else
                                                                <a href="{{ route('provider.legal.edit', $provider->id_proveedor) }}"
                                                                    class="text-gray-800 text-hover-primary fs-5 fw-bold mb-1"
                                                                    data-kt-ecommerce-category-filter="category_name"
                                                                    id="category_name">{{ $provider->nombre_comercial }}
                                                                </a>
                                                            @endif
                                                            <!--end::Title-->
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if ($provider->detalle_via == null)
                                                        <div class="text-muted fs-7 fw-bold">No disponible</div>
                                                    @else
                                                        <div class="text-muted fs-7 fw-bold" id="category_description">
                                                            {{ $provider->detalle_via }} {{ $provider->numero }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($provider->numero_telefono == null)
                                                        <div class="text-muted fs-7 fw-bold">No disponible</div>
                                                    @else
                                                        <div class="text-muted fs-7 fw-bold" id="category_description">
                                                            {{ $provider->numero_telefono }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($provider->tipo_proveedor == 1)
                                                        @if ($provider->pena_correo_electronico == null)
                                                            <div class="text-muted fs-7 fw-bold">No disponible</div>
                                                        @else
                                                            <div class="text-muted fs-7 fw-bold"
                                                                id="category_description">
                                                                {{ $provider->pena_correo_electronico }}</div>
                                                        @endif
                                                    @else
                                                        @if ($provider->peju_correo_electronico == null)
                                                            <div class="text-muted fs-7 fw-bold">No disponible</div>
                                                        @else
                                                            <div class="text-muted fs-7 fw-bold"
                                                                id="category_description">
                                                                {{ $provider->peju_correo_electronico }}</div>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($provider->nombre_documento == null)
                                                        <div class="text-muted fs-7 fw-bold">No disponible</div>
                                                    @else
                                                        <div class="text-muted fs-7 fw-bold" id="category_description">
                                                            {{ $provider->nombre_documento }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($provider->numero_documento == null)
                                                        <div class="text-muted fs-7 fw-bold">No disponible</div>
                                                    @else
                                                        <div class="text-muted fs-7 fw-bold" id="category_description">
                                                            {{ $provider->numero_documento }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <!--begin::Badges-->
                                                    <div class="badge badge-light-{{ $provider->tipo_proveedor == '1' ? 'primary' : 'info' }} fw-bold"
                                                        id="category_status_badge">
                                                        {{ $provider->tipo_proveedor == '1' ? 'Persona natural' : 'Persona juridica' }}
                                                    </div>
                                                    <!--end::Badges-->
                                                </td>
                                                <td data-filter="{{ $provider->estado == '1' ? 'Activo' : 'Inactivo' }}"
                                                    class="text-center">
                                                    <!--begin::Badges-->
                                                    <div class="badge badge-light-{{ $provider->estado == '1' ? 'success' : 'danger' }} fw-bold"
                                                        id="category_status_badge">
                                                        {{ $provider->estado == '1' ? 'Activo' : 'Inactivo' }}</div>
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
                                                        <!--begin::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('provider.show', $provider->id_proveedor) }}"
                                                                class="menu-link px-3">Mostrar</a>
                                                        </div>
                                                        <!--end::Menu item-->
                                                        <!--begin::Menu item-->
                                                        @if ($provider->tipo_proveedor == 1)
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('provider.natural.edit', $provider->id_proveedor) }}"
                                                                    class="menu-link px-3">Editar</a>
                                                            </div>
                                                        @else
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('provider.legal.edit', $provider->id_proveedor) }}"
                                                                    class="menu-link px-3">Editar</a>
                                                            </div>
                                                        @endif
                                                        <!--end::Menu item-->
                                                        <!--begin::Menu item-->
                                                        @if ($provider->estado == '1')
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('provider.status', $provider->id_proveedor) }}"
                                                                    class="menu-link px-3">Desactivar</a>
                                                            </div>
                                                        @else
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('provider.status', $provider->id_proveedor) }}"
                                                                    class="menu-link px-3">Activar</a>
                                                            </div>
                                                            <div class="menu-item px-3">
                                                                <a onclick="showSwalModule('{{ $provider->id_proveedor }}')"
                                                                    id="Id" class="menu-link px-3"
                                                                    data-kt-filter="delete_row">Eliminar</a>
                                                            </div>
                                                        @endif
                                                        <!--end::Menu item-->
                                                    </div>
                                                    <!--end::Menu-->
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
                    <!--end::Category-->
                </div>
                <!--end::Content container-->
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
    <script src="{{ asset('js/custom/ventapro/datatable.js') }}"></script>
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
                    const deleteUrl = `{{ route('provider.delete', ['id' => ':id']) }}`.replace(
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
