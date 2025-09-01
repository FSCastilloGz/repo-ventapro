@extends('dashboard.app')
@section('title', 'Editar Producto')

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
                            Editar producto</h1>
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
                    <form id="kt_docs_formvalidation_text" class="form d-flex flex-column flex-lg-row"
                        action="{{ route('product.update', ['id' => $id]) }}" method="POST" autocomplete="off"
                        enctype="multipart/form-data">
                        @csrf
                        <!--begin::Aside column-->
                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
                            <!--begin::Thumbnail settings-->
                            <div class="card card-flush py-4 ">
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
                                <div class="card-body text-center pt-0 fv-row">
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
                                    <!--begin::Image input-->
                                    @if ($producto_imagen == null)
                                        <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3"
                                            data-kt-image-input="true">
                                            <!--begin::Preview existing avatar-->
                                            <div class="image-input-wrapper w-150px h-150px">
                                            </div>
                                            <!--end::Preview existing avatar-->
                                            <!--begin::Label-->
                                            <label
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                title="Cambiar avatar">
                                                <!--begin::Icon-->
                                                <i class="ki-duotone ki-pencil fs-7">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <!--end::Icon-->
                                                <!--begin::Inputs-->
                                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                                <input type="hidden" name="avatar_remove" />
                                                <!--end::Inputs-->
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Cancel-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                title="cancelar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Cancel-->
                                            <!--begin::Remove-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                title="Eliminar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Remove-->
                                        </div>
                                    @else
                                        <div class="image-input  image-input-outline image-input-placeholder mb-3"
                                            data-kt-image-input="true">
                                            <!--begin::Preview existing avatar-->
                                            <div class="image-input-wrapper w-150px h-150px"
                                                style="background-image: url('{{ asset('storage/' . $producto_imagen) }}');">
                                            </div>
                                            <!--end::Preview existing avatar-->
                                            <!--begin::Label-->
                                            <label
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                title="Cambiar avatar">
                                                <!--begin::Icon-->
                                                <i class="ki-duotone ki-pencil fs-7">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <!--end::Icon-->
                                                <!--begin::Inputs-->
                                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                                <input type="hidden" name="avatar_remove" />
                                                <!--end::Inputs-->
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Cancel-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                title="cancelar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Cancel-->
                                            <!--begin::Remove-->
                                            <span
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                title="Eliminar avatar">
                                                <i class="ki-duotone ki-cross fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <!--end::Remove-->
                                        </div>
                                    @endif
                                    <!--end::Image input-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7">Establezca la imagen. Solo se aceptan archivos de imagen
                                        *.png, *.jpg y *. jpeg.</div>
                                    <!--end::Description-->
                                </div> <!--end::Card body-->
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
                                        id="kt_ecommerce_add_category_status_select" name="product_status">
                                        <option value="1" {{ $producto_estado == 1 ? 'selected="selected"' : '' }}>
                                            Activo
                                        </option>
                                        <option value="0" {{ $producto_estado == 0 ? 'selected="selected"' : '' }}>
                                            Inactivo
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
                            <!--begin::Category-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>Categoria</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!--begin::Label-->
                                    <label class="form-label">Categoría</label>
                                    <!--end::Label-->
                                    <div class="border rounded">
                                        <select id="kt_docs_select2_rich_content"
                                            class="form-select form-select-solid"
                                            data-placeholder="Seleccione una opción" name="product_category"
                                            data-allow-clear="true">
                                            <option value=""></option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id_categoria }}"
                                                    @if ($category->descripcion)
                                                        data-kt-rich-content-subcontent="{{ \Illuminate\Support\Str::limit($category->descripcion, 30) }}
