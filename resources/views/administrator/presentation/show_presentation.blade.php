@extends('administrator.dashboard.app')
@section('title', 'Mostrar presentación')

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
                            Mostrar presentación</h1>
                        <!--end::Title-->
                        <!--begin::Breadcrumb-->
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('administrator.dashboard.index') }}" class="text-muted text-hover-primary">Hogar</a>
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
                                <a href="{{ route('administrator.presentation.index') }}" class="text-muted text-hover-primary">Presentaciones</a>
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
                    <form id="kt_ecommerce_add_category_form" class="form d-flex flex-column flex-lg-row"
                        data-kt-redirect="#">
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
                                        @if ($estado_category == 1)
                                            <div class="rounded-circle bg-success w-15px h-15px"
                                                id="kt_ecommerce_add_category_status"></div>
                                        @else
                                            <div class="rounded-circle bg-danger w-15px h-15px"
                                                id="kt_ecommerce_add_category_status"></div>
                                        @endif
                                    </div> --}}
                                    <!--begin::Card toolbar-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Select2-->
                                    <select class="form-select form-select-solid mb-2" data-control="select2"
                                        data-hide-search="true" data-placeholder="Seleccione una opción"
                                        id="kt_ecommerce_add_category_status_select" disabled>
                                        @if ($estado_presentacion == 1)
                                            <option value="published">Activo</option>
                                        @else
                                            <option value="unpublished">Inactivo</option>
                                        @endif
                                    </select>
                                    <!--end::Select2-->
                                    <!--begin::Description-->
                                    {{-- <div class="text-muted fs-7">Establezca el estado de la categoría.</div> --}}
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
                                        <label class="form-label">Nombre de unidad de medida</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="presentation_name"
                                            class="form-control form-control-solid mb-2" placeholder="Nombre de unidad de medida"
                                            value="{{ $nombre_presentacion }}" readonly />
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        {{-- <div class="text-muted fs-7">Se requiere un nombre de categoría y se recomienda ser
                                            único.</div> --}}
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="mb-10 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label">Nombre de sigla</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="presentation_acronym"
                                            class="form-control form-control-solid mb-2" placeholder="Nombre de sigla"
                                            value="{{ $acronimo_presentacion }}" readonly />
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        {{-- <div class="text-muted fs-7">Se requiere un nombre de categoría y se recomienda ser
                                            único.</div> --}}
                                        <!--end::Description-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div>
                                        <!--begin::Label-->
                                        <label class="form-label">Descripción</label>
                                        <!--end::Label-->
                                        <!--begin::Editor-->
                                        <textarea name="textarea_input" class="form-control form-control-solid" readonly>{{ $descripcion_presentacion }}</textarea>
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
                                <a class="btn btn-light-primary" href="{{ route('administrator.presentation.index') }}">Regresar</a>
                                <!--end::Button-->
                                <!--begin::Button-->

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
        @include('administrator.layouts.administrator_footer')
        <!--end::Footer-->
    </div>

@endsection
@push('scripts')
    <!--begin::Vendors Javascript(used for this page only)-->
    <!--end::Vendors Javascript-->
    <!--begin::Custom Javascript(used for this page only)-->
    <!--end::Custom Javascript-->
    <!--end::Custom Javascript-->
@endpush
