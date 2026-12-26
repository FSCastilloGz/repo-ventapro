@extends('dashboard.app')
@section('title', 'POS')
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
                            POS</h1>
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
                            <li class="breadcrumb-item text-muted">Inico</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                    <!--begin::Actions-->
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        @permiso('ver_orden_compra')
                        <!--begin::Secondary button-->
                        <a href="{{ route('purchase.order.index') }}" class="btn btn-sm fw-bold btn-secondary">Órdenes
                            recientes</a>
                        <!--end::Secondary button-->
                        @endpermiso
                        <!--begin::Primary button-->
                        @permiso('crear_producto')
                        <a href="{{ route('product.create') }}" class="btn btn-sm fw-bold btn-light-success">Nuevo
                            Producto</a>
                        @endpermiso
                        <!--end::Primary button-->
                    </div>
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <style>
                .image-input-placeholder {
                    background-image: url('{{ asset('media/svg/files/blank-image.svg') }}');
                }

                [data-bs-theme="dark"] .image-input-placeholder {
                    background-image: url('{{ asset('media/svg/files/blank-image-dark.svg') }}');
                }

                .overflow-auto {
                    scrollbar-width: thin;
                    scrollbar-color: #ccc transparent;
                }

                .overflow-auto::-webkit-scrollbar {
                    height: 6px;
                }

                .overflow-auto::-webkit-scrollbar-thumb {
                    background-color: #ccc;
                    border-radius: 3px;
                }
            </style>
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!--begin::Layout-->
                    <div class="d-flex flex-column flex-xl-row">
                        <!--begin::Content-->
                        <div class="d-flex flex-row-fluid me-xl-9 mb-10 mb-xl-0">
                            <!--begin::Pos food-->
                            <div class="card card-flush card-p-0 bg-transparent border-0">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <!--begin::Nav-->
                                    <div class="overflow-auto">

                                        <ul class="nav nav-pills d-flex flex-row nav-pills-custom gap-3 mb-6"
                                            style="min-width: max-content;">
                                            @if ($categorias)
                                                @foreach ($categorias as $index => $cat)
                                                    <!--begin::Item-->
                                                    <li class="nav-item mb-3 me-0">
                                                        <!--begin::Nav link-->
                                                        <a class="nav-link nav-link-border-solid btn btn-outline btn-flex btn-active-color-primary flex-column flex-stack pt-9 pb-7 page-bg {{ $index === 0 ? 'show active' : '' }}"
                                                            data-bs-toggle="pill"
                                                            href="#tab_categoria_{{ $cat->id_categoria }}"
                                                            style="width: 138px;height: 180px">
                                                            <!--begin::Icon-->
                                                            <div class="nav-icon mb-3">
                                                                <!--begin::Food icon-->
                                                                @if ($cat->imagen)
                                                                    <img src="{{ asset('storage/' . $cat->imagen) }}"
                                                                        class="w-50px" alt="" />
                                                                @else
                                                                    <div
                                                                        class="image-input image-input-empty image-input-outline image-input-placeholder w-50px h-50px">
                                                                    </div>
                                                                @endif
                                                                <!--end::Food icon-->
                                                            </div>
                                                            <!--end::Icon-->
                                                            <!--begin::Info-->
                                                            <div class="">
                                                                <span
                                                                    class="text-gray-800 fw-bold fs-2 d-block">{{ $cat->nombre_categoria }}</span>
                                                                <span
                                                                    class="text-gray-500 fw-semibold fs-7">{{ $cat->cantidad_producto }}
                                                                    articulos</span>
                                                            </div>
                                                            <!--end::Info-->
                                                        </a>
                                                        <!--end::Nav link-->
                                                    </li>
                                                    <!--end::Item-->
                                                @endforeach
                                            @else
                                                <div class="text-center w-100 text-muted fw-semibold fs-4">
                                                    No hay categorias.
                                                </div>
                                            @endif
                                        </ul>

                                    </div>
                                    <!--end::Nav-->

                                    <!--begin::Tab Content-->
                                    <div class="tab-content">
                                        @foreach ($categorias as $index => $cat)
                                            <!--begin::Tap pane-->
                                            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                                                id="tab_categoria_{{ $cat->id_categoria }}">
                                                <!--begin::Wrapper-->
                                                <div class="d-flex flex-wrap d-grid gap-5 gap-xxl-9 ">
                                                    @if (count($productosPorCategoria[$cat->id_categoria]) > 0)
                                                        @foreach ($productosPorCategoria[$cat->id_categoria] as $producto)
                                                            <!--begin::Card-->
                                                            <div class="card card-flush flex-row-fluid p-6 pb-5 mw-100 cursor-pointer card-producto"
                                                                data-id="{{ $producto->id_producto }}"
                                                                data-nombre="{{ $producto->nombre_producto }}"
                                                                data-sku="{{ $producto->sku }}"
                                                                @if ($producto->servicio == 1) data-precio="0.00"
                                                                
                                                                @else
                                                                data-precio="{{ $producto->precio }}" @endif
                                                                data-imagen="{{ asset('storage/' . $producto->imagen) }}"
                                                                data-imagenes="{{ $producto->imagen }}"
                                                                data-stock ="{{ $producto->stock_estante }}"
                                                                data-servicio ="{{ $producto->servicio }}"
                                                                onclick="seleccionarProducto(this)">
                                                                <!--begin::Body-->
                                                                <div class="card-body text-center">
                                                                    <!--begin::Food img-->
                                                                    @if ($producto->imagen)
                                                                        <img src="{{ asset('storage/' . $producto->imagen) }}"
                                                                            class="rounded-3 mb-4 w-150px h-150px w-xxl-200px h-xxl-200px"
                                                                            alt="" />
                                                                    @else
                                                                        <div
                                                                            class="image-input image-input-empty image-input-outline rounded-3 mb-4 w-150px h-150px w-xxl-200px h-xxl-200px image-input-placeholder">
                                                                        </div>
                                                                    @endif
                                                                    <!--end::Food img-->
                                                                    <!--begin::Info-->
                                                                    <div class="mb-2">
                                                                        <!--begin::Title-->
                                                                        <div class="text-center">
                                                                            <span
                                                                                class="fw-bold text-gray-800 cursor-pointer text-hover-primary fs-3 fs-xl-1">{{ $producto->nombre_producto }}</span>
                                                                            <span
                                                                                class="text-gray-500 fw-semibold d-block fs-6 mt-n1">SKU:
                                                                                {{ $producto->sku }}</span>
                                                                            @if ($producto->servicio == 0)
                                                                            <span
                                                                                class="text-gray-500 fw-semibold d-block fs-6 mt-n1">Cantidad:
                                                                                {{ $producto->stock_estante }}</span>
                                                                            @endif
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                    <!--end::Info-->
                                                                    <!--begin::Total-->
                                                                    @if ($producto->servicio == 1)
                                                                    @else
                                                                        <span class="text-success text-end fw-bold fs-1">S/.
                                                                            {{ $producto->precio }}</span>
                                                                    @endif

                                                                    <!--end::Total-->
                                                                </div>
                                                                <!--end::Body-->
                                                            </div>
                                                            <!--end::Card-->
                                                        @endforeach
                                                    @else
                                                        <div class="text-center w-100 text-muted fw-semibold fs-4">
                                                            No hay productos.
                                                        </div>
                                                    @endif
                                                </div>
                                                <!--end::Wrapper-->
                                            </div>
                                        @endforeach
                                        <div id="mensaje-sin-resultados"
                                            class="text-center w-100 text-muted fw-semibold fs-4" style="display: none;">
                                            No hay resultados.
                                        </div>
                                    </div>
                                    <!--end::Tab Content-->
                                </div>
                                <!--end: Card Body-->
                            </div>
                            <!--end::Pos food-->
                        </div>
                        <!--end::Content-->
                        <!--begin::Sidebar-->
                        <style>
                            .card-seleccionado {
                                border: 1px solid #009ef7 !important;
                                /* color distintivo */
                                box-shadow: 0 0 0 2px rgba(0, 158, 247, 0.3);
                                transition: all 0.2s ease;
                            }
                        </style>
                        <form id="kt_ecommerce_edit_order_form" action="{{ route('pos.store') }}" method="POST"
                            autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <!--begin::Aside column-->
                            <div class="flex-row-auto w-xl-450px">
                                <!--begin::Pos order-->
                                <div class="card card-flush bg-body mb-6" id="kt_pos_form">
                                    <div class="card-body ">
                                        <!--begin::Search-->
                                        <div class="d-flex align-items-center position-relative my-1">
                                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" id="buscador-global"
                                                class="form-control form-control-solid  ps-12"
                                                placeholder="Buscar por nombre o SKU" />
                                        </div>
                                        <!--end::Search-->
                                    </div>
                                </div>
                                <div class="card card-flush bg-body" id="kt_pos_form">
                                    <!--begin::Header-->
                                    <div class="card-header pt-5">
                                        <h3 class="card-title fw-bold text-gray-800 fs-2qx required">Orden Actual</h3>
                                        <!--begin::Toolbar-->
                                        <div class="card-toolbar">

                                        </div>
                                        <!--end::Toolbar-->
                                    </div>
                                    <!--end::Header-->
                                    <!--begin::Body-->
                                    <div class="card-body pt-0">
                                        <!--begin::Table container-->
                                        <div class="table-responsive mb-8">
                                            <!--begin::Table-->
                                            <table class="table align-middle gs-0 gy-4 my-0" id="tabla-detalle-productos">
                                                <!--begin::Table head-->
                                                <thead>
                                                    <tr>
                                                        <th class="min-w-175px"></th>
                                                        <th class="w-125px"></th>
                                                        <th class="w-60px"></th>
                                                        <th class="w-60px"></th>
                                                    </tr>
                                                </thead>
                                                <!--end::Table head-->
                                                <!--begin::Table body-->
                                                <tbody id="tabla-detalle-productos-body">
                                                    <tr id="fila-vacia" class="text-center text-muted fw-semibold fs-5">
                                                        <td colspan="3">No hay productos seleccionados.</td>
                                                    </tr>
                                                    <tr id="selected_products_empty"
                                                        style="display: none; color:var(--bs-form-invalid-color);"
                                                        class="text-center ">
                                                        <td colspan="3">seleccione productos
                                                        </td>
                                                    </tr>
                                                    <!-- aquí se insertan las filas dinámicas -->
                                                </tbody>
                                                <!--end::Table body-->
                                            </table>
                                            <!--end::Table-->
                                        </div>
                                        <!--end::Table container-->
                                        <!--begin::Summary-->
                                        <div class="d-flex flex-stack bg-success rounded-3 p-6 mb-11">
                                            <!--begin::Content-->
                                            <div class="fs-6 fw-bold text-white">
                                                <span class="d-block lh-1 mb-2">Subtotal</span>
                                                <span class="d-block mb-9">Importe de impuesto
                                                    ({{ number_format($porcentaje, 0) }}%)</span>
                                                @if ($venta_igv)
                                                    <input type="hidden" id="input-igv" name="igv_porcentage"
                                                        value="{{ $porcentaje }}">
                                                @else
                                                    <input type="hidden" id="input-igv" name="igv_porcentage"
                                                        value="0">
                                                @endif
                                                <input type="hidden" name="grand_total" id="input-monto-total"
                                                    value="0">
                                                <input type="hidden" name="igv_amount_input" id="input-monto-igv"
                                                    value="0">
                                                <span class="d-block fs-2qx lh-1">total</span>
                                            </div>
                                            <!--end::Content-->
                                            <!--begin::Content-->
                                            <div class="fs-6 fw-bold text-white text-end">
                                                <span class="d-block lh-1 mb-2" data-kt-pos-element="total">S/.
                                                    0.00</span>
                                                <!-- Subtotal -->
                                                <span class="d-block mb-9" data-kt-pos-element="tax">S/. 0.00</span>
                                                <!-- Impuesto (12%) -->
                                                <span class="d-block fs-2qx lh-1" data-kt-pos-element="grant-total">S/.
                                                    0.00</span> <!-- Total -->
                                            </div>
                                            <!--end::Content-->
                                        </div>
                                        <!--end::Summary-->
                                        <!--begin::Payment Method-->
                                        <div class="m-0">
                                            <!--begin::Title-->
                                            <h1 class="fw-bold text-gray-800 mb-5 required">Método de pago</h1>
                                            <!--end::Title-->
                                            <div class="fv-row mb-6">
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
                                            </div>
                                            <div class="row mb-12">
                                                <div class="col-6">
                                                    <label class="form-label fs-5 fw-bold text-gray-800">Monto
                                                        entregado</label>
                                                    <input type="text" class="form-control form-control-solid"
                                                        id="monto-entregado" name="monto_entregado" placeholder="0.00" />
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fs-5 fw-bold text-gray-800">Vuelto</label>
                                                    <input type="text" class="form-control form-control-solid"
                                                        id="monto-vuelto" name="monto_vuelto" value="0.00" readonly />
                                                </div>
                                            </div>
                                            <!--begin::Comprobante digital-->
                                            <div
                                                class="form-check form-switch form-check-custom form-check-success form-check-solid mb-6">
                                                <input class="form-check-input " type="checkbox" id="comprobanteDigital"
                                                    name="comprobante_digital" checked>
                                                <label class="form-check-label fs-5" for="comprobanteDigital">
                                                    Comprobante de pago
                                                </label>
                                            </div>
                                            <!--end::Comprobante digital-->
                                            <!--begin::Actions-->
                                            <button type="submit" id="kt_docs_formvalidation_text_submit"
                                                class="btn fs-1 w-100 py-4 btn-light-primary">
                                                <span class="indicator-label">Procesar</span>
                                                <span class="indicator-progress">Por favor espera...
                                                    <span
                                                        class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                            </button>
                                            <!--end::Actions-->
                                        </div>
                                        <!--end::Payment Method-->
                                    </div>
                                    <!--end: Card Body-->
                                </div>
                                <!--end::Pos order-->
                            </div>
                            <!--end::Sidebar-->
                        </form>
                    </div>
                    <!--end::Layout-->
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
        @if (session('lastVentaId'))
            <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Comprobante de Venta</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <iframe src="{{ route('pos.receipt', session('lastVentaId')) }}" width="100%"
                                height="600px" frameborder="0"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var pdfModal = new bootstrap.Modal(document.getElementById('pdfModal'));
                    pdfModal.show();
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
    <script src="{{ asset('plugins/custom/formrepeater/formrepeater.bundle.js') }}"></script>
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}"></script>

    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    <script>
        const inputPrecio = document.getElementById(
        "monto-entregado"); // Aplica el mask para decimales (por ejemplo, dos decimales)
        Inputmask({
            alias: "decimal",
            digits: 2,
            rightAlignNumerics: false,
            placeholder: "",
        }).mask(inputPrecio);

        function quitarProductoDeTablaPorId(id) {
            const filas = document.querySelectorAll(`#tabla-detalle-productos-body tr[data-id="${id}"]`);
            filas.forEach(fila => fila.remove());

            // Desseleccionar la tarjeta de producto también
            const card = document.querySelector(`.card-producto[data-id="${id}"]`);
            if (card) {
                card.classList.remove('card-seleccionado');

                const icono = card.querySelector('.seleccionado-icono');
                if (icono) icono.style.display = 'none';
            }

            actualizarAvisoTabla();
            calcularTotales();
        }

        function agregarProducto(card) {
            const nombre = card.dataset.nombre;
            const precio = parseFloat(card.dataset.precio).toFixed(2);
            const imagen = card.dataset.imagen;
            const imagenes = card.dataset.imagenes;
            const stock = parseInt(card.dataset.stock);
            const id = card.getAttribute('data-id');
            const service = card.getAttribute('data-servicio');

            let tipo = '';
            let readonly = '';
            let preciodefinitivo = 0;

            if (service == 1) {
                tipo = 'text';
                readonly = '';
                preciodefinitivo = '';
            } else {
                tipo = 'hidden';
                readonly = 'readonly';
                preciodefinitivo = precio;
            }

            // Verificar duplicados por ID
            const yaExiste = Array.from(document.querySelectorAll('#tabla-detalle-productos tbody tr')).some(tr => {
                return tr.dataset.id === id;
            });
            if (yaExiste) {
                Swal.fire({
                    text: 'Este producto ya está en la lista.',
                    icon: "info",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, lo tengo!",
                    customClass: {
                        confirmButton: "btn btn-light-info"
                    }
                });
                return;
            }
            const letraInicial = nombre ? nombre.trim().charAt(0).toUpperCase() : '?';
            const imagenHTML = imagenes && imagenes.trim() !== '' ?
                `<img src="${imagen}" class="w-50px h-50px rounded-3 me-3" alt="${nombre}" />` :
                `<div class="symbol-label fs-2 fw-semibold text-primary rounded-3 w-50px h-50px d-flex align-items-center justify-content-center bg-light me-3">
           ${letraInicial}
       </div>`;
            const fila = `
                <tr data-id="${id}" data-kt-pos-element="item" data-kt-pos-item-price="${precio}" data-servicio="${service}">
                    <td class="pe-0">
                        <div class="d-flex align-items-center">
                            ${imagenHTML}
                            <span class="fw-bold text-gray-800 cursor-pointer text-hover-primary fs-6 me-1">${nombre}</span>
                            <input type="hidden" name="products[${id}][id]" value="${id}"/>

                        </div>
                    </td>
                    <td class="pe-0">
                        <div class="position-relative d-flex align-items-center"
                            data-kt-dialer="true"
                            data-kt-dialer-min="1"
                            data-kt-dialer-max="${stock}"
                            data-kt-dialer-step="1"
                            data-kt-dialer-decimals="0">
                            <button type="button" class="btn btn-icon btn-sm btn-light btn-icon-gray-500"
                                    data-kt-dialer-control="decrease">
                                <i class="ki-duotone ki-minus fs-3x"></i>
                            </button>
                            <input type="text" class="form-control border-0 text-center px-0 fs-3 fw-bold text-gray-800 w-30px"
                                data-kt-dialer-control="input" readonly value="1" />
                            <button type="button" class="btn btn-icon btn-sm btn-light btn-icon-gray-500"
                                    data-kt-dialer-control="increase">
                                <i class="ki-duotone ki-plus fs-3x"></i>
                            </button>
                        </div>
                    </td>
                    <td class="text-end">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <!-- Input de precio -->
                            <input type="${tipo}"
                                class="form-control form-control-solid input-precio w-100px"
                                name="products[${id}][price]"
                                value="${preciodefinitivo}"
                                placeholder="0.00" ${readonly}/>
                            <!-- Precio visible -->
                            <span class="fw-bold text-primary fs-2" data-kt-pos-element="item-total">${precio}</span>


                            <!-- Input cantidad -->
                            <input type="hidden"
                                class="form-control form-control-solid input-cantidad"
                                name="products[${id}][quantity]"
                                value="1"
                                placeholder="0" />

                            <!-- Input subtotal -->
                            <input type="hidden"
                                name="products[${id}][subtotal]"
                                value="0.00" />
                        </div>
                    </td>
                    <td>
                        <a onclick="quitarProductoDeTablaPorId('${id}')" class="btn btn-icon btn-light-danger">
                            <i class="ki-duotone ki-trash fs-2qx">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                                <span class="path4"></span>
                                <span class="path5"></span>
                            </i>                
                        </a>
                    </td>
                </tr>
                `;

            document.querySelector("#tabla-detalle-productos tbody").insertAdjacentHTML("beforeend", fila);
            const inputPrecio = document.querySelector("#tabla-detalle-productos tbody tr:last-child .input-precio");
            Inputmask({
                alias: "decimal",
                digits: 2,
                rightAlignNumerics: false,
                placeholder: "",
            }).mask(inputPrecio);

            inputPrecio.addEventListener('input', function() {
                const fila = this.closest('tr');
                const inputCantidad = fila.querySelector('[data-kt-dialer-control="input"]');
                const inputSubtotal = fila.querySelector('input[name*="[subtotal]"]');
                const cantidad = inputCantidad ? parseInt(inputCantidad.value || 1) : 1;
                const precioCustom = parseFloat(this.value || 0);

                // Actualizar span del total por ítem
                const totalSpan = fila.querySelector('[data-kt-pos-element="item-total"]');
                const nuevoTotal = (precioCustom * cantidad).toFixed(2);

                if (totalSpan) totalSpan.textContent = `${nuevoTotal}`;
                if (inputSubtotal) inputSubtotal.value = nuevoTotal;

                calcularTotales();
            });

            actualizarAvisoTabla();
            calcularTotales();
            if (filaVacia) filaVacia.style.display = 'none';

            // Activar el dialer
            if (typeof KTDialer !== 'undefined') {
                KTDialer.init();
            }
        }

        function seleccionarProducto(card) {
            const icono = card.querySelector('.seleccionado-icono');
            const id = card.getAttribute('data-id'); // ahora usamos ID como identificador único

            if (card.classList.contains('card-seleccionado')) {
                card.classList.remove('card-seleccionado');
                if (icono) icono.style.display = 'none';
                quitarProductoDeTablaPorId(id); // nueva función que elimina desde la tabla usando data-id
            } else {
                card.classList.add('card-seleccionado');
                if (icono) icono.style.display = 'block';
                agregarProducto(card); // sigue usando el mismo flujo de agregado
            }
        }

        function actualizarAvisoTabla() {
            const cuerpoTabla = document.getElementById('tabla-detalle-productos-body');
            const filaVacia = document.getElementById('fila-vacia');

            if (!cuerpoTabla || !filaVacia) return;

            const filas = cuerpoTabla.querySelectorAll('tr[data-id]');
            filaVacia.style.display = filas.length === 0 ? '' : 'none';
        }

        function quitarProductoDeTablaPorId(id) {
            const filas = document.querySelectorAll(`#tabla-detalle-productos-body tr[data-id="${id}"]`);
            filas.forEach(fila => fila.remove());

            // Desseleccionar la tarjeta correspondiente
            const card = document.querySelector(`.card-producto[data-id="${id}"]`);
            if (card) {
                card.classList.remove('card-seleccionado');

                const icono = card.querySelector('.seleccionado-icono');
                if (icono) icono.style.display = 'none';
            }

            actualizarAvisoTabla();
            calcularTotales();
        }

        document.addEventListener('click', function(e) {
            const control = e.target.closest('[data-kt-dialer-control]');
            if (!control) return;

            const action = control.dataset.ktDialerControl;
            if (action !== 'increase' && action !== 'decrease') return;

            const fila = control.closest('tr');
            const inputCantidad = fila.querySelector('[data-kt-dialer-control="input"]');
            const inputSubtotal = fila.querySelector('input[name*="[subtotal]"]');
            const inputCantidadHidden = fila.querySelector('input[name*="[quantity]"]');
            const esServicio = fila.dataset.servicio === '1' || fila.dataset.servicio === 1;
            
            let precioUnitario = parseFloat(fila.dataset.ktPosItemPrice || 0);
            
            // Si es un servicio, usar el precio del input de precio
            if (esServicio) {
                const inputPrecio = fila.querySelector('input[name*="[price]"]');
                if (inputPrecio && inputPrecio.value) {
                    precioUnitario = parseFloat(inputPrecio.value) || 0;
                }
            }
            
            const cantidad = inputCantidad ? parseInt(inputCantidad.value || 0) : 0;

            // Actualizar span del total por ítem
            const totalSpan = fila.querySelector('[data-kt-pos-element="item-total"]');
            const nuevoTotal = (precioUnitario * cantidad).toFixed(2);

            if (totalSpan) totalSpan.textContent = `${nuevoTotal}`;
            if (inputSubtotal) inputSubtotal.value = nuevoTotal;
            if (inputCantidadHidden) inputCantidadHidden.value = cantidad;

            setTimeout(calcularTotales, 50);
        });

        document.querySelector('#buscador-global').addEventListener('input', function() {
            const valor = this.value.toLowerCase().trim();
            const todasLasTarjetas = document.querySelectorAll('.card-producto');
            const mensaje = document.querySelector('#mensaje-sin-resultados');

            let hayCoincidencias = false;
            let primeraCoincidencia = null;

            todasLasTarjetas.forEach(card => {
                const nombre = (card.dataset.nombre || '').toLowerCase();
                const sku = (card.dataset.sku || '').toLowerCase();

                const coincide = nombre.includes(valor) || sku.includes(valor);
                card.style.display = coincide ? '' : 'none';

                if (coincide) {
                    hayCoincidencias = true;
                    if (!primeraCoincidencia) primeraCoincidencia = card;
                }
            });

            // Mostrar u ocultar el mensaje
            mensaje.style.display = hayCoincidencias ? 'none' : 'block';

            // Activar pestaña correspondiente
            if (primeraCoincidencia) {
                const tabPane = primeraCoincidencia.closest('.tab-pane');
                if (tabPane && tabPane.id) {
                    const enlaceNav = document.querySelector(`a.nav-link[href="#${tabPane.id}"]`);
                    if (enlaceNav) new bootstrap.Tab(enlaceNav).show();
                }
            } else {
                // Si no hay coincidencias, activar la primera pestaña
                const primerEnlace = document.querySelector('.nav-link');
                if (primerEnlace) new bootstrap.Tab(primerEnlace).show();
            }
        });
        document.getElementById('monto-entregado').addEventListener('input', function() {
            const entregado = parseFloat(this.value) || 0;
            const total = parseFloat(document.getElementById('input-monto-total').value) || 0;
            const vuelto = entregado - total;

            document.getElementById('monto-vuelto').value = vuelto >= 0 ? vuelto.toFixed(2) : '0.00';
        });

        function calcularTotales() {
            let subtotal = 0;
            const filas = document.querySelectorAll('#tabla-detalle-productos tbody tr');

            filas.forEach(fila => {
                const esServicio = fila.dataset.servicio === '1' || fila.dataset.servicio === 1;
                let precioUnitario = parseFloat(fila.dataset.ktPosItemPrice || 0);
                
                // Si es un servicio, usar el precio del input de precio
                if (esServicio) {
                    const inputPrecio = fila.querySelector('input[name*="[price]"]');
                    if (inputPrecio && inputPrecio.value) {
                        precioUnitario = parseFloat(inputPrecio.value) || 0;
                    }
                }
                
                const inputCantidad = fila.querySelector('[data-kt-dialer-control="input"]');
                const cantidad = inputCantidad ? parseInt(inputCantidad.value || 0) : 0;

                if (!isNaN(precioUnitario) && !isNaN(cantidad)) {
                    subtotal += precioUnitario * cantidad;
                }
            });


            // Obtener IGV desde input, fallback a 12% si no existe o no es válido
            const inputIGV = document.getElementById('input-igv');
            let porcentajeIGV = inputIGV ? parseFloat(inputIGV.value) : 12;
            porcentajeIGV = isNaN(porcentajeIGV) ? 12 : porcentajeIGV;

            // Si IGV es 0, no se aplica impuesto
            const impuesto = porcentajeIGV > 0 ? subtotal * (porcentajeIGV / 100) : 0;
            const totalFinal = subtotal + impuesto;

            const setTexto = (selector, valor) => {
                const el = document.querySelector(selector);
                if (el) el.textContent = `S/. ${valor.toFixed(2)}`;
            };

            const setValor = (id, valor) => {
                const el = document.getElementById(id);
                if (el) el.value = valor.toFixed(2);
            };

            setTexto('[data-kt-pos-element="total"]', subtotal);
            setTexto('[data-kt-pos-element="tax"]', impuesto);
            setTexto('[data-kt-pos-element="grant-total"]', totalFinal);

            setValor('input-monto-total', totalFinal);
            setValor('input-monto-subtotal', subtotal);
            setValor('input-monto-igv', impuesto);
        }
    </script>
    <script>
        // Define form element
        const form = document.getElementById('kt_ecommerce_edit_order_form');

        // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
        var validator = FormValidation.formValidation(
            form, {
                fields: {
                    'type_payment': {
                        validators: {
                            notEmpty: {
                                message: 'Seleccione un método de pago'
                            }
                        }
                    }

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
        const filaVacia = document.getElementById('selected_products_empty');

        $(document.querySelector('[name="type_payment"]')).on(
            "change",
            function() {
                // Revalidate the field when an option is chosen
                validator.revalidateField("type_payment");
            }
        );


        submitButton.addEventListener('click', function(e) {
            e.preventDefault();

            validator.validate().then(function(status) {
                const filasSeleccionadas = document.querySelectorAll(
                    '#tabla-detalle-productos-body tr[data-id]');
                let hayProductos = filasSeleccionadas.length > 0;

                let errores = [];

                // Validación extra de productos faltantes
                if (!hayProductos) {
                    filaVacia.style.display = 'table-row';
                    errores.push('Debes seleccionar al menos un producto.');
                } else {
                    filaVacia.style.display = 'none';
                }

                // Validar precios de servicios
                filasSeleccionadas.forEach(fila => {
                    const esServicio = fila.dataset.servicio === '1' || fila.dataset.servicio === 1;
                    if (esServicio) {
                        const inputPrecio = fila.querySelector('input.input-precio');
                        const precioCustom = parseFloat(inputPrecio.value || 0);
                        if (!inputPrecio.value || precioCustom <= 0) {
                            inputPrecio.classList.add('is-invalid');
                            let errorMsg = inputPrecio.parentNode.querySelector('.invalid-feedback');
                            if (errorMsg) errorMsg.style.display = 'block';
                            errores.push('El precio del servicio es obligatorio y debe ser mayor a 0.');
                        }
                    }
                });

                if (status !== 'Valid') {
                    errores.push('Seleccione un método de pago válido.');
                }

                if (errores.length > 0) {
                    Swal.fire({
                        html: "Lo siento, parece que hay algunos errores detectados, intente nuevamente.",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "Ok, lo tengo!",
                        customClass: {
                            confirmButton: "btn btn-primary",
                        },
                    });
                    return;
                }

                // Si todo está OK
                submitButton.setAttribute('data-kt-indicator', 'on');
                submitButton.disabled = true;
                setTimeout(() => {
                    submitButton.removeAttribute('data-kt-indicator');
                    submitButton.disabled = false;
                    form.submit();
                }, 2000);
            });
        });
    </script>
    <!--end::Custom Javascript-->
@endpush