"
                                                    @else
                                                    data-kt-rich-content-subcontent="No disponible"
                                                    @endif
                                                        data-kt-rich-content-icon-symbol="{{ substr($category->nombre_categoria, 0, 1) }}"
                                                    data-kt-rich-content-icon="{{ asset('storage/' . $category->imagen) }}" {{ $category->id_categoria == $producto_id_categoria ? 'selected' : '' }}>
                                                    {{ $category->nombre_categoria }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7 py-2 mb-10">Establezca una categoria.</div>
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
                                        <h2>Marca</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!--begin::Label-->
                                    <label class="form-label">Marca</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-placeholder="Seleccione una opción" name="product_brand"
                                        data-allow-clear="true">
                                        <option value=""></option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id_marca }}" {{ $brand->id_marca == $producto_id_marca ? 'selected' : '' }}>{{ $brand->nombre_marca }}</option>
                                        @endforeach
                                    </select> <!--end::Select2-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7 py-2 mb-10">Establezca una marca.</div>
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
                                        <h2>Presentacion</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Input group-->
                                    <!--begin::Label-->
                                    <label class="form-label">Presentacion</label>
                                    <!--end::Label-->
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-placeholder="Seleccione una opción" data-allow-clear="true"
                                        name="product_presentation">
                                        <option value=""></option>
                                        @foreach ($presentations as $presentation)
                                            <option value="{{ $presentation->id_unidad_medida }}" {{ $presentation->id_unidad_medida == $producto_id_presentacion ? 'selected' : '' }}  >
                                                {{ $presentation->unidad_medida }}</option>
                                        @endforeach
                                    </select> <!--end::Select2-->
                                    <!--begin::Description-->
                                    <div class="text-muted fs-7 py-2 mb-10">Establezca una presentacion.</div>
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
                                                    <label class="required form-label">Nombre</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="product_name"
                                                        class="form-control form-control-solid mb-2" placeholder="Nombre"
                                                        value="{{ $producto_nombre }}" />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Se requiere un nombre que sea unico.</div>
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                                <!--begin::Input group-->
                                                <div class="fv-row">
                                                    <!--begin::Label-->
                                                    <label class="form-label">Descripción</label>
                                                    <!--end::Label-->
                                                    <!--begin::Editor-->
                                                    <textarea name="product_description" class="form-control form-control-solid mb-2" placeholder="Descripcion">{{ $producto_descripcion }}</textarea>
                                                    <!--end::Editor-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Establecer una descripción.</div>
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
                                                    <label class="required form-label">Precio</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="price"
                                                        class="form-control form-control-solid mb-2 input-precio"
                                                        placeholder="0.00" value="{{ $producto_precio }}" />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Establezca el precio.</div>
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
                                                    <label class="required form-label">SKU</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="sku"
                                                        class="form-control form-control-solid mb-2" placeholder="SKU"
                                                        value="{{ $producto_sku }}" />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Ingrese el SKU.</div>
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                                <!--begin::Input group-->
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class="form-label">Código de barras</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" name="barcode"
                                                        class="form-control form-control-solid mb-2"
                                                        placeholder="Código de barras"
                                                        value="{{ $producto_codigo_barra }}" />
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Ingrese el código de barras.</div>
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Input group-->
                                                <!--begin::Input group-->
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class="required form-label">Cantidad</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <div class="d-flex gap-3">
                                                        <input type="text" name="shelf"
                                                            class="form-control form-control-solid mb-2 input-cantidad-estante"
                                                            placeholder="Estante" value="{{ $producto_estante }}" />
                                                        <input type="text" name="warehouse"
                                                            class="form-control form-control-solid mb-2 input-cantidad-almacen"
                                                            placeholder="Almacén" value="{{ $producto_almacen }}" />
                                                    </div>
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Ingrese la cantidad.</div>
                                                    <!--end::Description-->
                                                    <!--end::Input group-->
                                                </div>
                                                <div class="mb-10 fv-row">
                                                    <!--begin::Label-->
                                                    <label class="form-label">Variaciones</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <div class="d-flex gap-3 mb-2">
                                                        <input type="text" name="color"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Color" value="{{ $producto_color }}" />
                                                        <input type="text" name="size"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Tamaño" value="{{ $producto_tamano }}" />
                                                    </div>
                                                    <!--end::Input-->
                                                    <!--begin::Input-->
                                                    <div class="d-flex gap-3 mb-2">
                                                        <input type="text" name="material"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Material" value="{{ $producto_material }}" />
                                                        <input type="text" name="style"
                                                            class="form-control form-control-solid mb-2"
                                                            placeholder="Estilo" value="{{ $producto_estilo }}" />
                                                    </div>
                                                    <!--end::Input-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7">Ingrese las variaciones.
                                                    </div>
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
                                <a class="btn btn-light-primary me-5" href="{{ route('product.index') }}">Regresar</a>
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
    <script>
        // Define form element
        const form = document.getElementById('kt_docs_formvalidation_text');
        const inputPrecio =
            document.querySelector(".input-precio");
        // Aplica el mask para decimales (por ejemplo, dos decimales)
        Inputmask({
            alias: "decimal",
            digits: 2,
            placeholder: "",
            rightAlign: false

        }).mask(inputPrecio);

        const inputCantidad =
            document.querySelector(".input-cantidad-estante");
        const inputCantidadAlmacen =
            document.querySelector(".input-cantidad-almacen");
        Inputmask({
            alias: "integer",
            placeholder: "",
            rightAlign: false
        }).mask(inputCantidad);
        Inputmask({
            alias: "integer",
            placeholder: "",
            rightAlign: false
        }).mask(inputCantidadAlmacen);

        // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
        var validator = FormValidation.formValidation(
            form, {
                fields: {
                    'product_name': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El nombre debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'sku': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El SKU debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'barcode': {
                        validators: {
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El codigo de barras debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'product_description': {
                        validators: {
                            stringLength: {
                                max: 256,
                                message: 'La descripción no debe exceder los 256 caracteres'
                            },
                        }
                    },
                    'color': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El color no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'size': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El tamaño no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'style': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El estilo no debe exceder los 30 caracteres'
                            },
                        }
                    },

                    'material': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El material no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'price': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            regexp: {
                                regexp: /^[0-9]+(\.[0-9]+)?$/,
                                message: 'El precio solo puede contener números y decimales'
                            },
                            stringLength: {
                                max: 10,
                                message: 'El precio no debe exceder los 10 caracteres'
                            },
                        }
                    },
                    'shelf': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto para la estanteria'
                            },
                            regexp: {
                                regexp: /^[0-9]+(\.[0-9]+)?$/,
                                message: 'La cantidad de la estanteria solo puede contener números y decimales'
                            },
                            stringLength: {
                                max: 10,
                                message: 'La cantidad de la estanteria no debe exceder los 10 caracteres'
                            },
                        }
                    },
                    'warehouse': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto para el almacen'
                            },
                            regexp: {
                                regexp: /^[0-9]+(\.[0-9]+)?$/,
                                message: 'La cantidad del almacen solo puede contener números y decimales'
                            },
                            stringLength: {
                                max: 10,
                                message: 'La cantidad del almacen no debe exceder los 10 caracteres'
                            },
                        }
                    },
                    'avatar': {
                        validators: {
                            file: {
                                extension: 'jpg,jpeg,png',
                                type: 'image/jpeg,image/png,image/jpg',
                                message: 'El archivo seleccionado no es válido'
                            },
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
        <script>
        // Format options
        const optionFormat = (item) => {
            if (!item.id) {
                return item.text;
            }

            var span = document.createElement('span');
            var template = '';

            if (item.element.getAttribute('data-kt-rich-content-icon') === 'http://localhost/storage') {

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
