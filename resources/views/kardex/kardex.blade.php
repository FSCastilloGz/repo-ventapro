@extends('dashboard.app')
@section('title', 'kardex')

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
                            Kardex</h1>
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
                            <li class="breadcrumb-item text-muted">Movimientos</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                    <!--begin::Actions-->

                    <!--end::Actions-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!--begin::Products-->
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
                                <!--begin::Export buttons-->
                                <div id="kt_ecommerce_report_sales_export" class="d-none"></div>
                                <!--end::Export buttons-->
                            </div>
                            <!--end::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <form class="d-flex flex-wrap align-items-center gap-3 p-3 bg-light rounded shadow-sm"
                                    action="{{ route('kardex.index') }}" method="get">
                                    @csrf
                                    <!--begin::Select2-->
                                    <div class="border rounded">
                                        <select id="kt_docs_select2_rich_content" class="form-select form-select-solid"
                                            data-placeholder="Seleccione una opción" name="product" data-allow-clear="true">
                                            <option></option>
                                            @foreach ($kardexs as $kardex)
                                                <option value="{{ $kardex->id_producto }}"
                                                    @if ($kardex->sku)
                                                        data-kt-rich-content-subcontent="{{$kardex->sku}}"
                                                    @else
                                                    data-kt-rich-content-subcontent="No disponible"
                                                    @endif
                                                    data-kt-rich-content-icon-symbol="{{ substr($kardex->nombre_producto, 0, 1) }}"

                                                    data-kt-rich-content-icon="{{ asset('storage/' . $kardex->imagen) }}"
                                                    {{ $kardex->id_producto == $product_id ? 'selected' : '' }}
                                                    data-kt-rich-content = "{{ $kardex->imagen }}">
                                                    {{ $kardex->nombre_producto }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!--end::Select2-->
                                    <button type="submit" class="btn btn-icon btn-light-primary">
                                        <i class="ki-duotone ki-magnifier fs-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>

                                    </button>
                                </form>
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
                                <div id="kt_datatable_example_buttons" class="d-none"></div>
                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->
                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <!--begin::Table-->
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_datatable_example">
                                <thead>
                                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-100px">Fecha</th>
                                        <th class="text-center min-w-75px">Transaccion</th>
                                        <th class="text-center min-w-75px">Descripcion</th>
                                        <th class="text-center min-w-75px">Entrada</th>
                                        <th class="text-center min-w-75px">Salida</th>
                                        <th class="text-center min-w-75px">Saldo</th>
                                        <th class="text-center min-w-75px">Costo unitario</th>
                                        <th class="text-center min-w-100px">Costo Total</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    @if ($movimientos)
                                        @foreach($movimientos as $movimiento)
                                        <tr>
                                            <td>{{$movimiento->fecha}}</td>
                                            <td class="text-center">{{$movimiento->transaccion}}</td>
                                            <td class="text-center">{{$movimiento->descripcion}}</td>
                                            <td class="text-center">{{$movimiento->entrada}}</td>
                                            <td class="text-center">{{$movimiento->salida}}</td>
                                            <td class="text-center">{{$movimiento->saldo}}</td>
                                            <td class="text-center">{{$movimiento->precio_total}}</td>
                                            <td class="text-center">{{$movimiento->subtotal}}</td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Products-->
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
    <script src="{{ asset('js/kardex/kardex.js') }}"></script>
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
