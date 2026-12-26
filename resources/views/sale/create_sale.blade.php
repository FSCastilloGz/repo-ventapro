@extends('dashboard.app')
@section('title', 'Agregar venta')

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
                            Agregar venta</h1>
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
                            @permiso('ver_venta')
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted"><a href="{{ route('sale.index') }}"
                                    class="text-muted text-hover-primary">Ventas</a></li>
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
                    <form id="kt_ecommerce_edit_order_form" class="form d-flex flex-column flex-lg-row"
                        action="{{ route('sale.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
                        @csrf <!--begin::Aside column-->
                        <div class="w-100 flex-lg-row-auto w-lg-300px mb-7 me-7 me-lg-10">
                            <!--begin::Order details-->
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
                                    <div class="d-flex flex-column gap-10">

                                        <!--begin::Input group-->
                                        <div class="fv-row">
                                            <!--begin::Label-->
                                            <label class="required form-label">Cliente</label>
                                            <!--end::Label-->
                                            <!--begin::Select2-->
                                            <div class="border rounded">
                                                <select id="kt_docs_select2_rich_content"
                                                    class="form-select form-select-solid"
                                                    data-placeholder="Seleccione una opción" name="customer"
                                                    data-allow-clear="true">
                                                    <option></option>
                                                    @foreach ($customers as $customer)
                                                        <option value="{{ $customer->id_cliente }}"
                                                            @if ($customer->numero_documento)
                                                                data-kt-rich-content-subcontent="{{$customer->numero_documento}}"
                                                            @else
                                                            data-kt-rich-content-subcontent="No disponible"
                                                            @endif
                                                             data-kt-rich-content-icon-symbol="{{ substr($customer->nombre_visible, 0, 1) }}"
                                                            data-kt-rich-content-icon="{{ asset('storage/' . $customer->imagen_visible) }}"
                                                            data-kt-rich-content = "{{ $customer->imagen_visible }}">
                                                            {{ $customer->nombre_visible }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!--end::Select2-->
                                            <!--begin::Description-->
                                            <div class="text-muted fs-7">Establezca el cliente.</div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row">
                                            <!--begin::Label-->
                                            <label class="required form-label">Comprobante</label>
                                            <!--end::Label-->
                                            <!--begin::Select2-->
                                            <select class="form-select form-select-solid" data-control="select2"
                                                data-placeholder="Seleccione una opción" name="payment_method"
                                                data-allow-clear="true">
                                                <option></option>
                                                @foreach ($paymentmethods as $paymentmethod)
                                                    <option value="{{ $paymentmethod->id_tipo_comprobante }}" {{ $paymentmethod->id_tipo_comprobante == $tipo_comprobante_id ? 'selected' : '' }}>
                                                        {{ $paymentmethod->nombre_comprobante }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Select2-->
                                            <!--begin::Description-->
                                            <div class="text-muted fs-7">Establezca el tipo de comprobante.
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row">
                                            <!--begin::Label-->
                                            <label class="required form-label">Tipo de pago</label>
                                            <!--end::Label-->
                                            <!--begin::Select2-->
                                            <select class="form-select form-select-solid" data-control="select2"
                                                data-placeholder="Seleccione una opción" name="type_payment"
                                                data-allow-clear="true">
                                                <option></option>
                                                @foreach ($typepayments as $typepayment)
                                                    <option value="{{ $typepayment->id_tipo_medio_pago }}">
                                                        {{ $typepayment->nombre_medio }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Select2-->
                                            <!--begin::Description-->
                                            <div class="text-muted fs-7">Establezca el tipo de pago.
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row">
                                            <!--begin::Label-->
                                            <label class="required form-label">Serie</label>
                                            <!--end::Label-->
                                            <!--begin::Select2-->
                                            <input type="text" name="serie"
                                                class="form-control form-control-solid mb-3 mb-lg-0" placeholder=""
                                                value="{{ $venta_serie }}" readonly />
                                            <!--end::Select2-->
                                            <!--begin::Description-->
                                            <div class="text-muted fs-7">Establezca la serie.
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row">
                                            <!--begin::Label-->
                                            <label class="required form-label">Numero</label>
                                            <!--end::Label-->
                                            <!--begin::Select2-->
                                            <input type="text" name="numero"
                                                class="form-control form-control-solid mb-3 mb-lg-0" placeholder=""
                                                value="{{ $venta_numero }}" readonly />
                                            <!--end::Select2-->
                                            <!--begin::Description-->
                                            <div class="text-muted fs-7">Establezca el número.
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row">
                                            <!--begin::Label-->
                                            <label class="required form-label">Fecha</label>
                                            <!--end::Label-->
                                            <!--begin::Editor-->
                                            <input id="kt_ecommerce_edit_order_date" name="date"
                                                placeholder="Seleccione una fecha"
                                                class="form-control form-control-solid" />
                                            <!--end::Editor-->
                                            <!--begin::Description-->
                                            <div class="text-muted fs-7">Establezca la fecha.
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Input group-->
                                        <div class="fv-row">
                                            <label class="required form-label">Archivo</label>
                                            <div class="d-flex align-items-center gap-2">
                                                <input type="file" name="file_comprobante" id="file_comprobante"
                                                    class="form-control form-control-solid" accept=".pdf">
                                                <a class="btn btn-icon btn-light-danger btn-eliminar-archivo"
                                                    title="Eliminar archivo">
                                                    <i class="ki-duotone ki-trash fs-1">
                                                        <span class="path1"></span><span class="path2"></span>
                                                        <span class="path3"></span><span class="path4"></span>
                                                        <span class="path5"></span>
                                                    </i>
                                                </a>
                                            </div>
                                            <div class="text-muted fs-7">Establezca el archivo pdf, no debe excederse los 2
                                                mb.
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!--end::Card header-->
                            </div>
                            <!--end::Order details-->
                        </div>
                        <!--end::Aside column-->
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
                            <!--begin::Order details-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Detalles</h2>
                                    </div>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <div class="d-flex flex-column gap-10">
                                        <!--begin::Search products-->
                                        <div class="d-flex align-items-center position-relative mb-n7">
                                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" data-kt-ecommerce-edit-order-filter="search"
                                                class="form-control form-control-solid w-100 w-lg-50 ps-12"
                                                placeholder="Buscar" />
                                        </div>
                                        <!--end::Search products-->
                                        <!--begin::Table-->
                                        <table class="table align-middle table-row-dashed fs-6 gy-5 "
                                            id="kt_ecommerce_edit_order_product_table">
                                            <thead>
                                                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                                    <th class="w-25px pe-2"></th>
                                                    <th class="min-w-200px">Producto</th>
                                                    <th class="min-w-100px text-end pe-5">Total de estante</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-semibold text-gray-600 fv-row">
                                                @foreach ($products as $product)
                                                    <tr data-kt-ecommerce-edit-order-id="{{ $product->id_producto }}">
                                                        <td>
                                                            <div
                                                                class="form-check form-check-sm form-check-custom form-check-solid ">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $product->id_producto }}" />
                                                            </div>
                                                        </td>
                                                        <td>

                                                            <div class="d-flex align-items-center">
                                                                <!--begin::Thumbnail-->
                                                                <a 
                                                                    class="symbol symbol-50px">
                                                                    @if ($product->imagen)
                                                                        <span class="symbol-label" data-kt-ecommerce-edit-image-filter="{{ asset('storage/' . $product->imagen) }}" data-kt-ecommerce-edit-image-filter1="{{  $product->imagen }}"  data-kt-ecommerce-edit-order-filter="image"
                                                                            style="background-image:url({{ asset('storage/' . $product->imagen) }});"  data-kt-ecommerce-edit-image-symbol="{{ substr($product->nombre_producto, 0, 1) }}"></span>
                                                                    @else
                                                                        <div class="symbol symbol-50px">
                                                                            <div data-kt-ecommerce-edit-image-filter="{{ asset('storage/' . $product->imagen) }}" data-kt-ecommerce-edit-image-filter1="{{  $product->imagen }}"  data-kt-ecommerce-edit-order-filter="image"
                                                                                class="symbol-label fs-2 fw-semibold bg-light-primary text-primary" data-kt-ecommerce-edit-image-symbol="{{ substr($product->nombre_producto, 0, 1) }}">
                                                                                {{ substr($product->nombre_producto, 0, 1) }}</div>
                                                                        </div>
                                                                    @endif  
                                                                </a>
                                                                <!--end::Thumbnail-->
                                                                <div class="ms-5">
                                                                    <!--begin::Title-->
                                                                    <a 
                                                                        class="text-gray-800 text-hover-primary fs-5 fw-bold"
                                                                        data-kt-ecommerce-edit-order-filter="product">{{ $product->nombre_producto }}</a>
                                                                    <!--end::Title-->
                                                                    <!--begin::Price-->
                                                                    {{-- <div class="fw-semibold fs-7">Price: $333
                                                                </div> --}}
                                                                    <!--end::Price-->
                                                                    <!--begin::SKU-->
                                                                    <div class="text-muted fs-7"
                                                                        data-kt-ecommerce-edit-order-filter="sku">
                                                                        {{ $product->sku }}
                                                                    </div>
                                                                    <!--end::SKU-->
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-end fw-bold ms-3 pe-5" data-order="27">
                                                            @if ($product->servicio == 1)
                                                                <div class="text-muted fs-7 fw-bold"></div>
                                                                <input type="hidden"  value="{{ $product->servicio }}"
                                                                  data-kt-ecommerce-edit-order-filter="servicio">

                                                            @else
                                                                @if ($product->stock_estante <= 10)
                                                                    <span class="badge badge-light-warning">Stock bajo</span>
                                                                    <span
                                                                        class="fw-bold text-warning ms-3" data-kt-ecommerce-edit-order-filter="stock_estante">{{ $product->stock_estante }}</span>
                                                                @else
                                                                    <span
                                                                        class="fw-bold  ms-3" data-kt-ecommerce-edit-order-filter="stock_estante">{{ $product->stock_estante }}</span>
                                                                @endif                                 
                                                            @endif
                                                        </td>
                                                        <input type="hidden" value="{{ $product->precio }}"
                                                            data-kt-ecommerce-edit-order-filter="precio_total">
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <!--end::Table-->
                                    </div>
                                </div>
                                <!--end::Card header-->
                            </div>
                            <!--end::Order details-->
                            <!--begin::Order details-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->

                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Billing address-->
                                    <div class="table-responsive">

                                        <table id="selected_products_table" class="table align-middle fs-6 gy-5 mb-0">
                                            <thead>
                                                <tr
                                                    class="text-start border-bottom border-bottom-dashed text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                                    <th class="w-250px">Producto</th>
                                                    <th class="w-175px text-center">Cantidad</th>
                                                    <th class="w-175px text-center">Precio unitario (S/.)</th>
                                                    <th class="w-100px text-center">Total (S/.)</th>
                                                    <th class="w-100px text-end">Accion</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-semibold text-gray-600">
                                                <!-- Aquí se agregarán las filas dinámicamente -->
                                                <tr id="selected_products_empty">
                                                    <td colspan="5" class="text-center text-muted">No hay productos
                                                        seleccionados
                                                        <div class="fv-row">
                                                            <input type="hidden" name="productsCheck"
                                                                id="productsCheck" />
                                                        </div>
                                                    </td>


                                                </tr>

                                            </tbody>
                                            <tfoot>
                                                <tr
                                                    class="fw-semibold text-gray-600 border-top border-top-dashed align-top">
                                                    <td colspan="4" class="text-end">
                                                        Subtotal (S/.):
                                                    </td>
                                                    <td class="text-end" id="subtotal_td">
                                                        0.00
                                                    </td>
                                                </tr>
                                                <tr class="fw-semibold text-gray-600 border-top border-top-dashed">
                                                    <td colspan="4" class="text-end">
                                                        IGV ({{ number_format($porcentaje, 0) }}%):
                                                    </td>
                                                    <td class="text-end ">
                                                        @if ($venta_igv)
                                                            <div>
                                                                <input class="form-check-input " type="checkbox"
                                                                    name="igv_checkbox" value="1"
                                                                    id="flexCheckChecked" checked="checked" />
                                                            </div>
                                                        @else
                                                            <div>
                                                                <input class="form-check-input " type="checkbox"
                                                                    name="igv_checkbox" value="0"
                                                                    id="flexCheckChecked" />
                                                            </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr class="fw-semibold text-gray-600 border-top border-top-dashed">
                                                    <td colspan="4" class="text-end">
                                                        Importe de IGV (S/.):
                                                        <input type="hidden"
                                                            class="form-control form-control-solid input-igv"
                                                            name="igv_porcentage" value="{{$porcentaje}}" />
                                                        <input type="hidden" name="igv_amount_input"
                                                            id="igv_amount_input" class="form-control form-control-solid "
                                                            value = "0.00" />
                                                    </td>

                                                    <td class="text-end igv" id="igv">
                                                        0.00
                                                    </td>
                                                </tr>
                                                <tr class="fw-semibold text-gray-600 border-top border-top-dashed">
                                                    <td colspan="4" class="text-end">
                                                        Importe de percepción (S/.)
                                                    </td>
                                                    <td class="text-end">
                                                        <input type="text"
                                                            class="form-control form-control-solid input-perception text-end"
                                                            placeholder="0.00" name="perception_amount" />


                                                    </td>
                                                </tr>
                                                <tr class="border-top border-top-dashed align-top">
                                                    <td colspan="4" class="fs-3 text-gray-900 text-end">
                                                        Total (S/.):
                                                        <input type="hidden" name="grand_total" id="grand_total"
                                                            class="form-control form-control-solid" value="0.00" />
                                                    </td>
                                                    <td class="text-gray-900 fs-3 fw-bolder text-end" id="grand_total_td">
                                                        0.00
                                                    </td>

                                                </tr>
                                            </tfoot>
                                        </table>
                                        <!--end::Billing address-->
                                        <div class="fv-row d-none">
                                            <input type="hidden" name="productsChecks" id="productsChecks" />
                                        </div>
                                    </div>
                                    <!--end::Input group-->
                                    <div class="row row-cols-1 row-cols-md-2">
                                        <!--begin::Col-->
                                        <div class="col">
                                            <!--begin::Input group-->
                                            <div class="mb-10 fv-row">
                                                <!--begin::Label-->
                                                <label class=" form-label">Ingreso dinero recibido</label>
                                                <!--end::Label-->
                                                <!--begin::select2-->
                                                <input type="text" id="dinero_recibido"
                                                    class="form-control form-control-solid mb-2" placeholder="0.00" />
                                                <!--end::select2-->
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
                                                <label class=" form-label">Vuelto</label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" id="vuelto_total"
                                                    class="form-control form-control-solid mb-2" readonly />
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--begin::Input group-->

                                    <div class="mb-0">
                                        <label class="form-label ">Observaciones</label>
                                        <textarea name="notes" class="form-control form-control-solid" rows="3" placeholder="" spellcheck="false"
                                            data-ms-editor="true"></textarea>
                                    </div>
                                    <!-- Campo oculto solo para la validación de productos -->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Order details-->
                            <div class="d-flex justify-content-end">
                                <!--begin::Button-->
                                <a href="{{ route('sale.index') }}" id="kt_ecommerce_edit_order_cancel"
                                    class="btn btn-light-primary me-5">Cancelar</a>
                                <!--end::Button-->
                                <!--begin::Button-->
                                <button type="submit" id="kt_ecommerce_edit_order_submit" class="btn btn-light-success">
                                    <span class="indicator-label">Guardar cambios</span>
                                    <span class="indicator-progress">Espere por favor...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <!--end::Button-->
                            </div>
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
    <script src="{{ asset('plugins/custom/formrepeater/formrepeater.bundle.js') }}"></script>
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}"></script>

    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->

    <script src="{{ asset('js/sale/save_sale.js') }}"></script>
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

    <script>
        const selectHtml = `{!! view('sale.product_select', ['products' => $products])->render() !!}`;
    </script>
@endpush
