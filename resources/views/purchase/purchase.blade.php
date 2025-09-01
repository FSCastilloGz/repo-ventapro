@extends('dashboard.app')
@section('title', 'Compras')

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
                            Compras</h1>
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
                    <!--begin::purchase-->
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
                                        class="form-control form-control-solid w-250px ps-12" placeholder="Buscar" />
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--end::Card title-->
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-docs-table-toolbar="base">
                                <!--begin::Search-->
                                <div id="kt_header_searchs" class="headerd-flex align-items-stretch"
                                    data-kt-search-keypress="true" data-kt-search-min-length="2"
                                    data-kt-search-enter="enter" data-kt-search-layout="menu" data-kt-menu-trigger="auto"
                                    data-kt-menu-overflow="false" data-kt-menu-permanent="true"
                                    data-kt-menu-placement="bottom-end">
                                    <!--begin::Search toggle-->
                                    <div class="d-flex align-items-center" data-kt-search-element="toggle"
                                        id="kt_header_search_toggle">
                                        <div
                                            class="btn btn-custom btn-light-warning d-flex align-items-center gap-2 px-4 me-3">
                                            <i class="ki-duotone ki-file fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <span class="fw-semibold">Cancelar</span>
                                        </div>
                                    </div>
                                    <!--end::Search toggle-->
                                    <!--begin::Menu-->
                                    <div data-kt-search-element="content"
                                        class="menu menu-sub menu-sub-dropdown p-7 w-325px w-md-375px">
                                        <!--begin::Wrapper-->
                                        <div data-kt-search-element="wrapper">
                                            <!--begin::Form-->
                                            <form data-kt-search-element="form" class="w-100 position-relative mb-3"
                                                autocomplete="off">
                                                <!--begin::Icon-->
                                                <i
                                                    class="ki-duotone ki-magnifier fs-2 text-gray-500 position-absolute top-50 translate-middle-y ms-4">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <!--end::Icon-->
                                                <!--begin::Input-->
                                                <input type="text"
                                                    class="search-input form-control form-control-solid ps-12"
                                                    name="search" value="" placeholder="Buscar..."
                                                    data-kt-search-element="input" />
                                                <!--end::Input-->
                                                <!--begin::Spinner-->
                                                <span
                                                    class="search-spinner position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-1"
                                                    data-kt-search-element="spinner">
                                                    <span
                                                        class="spinner-border h-15px w-15px align-middle text-gray-500"></span>
                                                </span>
                                                <!--end::Spinner-->
                                                <!--begin::Reset-->
                                                <span
                                                    class="search-reset btn btn-flush btn-active-color-primary position-absolute top-50 end-0 translate-middle-y lh-0 d-none"
                                                    data-kt-search-element="clear">
                                                    <i class="ki-duotone ki-cross fs-2 fs-lg-1 me-0">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </span>
                                                <!--end::Reset-->
                                            </form>
                                            <!--end::Form-->
                                            <!--begin::Separator-->
                                            <div class="separator border-gray-200 mb-6"></div>
                                            <!--end::Separator-->
                                            <!--begin::Recently viewed-->
                                            <div data-kt-search-element="results" class="d-none">
                                                <!--begin::Items-->
                                                <div class="scroll-y mh-200px mh-lg-350px">
                                                    @foreach ($purchaseorders as $purchaseorder)
                                                        <!--begin::Item-->
                                                        <a href="{{ route('purchase.edit', $purchaseorder->id_compra) }}"
                                                            class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">
                                                            <!--begin::Symbol-->
                                                            <div class="symbol symbol-40px me-4">
                                                                <img src="assets/media/avatars/300-6.jpg" alt="" />
                                                            </div>
                                                            <!--end::Symbol-->
                                                            <!--begin::Title-->
                                                            <div
                                                                class="d-flex flex-column justify-content-start fw-semibold">
                                                                <span
                                                                    class="fs-6 fw-semibold">{{ $purchaseorder->serie }}-{{ $purchaseorder->numero_comprobante }}</span>
                                                                <span
                                                                    class="fs-7 fw-semibold text-muted">{{ $purchaseorder->nombre_comprobante }}</span>
                                                            </div>
                                                            <!--end::Title-->
                                                        </a>
                                                        <!--end::Item-->
                                                    @endforeach
                                                </div>
                                                <!--end::Items-->
                                            </div>
                                            <!--end::Recently viewed-->
                                            <!--begin::Recently viewed-->
                                            <div class="mb-5" data-kt-search-element="main">
                                                {{-- <!--begin::Heading-->
                                                <div class="d-flex flex-stack fw-semibold mb-4">
                                                    <!--begin::Label-->
                                                    <span class="text-muted fs-6 me-2">Recientemente buscado:</span>
                                                    <!--end::Label-->
                                                </div>
                                                <!--end::Heading--> --}}
                                                <!--begin::Items-->
                                                <div class="scroll-y mh-200px mh-lg-325px">
                                                    <!--begin::Item-->
                                                    @if ($purchaseorders)
                                                        @foreach ($purchaseorders as $purchaseorder)
                                                            <!--begin::Item-->
                                                            <a href="{{ route('purchase.edit', $purchaseorder->id_compra) }}"
                                                                class="d-flex text-gray-900 text-hover-primary align-items-center mb-5">
                                                                <!--begin::Symbol-->
                                                                <div class="symbol symbol-40px me-4">
                                                                    @if ($purchaseorder->imagen_visible)
                                                                        <img src="{{ asset('storage/' . $purchaseorder->imagen_visible) }}"
                                                                            alt="" />
                                                                    @else
                                                                        <span
                                                                            class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                            {{ substr($purchaseorder->nombre_visible, 0, 1) }}</span>
                                                                    @endif
                                                                </div>
                                                                <!--end::Symbol-->
                                                                <!--begin::Title-->
                                                                <div
                                                                    class="d-flex flex-column justify-content-start fw-semibold">
                                                                    <span
                                                                        class="fs-6 fw-semibold">{{ $purchaseorder->serie }}-{{ $purchaseorder->numero_comprobante }}</span>
                                                                    <span
                                                                        class="fs-7 fw-semibold text-muted">{{ $purchaseorder->nombre_comprobante }}</span>
                                                                </div>
                                                                <!--end::Title-->
                                                            </a>
                                                            <!--end::Item-->
                                                        @endforeach
                                                    @else
                                                    <div class="text-center">

                                                        <!--begin::Icon-->
                                                        <div class="pt-10 pb-10">
                                                            <i class="ki-duotone ki-search-list fs-4x opacity-50">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                            </i>
                                                        </div>
                                                        <!--end::Icon-->
                                                        <!--begin::Message-->
                                                        <div class="pb-15 fw-semibold">
                                                            <h3 class="text-gray-600 fs-5 mb-2">No se encontró ninguna orden de compra
                                                            </h3>
                                                            <div class="text-muted fs-7">Vuelva a intentarlo creando una orden de compra
                                                            </div>
                                                        </div>
                                                        <!--end::Message-->
                                                    </div>
                                                    @endif
                                                    <!--end::Item-->
                                                </div>
                                                <!--end::Items-->
                                            </div>
                                            <!--end::Recently viewed-->
                                            <!--begin::Empty-->
                                            <div data-kt-search-element="empty" class="text-center d-none">
                                                <!--begin::Icon-->
                                                <div class="pt-10 pb-10">
                                                    <i class="ki-duotone ki-search-list fs-4x opacity-50">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                </div>
                                                <!--end::Icon-->
                                                <!--begin::Message-->
                                                <div class="pb-15 fw-semibold">
                                                    <h3 class="text-gray-600 fs-5 mb-2">No se encontró el resultado</h3>
                                                    <div class="text-muted fs-7">Vuelva a intentarlo con una consulta
                                                        diferente
                                                    </div>
                                                </div>
                                                <!--end::Message-->
                                            </div>
                                            <!--end::Empty-->
                                        </div>
                                        <!--end::Wrapper-->

                                    </div>
                                    <!--end::Menu-->
                                </div>
                                <!--end::Search-->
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
                                <!--begin::Menu wrapper-->
                                <!--begin::Hide default export buttons-->
                                <div id="kt_datatable_example_buttons" class="d-none"></div>
                                <!--end::Hide default export buttons-->


                                <!--begin::Add customer-->
                                <a href="{{ route('purchase.create') }}" type="button" class="btn btn-light-success">
                                    <i class="ki-duotone ki-add-item fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    Agregar
                                </a>
                                <!--end::Add customer-->
                            </div>
                            <!--end::Toolbar-->

                            <!--begin::Group actions-->
                            <div class="d-flex justify-content-end align-items-center d-none"
                                data-kt-docs-table-toolbar="selected">
                                <div class="fw-bold me-5">
                                    <span class="me-2" data-kt-docs-table-select="selected_count"></span> Seleccionado
                                </div>

                                <button type="button" class="btn btn-danger"
                                    data-kt-docs-table-select="delete_selected">
                                    Acción de selección
                                </button>
                            </div>
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_example">
                                    <thead>
                                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-175px">Proveedor</th>
                                            <th class="text-center min-w-100px">Documento</th>
                                            <th class="text-center min-w-100px">Comprobante</th>
                                            <th class="text-center min-w-100px">Total</th>
                                            <th class="text-center min-w-100px">Fecha</th>
                                            <th class="text-center min-w-100px">Estado</th>
                                            <th class="text-end min-w-100px">Comportamiento</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @foreach ($purchases as $purchase)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Thumbnail-->
                                                        <a href="{{ route('purchase.edit', $purchase->id_compra) }}"
                                                            class="symbol symbol-50px">
                                                            @if ($purchase->imagen_visible != null)
                                                                <span class="symbol-label"
                                                                    style="background-image:url('{{ asset('storage/' . $purchase->imagen_visible) }}');"></span>
                                                            @else
                                                                <div
                                                                    class="symbol-label fs-2 fw-semibold text-primary rounded-3">
                                                                    {{ substr($purchase->nombre_visible, 0, 1) }}</div>
                                                            @endif
                                                        </a><!--end::Thumbnail-->
                                                        <div class="ms-5"><!--begin::Title--><a
                                                                href="{{ route('purchase.edit', $purchase->id_compra) }}"
                                                                class="text-gray-800 text-hover-primary fs-5 fw-bold mb-1"
                                                                data-kt-ecommerce-purchase-filter="purchase_name"
                                                                id="purchase_name">{{ $purchase->nombre_visible }} </a>
                                                            <!--end::Title-->
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center pe-0">
                                                    <span
                                                        class="fw-bold">{{ $purchase->serie }}-{{ str_pad($purchase->numero_comprobante, 7, '0', STR_PAD_LEFT) }}</span>
                                                </td>
                                                <td class="text-center pe-0">
                                                    <span class="fw-bold">{{ $purchase->nombre_comprobante }}</span>
                                                </td>
                                                <td class="text-center pe-0">
                                                    <span class="fw-bold">{{ $purchase->monto_total }}</span>
                                                </td>
                                                <td class="text-center" data-order="2024-06-15">
                                                    <span class="fw-bold">{{ $purchase->fecha }}</span>
                                                </td>
                                                <td class="text-center"
                                                    data-filter="{{ $purchase->estado == '1' ? 'Activo' : 'Inactivo' }}"
                                                    class="text-center">
                                                    <!--begin::Badges-->
                                                    <div class="badge badge-light-{{ $purchase->estado == '1' ? 'success' : 'danger' }} fw-bold"
                                                        id="category_status_badge">
                                                        {{ $purchase->estado == '1' ? 'Activo' : 'Inactivo' }}</div>
                                                    <!--end::Badges-->
                                                </td>
                                                <td class="text-end">
                                                    <a href="#"
                                                        class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                                                        data-kt-menu-trigger="click"
                                                        data-kt-menu-placement="bottom-end">Acciones
                                                        <i class="ki-duotone ki-down fs-5 ms-1"></i></a>
                                                    <!--begin::Menu-->
                                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                                        data-kt-menu="true">
                                                        <!--begin::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('purchase.show', $purchase->id_compra) }}"
                                                                class="menu-link px-3">Mostrar</a>
                                                        </div>
                                                        <!--end::Menu item-->
                                                        <!--begin::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a href="{{ route('purchase.edit', $purchase->id_compra) }}"
                                                                class="menu-link px-3">Editar</a>
                                                        </div>
                                                        <!--end::Menu item-->
                                                        @if ($purchase->estado == 1)
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('purchase.status', $purchase->id_compra) }}"
                                                                    class="menu-link px-3">Desactivar</a>
                                                            </div>
                                                        @else
                                                            <div class="menu-item px-3">
                                                                <a href="{{ route('purchase.status', $purchase->id_compra) }}"
                                                                    class="menu-link px-3">Activar</a>
                                                            </div>
                                                        <!--begin::Menu item-->
                                                        <!--end::Menu item-->
                                                        <div class="menu-item px-3">
                                                            <a onclick="showSwalModule('{{ $purchase->id_compra }}')"
                                                                id="Id" class="menu-link px-3"
                                                                data-kt-filter="delete_row">Eliminar</a>
                                                        </div>
                                                            
                                                        @endif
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
                    <!--end::purchase-->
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
    <script src="{{ asset('js/purchase/purchase.js') }}"></script>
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
                    const deleteUrl = `{{ route('purchase.delete', ['id' => ':id']) }}`.replace(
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
    <script>
        var purchaseOrders = [
            @foreach ($purchaseorders as $po)
                {
                    serie: "{{ $po->serie }}",
                    numero: "{{ $po->numero_comprobante }}",
                    tipo: "{{ $po->nombre_comprobante }}"
                },
            @endforeach
        ];
    </script>
    <script>
        var KTLayoutSearchs = function() {
            var searchWrapper, mainPanel, resultsPanel, emptyPanel;
            var preferencesPanel, preferencesButton, preferencesClose;
            var advancedPanel, advancedButton, advancedCancel;
            var searchInstance;

            // Simula el procesamiento de búsqueda
            var handleSearchProcess = function(event) {
                var query = event.inputElement.value.trim().toLowerCase();

                mainPanel.classList.add("d-none");

                const filtered = purchaseOrders.filter(po =>
                    po.serie.toLowerCase().includes(query) ||
                    po.numero.toLowerCase().includes(query) ||
                    po.tipo.toLowerCase().includes(query)
                );

                const resultsContainer = resultsPanel.querySelector('.scroll-y');
                resultsContainer.innerHTML = '';

                if (filtered.length === 0) {
                    resultsPanel.classList.add("d-none");
                    emptyPanel.classList.remove("d-none");
                } else {
                    resultsPanel.classList.remove("d-none");
                    emptyPanel.classList.add("d-none");

                    filtered.forEach(po => {
                        const item = document.createElement('a');
                        item.className = 'd-flex text-gray-900 text-hover-primary align-items-center mb-5';
                        item.href = '#';
                        item.innerHTML = `
                <div class="symbol symbol-40px me-4">
                    <img src="assets/media/avatars/300-6.jpg" alt="" />
                </div>
                <div class="d-flex flex-column justify-content-start fw-semibold">
                    <span class="fs-6 fw-semibold">${po.serie}-${po.numero}</span>
                    <span class="fs-7 fw-semibold text-muted">${po.tipo}</span>
                </div>
            `;
                        resultsContainer.appendChild(item);
                    });
                }

                event.complete(); // Finaliza la búsqueda
            };


            // Restablece la interfaz cuando se limpia la búsqueda
            var handleSearchClear = function() {
                mainPanel.classList.remove("d-none");
                resultsPanel.classList.add("d-none");
                emptyPanel.classList.add("d-none");
            };

            return {
                init: function() {
                    var root = document.querySelector("#kt_header_searchs");

                    if (root) {
                        searchWrapper = root.querySelector('[data-kt-search-element="wrapper"]');
                        mainPanel = root.querySelector('[data-kt-search-element="main"]');
                        resultsPanel = root.querySelector('[data-kt-search-element="results"]');
                        emptyPanel = root.querySelector('[data-kt-search-element="empty"]');
                        preferencesPanel = root.querySelector('[data-kt-search-element="preferences"]');
                        preferencesButton = root.querySelector('[data-kt-search-element="preferences-show"]');
                        preferencesClose = root.querySelector('[data-kt-search-element="preferences-dismiss"]');
                        advancedPanel = root.querySelector('[data-kt-search-element="advanced-options-form"]');
                        advancedButton = root.querySelector(
                            '[data-kt-search-element="advanced-options-form-show"]');
                        advancedCancel = root.querySelector(
                            '[data-kt-search-element="advanced-options-form-cancel"]');

                        searchInstance = new KTSearch(root);
                        searchInstance.on("kt.search.process", handleSearchProcess);
                        searchInstance.on("kt.search.clear", handleSearchClear);

                        // Preferencias
                        if (preferencesPanel) {
                            preferencesButton?.addEventListener("click", function() {
                                searchWrapper.classList.add("d-none");
                                preferencesPanel.classList.remove("d-none");
                            });

                            preferencesClose?.addEventListener("click", function() {
                                searchWrapper.classList.remove("d-none");
                                preferencesPanel.classList.add("d-none");
                            });
                        }

                        // Opciones avanzadas
                        if (advancedPanel) {
                            advancedButton?.addEventListener("click", function() {
                                searchWrapper.classList.add("d-none");
                                advancedPanel.classList.remove("d-none");
                            });

                            advancedCancel?.addEventListener("click", function() {
                                searchWrapper.classList.remove("d-none");
                                advancedPanel.classList.add("d-none");
                            });
                        }
                    }
                }
            };
        }();

        KTUtil.onDOMContentLoaded(function() {
            KTLayoutSearchs.init();
        });
    </script>
    <!--end::Custom Javascript-->
@endpush
