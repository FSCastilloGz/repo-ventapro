@extends('dashboard.app')
@section('title', 'Mostrar Producto')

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
                            Mostrar producto</h1>
                        <!--end::Title-->
                        <!--begin::Breadcrumb-->
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('dashboard.index') }}"
                                    class="text-muted text-hover-primary">Hogar</a>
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
                            <li class="breadcrumb-item text-muted"><a href="{{ route('product.index') }}"
                                    class="text-muted text-hover-primary">Productos</a></li>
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
                    <!--begin::Form-->
                    <form id="kt_ecommerce_add_product_form" class="form d-flex flex-column flex-lg-row"
                        data-kt-redirect="apps/ecommerce/catalog/products.html">
                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                            <!--begin::Thumbnail settings-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Imagen</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body text-center pt-0">
                                    <!--begin::Image input-->
                                    <!--begin::Image input placeholder-->
                                    <style>
                                        .image-input-placeholder {
                                            background-image: url('{{ asset('media/svg/files/blank-image.svg') }}');
                                        }

                                        [data-bs-theme="dark"] .image-input-placeholder {
                                            background-image: url('{{ asset('media/svg/files/blank-image-dark.svg') }}');
                                        }
                                    </style>
                                    <!--end::Image input placeholder-->
                                    @if ($producto_imagen == null)
                                        <!--begin::Image input-->
                                        <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3"
                                            data-kt-image-input="true">
                                            <!--begin::Preview existing avatar-->
                                            <!--begin::Overlay-->
                                            <div class="image-input-wrapper w-150px h-150px">
                                            </div>
                                            <!--end::Preview existing avatar-->
                                        </div>
                                        <!--end::Image input-->
                                    @else
                                        <!--begin::Image input-->
                                        <div class="image-input image-input-outline image-input-placeholder mb-3"
                                            data-kt-image-input="true">
                                            <!--begin::Preview existing avatar-->
                                            <!--begin::Overlay-->

                                            <a class="d-block overlay" data-fslightbox="lightbox-basic"
                                                href="{{ asset('storage/' . $producto_imagen) }}">
                                                <div class="image-input-wrapper w-150px h-150px"
                                                    style="background-image: url({{ asset('storage/' . $producto_imagen) }})">
                                                </div>
                                                <!--begin::Action-->
                                                <div class="overlay-layer card-rounded bg-dark bg-opacity-25 shadow">
                                                    <i class="bi bi-eye-fill text-white fs-3x"></i>
                                                </div>
                                                <!--end::Action-->

                                            </a>
                                            <!--end::Preview existing avatar-->
                                        </div>
                                        <!--end::Image input-->
                                    @endif
                                    <!--end::Image input-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca la imagen en miniatura del producto.Solo *.png,
                                        *.jpg y
                                        *. jpeg se aceptan archivos de imagen</div> --}}
                                    <!--end::Description-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Thumbnail settings-->
                            <!--begin::Status-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Estado</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-2" data-control="select2"
                                        data-hide-search="true" data-placeholder="Seleccione una opción"
                                        id="kt_ecommerce_add_category_status_select" disabled>
                                        @if ($producto_estado == 1)
                                            <option value="published">Activo</option>
                                        @else
                                            <option value="unpublished">Inactivo</option>
                                        @endif
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca el estado del producto. Por defecto, se
                                        establece en "Activo".</div> --}}
                                    <!--end::Description-->
                                    <!--begin::Datepicker-->
                                    <!--end::Datepicker-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Status-->
                            <!--begin::Category-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Categorias</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!--begin::Label-->
                                    <label class="form-label">Categorías</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-7" data-control="select2"
                                        data-placeholder="Seleccione una opción" disabled>
                                        <option>{{ $producto_categoria }}</option>
                                    </select> <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7 mb-7">Add product to a category.</div> --}}
                                    <!--end::Description-->
                                    <!--end::Input group-->
                                    <!--begin::Button-->
                                    <a href="{{ route('category.create') }}" class="btn btn-light-success btn-sm">
                                        <i class="ki-duotone ki-add-item fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>Crear una nueva categoría</a>
                                    <!--end::Button-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Category-->
                            <!--begin::Brand-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Marcas</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!--begin::Label-->
                                    <label class="form-label">Marcas</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-7" data-control="select2"
                                        data-placeholder="Seleccione una opción" disabled>
                                        <option>{{ $producto_marca }}</option>
                                    </select> <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7 mb-7">Add product to a category.</div> --}}
                                    <!--end::Description-->
                                    <!--end::Input group-->
                                    <!--begin::Button-->
                                    <a href="{{ route('brand.create') }}" class="btn btn-light-success btn-sm">
                                        <i class="ki-duotone ki-add-item fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                        Crear una nueva marca</a>
                                    <!--end::Button-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Brand-->
                            <!--begin::Brand-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Presentaciones</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!--begin::Label-->
                                    <label class="form-label">Presentaciones</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-7" data-control="select2"
                                        data-placeholder="Seleccione una opción" disabled>
                                        <option>{{ $producto_presentacion }}</option>
                                    </select> <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7 mb-7">Add product to a category.</div> --}}
                                    <!--end::Description-->
                                    <!--end::Input group-->
                                    <!--begin::Button-->
                                    <a href="{{ route('presentation.create') }}" class="btn btn-light-success btn-sm">
                                        <i class="ki-duotone ki-add-item fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>Crear una nueva presentacion</a>
                                    <!--end::Button-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Brand-->
                        </div>
                        <!--end::Aside column-->
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                            <!--begin::Tab content-->
                            <div class="tab-content">
                                <!--begin::Tab pane-->
                                <div class="tab-pane fade show active" id="kt_ecommerce_add_product_general"
                                    role="tab-panel">
                                    <div class="d-flex flex-column gap-7 gap-lg-10">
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
                                                    <label class=" form-label">Nombre</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="product_name"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Nombre del producto" value="{{ $producto_nombre }}"
                                                        readonly />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    {{-- <div class="text-muted fs-7">A product name is required and recommended
                                                        to be unique.</div> --}}
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                                <!--begin::Input group-->
                                                <div>
                                                    <!--begin::Label-->
                                                    <label class="form-label">Descripción</label>
                                                    <!--end::Label-->
                                                    <!--begin::Editor-->
                                                    <textarea name="textarea_input" class="form-control form-control-solid" readonly>{{ $producto_descripcion }}</textarea>
                                                    <!--end::Editor-->
                                                    <!--begin::Description-->
                                                    {{-- <div class="text-muted fs-7">Establecer una descripción en el producto para mejor visibilidad.</div> --}}
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                            </div>
                                            <!--end::Card header-->
                                        </div>
                                        <!--end::General options-->
                                        <!--begin::Pricing-->
                                        <div class="card card-flush py-4">
                                            <!--begin::Card header-->
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h2>Precio</h2>
                                                </div>
                                            </div>
                                            <!--end::Card header-->
                                            <!--begin::Card body-->
                                            <div class="card-body pt-0">
                                                <!--begin::Input group-->
                                                <div class="fv-row">
                                                    <!--begin::Label-->
                                                    <label class=" form-label">Precio</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="price"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Precio del producto" value="{{ $producto_precio }}"
                                                        readonly />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    {{-- <div class="text-muted fs-7">Establezca el precio del producto.</div> --}}
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                            </div>
                                            <!--end::Card header-->
                                        </div>
                                        <!--end::Pricing-->
                                        <!--begin::Inventory-->
                                        <div class="card card-flush py-4">
                                            <!--begin::Card header-->
                                            <div class="card-header">
                                                <div class="card-title">
                                                    <h2>Inventario</h2>
                                                </div>
                                            </div>
                                            <!--end::Card header-->
                                            <!--begin::Card body-->
                                            <div class="card-body pt-0">
                                                <!--begin::Input group-->
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class=" form-label">SKU</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="sku"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Número de sku" value="{{ $producto_sku }}"
                                                        readonly />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    {{-- <div class="text-muted fs-7">Ingrese al producto SKU.</div> --}}
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                                <!--begin::Input group-->
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class=" form-label">Código de barras</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="barcode"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Número de código de barras"
                                                        value="{{ $producto_codigo_barra }}" readonly />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    {{-- <div class="text-muted fs-7">Ingrese el número de código de barras del producto.</div> --}}
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                                <!--begin::Input group-->
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class=" form-label">Cantidad</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <div class="d-flex gap-3">
                                                        <input type="number" name="shelf"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="En el estante" value="{{ $producto_estante }}"
                                                            readonly />
                                                        <input type="number" name="warehouse"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="En el almacén" value="{{ $producto_almacen }}"
                                                            readonly />
                                                    </div>
                                                    <!--end::Input group-->
                                                </div>
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class="form-label">Variaciones</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <div class="d-flex gap-3">
                                                        <input type="text" name=""
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Color" value="{{ $producto_color }}"
                                                            readonly />
                                                        <input type="text" name=""
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Tamaño" value="{{ $producto_tamano }}"
                                                            readonly />
                                                    </div>
                                                    <!--end::Input-->
                                                    <!--begin::Input-->
                                                    <div class="d-flex gap-3">
                                                        <input type="text" name=""
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Material" value="{{ $producto_material }}"
                                                            readonly />
                                                        <input type="text" name=""
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Estilo" value="{{ $producto_estilo }}"
                                                            readonly />
                                                    </div>
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    {{-- <div class="text-muted fs-7">Ingrese la cantidad del producto.</div> --}}
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Card header-->
                                            </div>
                                        </div>
                                        <!--end::Inventory-->
                                    </div>
                                </div>
                                <!--end::Tab pane-->
                            </div>
                            <div class="d-flex justify-content-end">
                                <!--begin::Button-->
                                <a class="btn btn-light-primary"
                                    href="{{ route('product.index') }}">Regresar</a>
                                <!--end::Button-->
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
    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    <!--end::Custom Javascript-->
@endpush
