@extends('dashboard.app')
@section('title', 'Ajustes')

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
                            Perfil</h1>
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
                            <li class="breadcrumb-item text-muted">Perfil</li>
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
                    <!--begin::Navbar-->
                    <div class="card mb-5 mb-xl-10">
                        <div class="card-body pt-9 pb-0">
                            <!--begin::Details-->
                            <div class="d-flex flex-column align-items-center">
                                <!--begin: Pic-->
                                <div class="mb-4">
                                    @if(session('imagen') != null)
                                    <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                        <img src="{{ asset('storage/' . session('imagen')) }}" alt="image"
                                            class="img-fluid rounded-circle">
                                    </div>
                                    @else
<div class="symbol symbol-100px symbol-circle">
    <div class="symbol-label fs-2 fw-semibold text-primary">{{ substr(session('nombre'), 0, 1) }}</div>
</div>

                                    @endif
                                </div>
                                <!--end::Pic-->
                                <!--begin::Info-->
                                <div class="flex-grow-1">
                                    <!--begin::Name-->
                                    <div class="d-flex justify-content-center align-items-center mb-4">
                                        <p class="text-gray-900 fs-2 fw-bold me-2">{{ session('nombre') }}
                                            {{ session('apellido') }}</p>
                                    </div>
                                    <!--end::Name-->
                                    <!--begin::Info-->
                                    <div class="d-flex justify-content-center">
                                        <p class="d-flex align-items-center text-gray-500 me-5 mb-2">
                                            <i class="ki-duotone ki-profile-circle fs-4 me-1">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>{{ session('rol') }}
                                        </p>
                                        <p class="d-flex align-items-center text-gray-500 me-5 mb-2">
                                            <i class="ki-duotone ki-geolocation fs-4 me-1">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>{{ $pena_correo_electronico ?? 'No disponible' }}
                                        </p>
                                        <p class="d-flex align-items-center text-gray-500 me-5 mb-2">
                                            <i class="ki-duotone ki-user fs-4">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>{{ session('usuario') }}
                                        </p>
                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::Details-->
                            <!--begin::Navs-->
                            <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                                <!--begin::Nav item-->
                                <li class="nav-item mt-2">
                                    <a class="nav-link text-active-primary ms-0 me-10 py-5 "
                                        href="{{ route('profile.index') }}">Descripción general</a>
                                </li>
                                <!--end::Nav item-->
                                <!--begin::Nav item-->
                                <li class="nav-item mt-2">
                                    <a class="nav-link text-active-primary ms-0 me-10 py-5 active"
                                        href="{{ route('profile.setting') }}">Ajustes</a>
                                </li>
                                <!--end::Nav item-->
                            </ul>
                            <!--begin::Navs-->
                        </div>
                    </div>
                    <!--end::Navbar-->
                    <!--begin::Basic info-->
                    <div class="card mb-5 mb-xl-10">
                        <!--begin::Card header-->
                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                            data-bs-target="#kt_account_profile_details" aria-expanded="true"
                            aria-controls="kt_account_profile_details">
                            <!--begin::Card title-->
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">Detalles del perfil</h3>
                            </div>
                            <!--end::Card title-->
                        </div>
                        <!--begin::Card header-->
                        <!--begin::Content-->
                        <div id="kt_account_settings_profile_details" class="collapse show">
                            <!--begin::Form-->
                        <form id="kt_docs_formvalidation_text" class="form"
                            action="{{ route('profile.update', ['id' => $id]) }}" method="POST" autocomplete="off"
                            enctype="multipart/form-data">
                            @csrf                        <!--begin::Aside column-->
                                <!--begin::Card body-->
                                <div class="card-body border-top p-9 fv-row">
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

                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Avatar</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8">
                                            @if ($pena_imagen == null)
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
                                                        style="background-image: url('{{ asset('storage/' . $pena_imagen) }}');">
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
                                                        <input type="file" name="avatar"
                                                            accept=".png, .jpg, .jpeg" />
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
                                            <!--begin::Hint-->
                                            <div class="form-text">Solo
                                                *.png, *.jpg y *. jpeg se aceptan archivos de imagen</div>
                                            <!--end::Hint-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Nombre
                                            completo</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8">
                                            <!--begin::Row-->
                                            <div class="row">
                                                <!--begin::Col-->
                                                <div class="col-lg-4 fv-row">
                                                    <input type="text" name="name"
                                                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                        placeholder="Nombre" value="{{ $nombre }}" />
                                                </div>
                                                <!--end::Col-->
                                                <!--begin::Col-->
                                                <div class="col-lg-4 fv-row">
                                                    <input type="text" name="lastname_patern"
                                                        class="form-control form-control-lg mb-3 form-control-solid"
                                                        placeholder="Apellido paterno" value="{{ $apellido_paterno }}" />
                                                </div>
                                                <!--end::Col-->
                                                <!--begin::Col-->
                                                <div class="col-lg-4 fv-row">
                                                    <input type="text" name="lastname_matern"
                                                        class="form-control form-control-lg form-control-solid"
                                                        placeholder="Apellido materno" value="{{ $apellido_materno }}" />
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Row-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Tipo de
                                            documento</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <select class="form-select form-select-solid" name="type_document"
                                                data-control="select2" data-placeholder="Seleccione una opción"
                                                data-allow-clear="true">
                                                <option></option>
                                                @foreach ($types_documents as $type_document)
                                                    <option value="{{ $type_document->id_tipo_documento }}" {{ $type_document->id_tipo_documento == $id_tipo_documento ? 'selected' : '' }}>
                                                        {{ $type_document->nombre_documento }}</option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                            <span class="required">Numero de documento</span>
                                            <span class="ms-1" data-bs-toggle="tooltip"
                                                title="Phone number must be active">
                                                <i class="ki-duotone ki-information-5 text-gray-500 fs-6">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </span>
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="tel" name="number_document"
                                                class="form-control form-control-lg form-control-solid"
                                                placeholder="Numero de documento" value="{{ $numero_documento }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Cargo</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="cargo"
                                                class="form-control form-control-lg form-control-solid" placeholder="Cargo"
                                                value="{{ $cargo }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                            <span class="required">Correo electronico</span>
                                            <span class="ms-1" data-bs-toggle="tooltip" title="Country of origination">
                                                <i class="ki-duotone ki-information-5 text-gray-500 fs-6">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </span>
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="email"
                                                class="form-control form-control-lg form-control-solid" placeholder="Correo electronico"
                                                value="{{ $pena_correo_electronico }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                            <span class="required">Denominacion de sexo</span>
                                            <span class="ms-1" data-bs-toggle="tooltip" title="Country of origination">
                                                <i class="ki-duotone ki-information-5 text-gray-500 fs-6">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </span>
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <select class="form-select form-select-solid" name="sex"
                                                data-control="select2" data-placeholder="Seleccione una opción"
                                                data-allow-clear="true">
                                                <option value=""></option>
                                                @foreach ($sexs as $sex)
                                                    <option value="{{ $sex->id_sexo }}" {{ $sex->id_sexo == $id_sexo ? 'selected' : '' }}>
                                                        {{ $sex->denominacion_sexo }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Fecha de
                                            nacimiento</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="date_birthday" id="kt_datepicker_2"
                                                class="form-control form-control-lg form-control-solid" placeholder="Fecha de nacimiento"
                                                value="{{ $fecha_nacimiento }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Telefono</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="phone" id="kt_inputmask_2"
                                                class="form-control form-control-lg form-control-solid" placeholder="Telefono"
                                                value="{{ $numero_telefono }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Operador</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="operator"
                                                class="form-control form-control-lg form-control-solid" placeholder="Operador"
                                                value="{{ $operador }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Detalle de via</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="detail_via"
                                                class="form-control form-control-lg form-control-solid" placeholder="Detalle de via"
                                                value="{{ $detalle_via }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Numero</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="number"
                                                class="form-control form-control-lg form-control-solid" placeholder="Numero"
                                                value="{{ $numero }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Tipo de via</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <select class="form-select form-select-solid" name="denomination_via"
                                                data-control="select2" data-placeholder="Seleccione una opción"
                                                data-allow-clear="true">
                                                <option></option>
                                                @foreach ($types_vias as $type_via)
                                                    <option value="{{ $type_via->id_tipo_via }}" {{ $type_via->id_tipo_via == $id_tipo_via ? 'selected' : '' }}>
                                                        {{ $type_via->denominacion_via }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Tipo de zona</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <select class="form-select form-select-solid" name="denomination_area"
                                                data-control="select2" data-placeholder="Seleccione una opción"
                                                data-allow-clear="true">
                                                <option></option>
                                                @foreach ($types_zonas as $type_zona)
                                                    <option value="{{ $type_zona->id_tipo_zona }}" {{ $type_zona->id_tipo_zona == $id_tipo_zona ? 'selected' : '' }}>
                                                        {{ $type_zona->denominacion_zona }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Ubigeo</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="ubigeo"
                                                class="form-control form-control-lg form-control-solid" placeholder="Ubigeo"
                                                value="{{ $ubigeo }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Departamento</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="department"
                                                class="form-control form-control-lg form-control-solid" placeholder="Departamento"
                                                value="{{ $departamento }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Provincia</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="province"
                                                class="form-control form-control-lg form-control-solid" placeholder="Provincia"
                                                value="{{ $provincia }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Distrito</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-8 fv-row">
                                            <input type="text" name="district"
                                                class="form-control form-control-lg form-control-solid" placeholder="Distrito"
                                                value="{{ $distrito }}" />
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Card body-->
                                <!--begin::Actions-->
                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                <button type="submit" id="kt_docs_formvalidation_text_submit"
                                    class="btn btn-light-success">
                                    <span class="indicator-label">Guardar cambios</span>
                                    <span class="indicator-progress">Por favor espera...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>                                </div>
                                <!--end::Actions-->
                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Basic info-->
                    <!--begin::Sign-in Method-->
                    <div class="card mb-5 mb-xl-10">
                        <!--begin::Card header-->
                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                            data-bs-target="#kt_account_signin_method">
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">Método de inicio de sesión</h3>
                            </div>
                        </div>
                        <!--end::Card header-->
                        <!--begin::Content-->
                        <div id="kt_account_settings_signin_method" class="collapse show">
                            <!--begin::Card body-->
                            <div class="card-body border-top p-9">
                                <!--begin::Email Address-->
                                <div class="d-flex flex-wrap align-items-center">
                                    <!--begin::Label-->
                                    <div id="kt_signin_email">
                                        <div class="fs-6 fw-bold mb-1">Usuario</div>
                                        <div class="fw-semibold text-gray-600">{{ session('usuario') }}</div>
                                    </div>
                                    <!--end::Label-->
                                    <!--begin::Edit-->
                                    <div id="kt_signin_email_edit" class="flex-row-fluid d-none">
                                        <!--begin::Form-->
                                        <form id="kt_signin_change_email" class="form"
                                            action="{{ route('profileuser.update', ['id' => session('id_actor')]) }}" method="POST" autocomplete="off"
                                            enctype="multipart/form-data">
                                            @csrf                        <!--begin::Aside column-->
                                            <div class="row mb-6">
                                                <div class="col-lg-6 mb-4 mb-lg-0">
                                                    <div class="fv-row mb-0">
                                                        <label for="emailaddress"
                                                            class="form-label fs-6 fw-bold mb-3">Ingrese nuevo nombre
                                                            usuario</label>
                                                        <input type="email"
                                                            class="form-control form-control-lg form-control-solid"
                                                            id="emailaddress" placeholder="Correo electrónico" name="emailaddress"
                                                            value="{{ session('usuario') }}" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="fv-row mb-0">
                                                        <label for="confirmemailpassword"
                                                            class="form-label fs-6 fw-bold mb-3">confirmar
                                                            Contraseña</label>
                                                        <input type="password"
                                                            class="form-control form-control-lg form-control-solid"
                                                            name="confirmemailpassword" id="confirmemailpassword" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <button id="kt_signin_submit" type="submit"
                                                    class="btn btn-primary me-2 px-6">Actualizar nombre de usuario</button>
                                                <button id="kt_signin_cancel" type="button"
                                                    class="btn btn-color-gray-500 btn-active-light-primary px-6">Cancelar</button>
                                            </div>
                                        </form>
                                        <!--end::Form-->
                                    </div>
                                    <!--end::Edit-->
                                    <!--begin::Action-->
                                    <div id="kt_signin_email_button" class="ms-auto">
                                        <button class="btn btn-light btn-active-light-primary">Cambiar correo
                                            electrónico</button>
                                    </div>
                                    <!--end::Action-->
                                </div>
                                <!--end::Email Address-->
                                <!--begin::Separator-->
                                <div class="separator separator-dashed my-6"></div>
                                <!--end::Separator-->
                                <!--begin::Password-->
                                <div class="d-flex flex-wrap align-items-center mb-10">
                                    <!--begin::Label-->
                                    <div id="kt_signin_password">
                                        <div class="fs-6 fw-bold mb-1">Contraseña</div>
                                        <div class="fw-semibold text-gray-600">************</div>
                                    </div>
                                    <!--end::Label-->
                                    <!--begin::Edit-->
                                    <div id="kt_signin_password_edit" class="flex-row-fluid d-none">
                                        <!--begin::Form-->
                                        <form id="kt_signin_change_password" class="form"
                                            action="{{ route('profilepassword.update', ['id' => session('id_actor')]) }}" method="POST" autocomplete="off"
                                            enctype="multipart/form-data">
                                            @csrf                        <!--begin::Aside column-->
                                            <div class="row mb-1">
                                                <div class="col-lg-4">
                                                    <div class="fv-row mb-0">
                                                        <label for="currentpassword"
                                                            class="form-label fs-6 fw-bold mb-3">Contraseña actual</label>
                                                        <input type="password"
                                                            class="form-control form-control-lg form-control-solid"
                                                            name="currentpassword" id="currentpassword" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="fv-row mb-0">
                                                        <label for="newpassword"
                                                            class="form-label fs-6 fw-bold mb-3">Nueva contraseña</label>
                                                        <input type="password"
                                                            class="form-control form-control-lg form-control-solid"
                                                            name="newpassword" id="newpassword" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="fv-row mb-0">
                                                        <label for="confirmpassword"
                                                            class="form-label fs-6 fw-bold mb-3">Confirmar nuevo
                                                            Contraseña</label>
                                                        <input type="password"
                                                            class="form-control form-control-lg form-control-solid"
                                                            name="confirmpassword" id="confirmpassword" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-text mb-5">La contraseña debe tener al menos 8 caracteres y
                                                contener
                                                símbolo</div>
                                            <div class="d-flex">
                                                <button id="kt_password_submit" type="submit"
                                                    class="btn btn-primary me-2 px-6">Actualizar contraseña</button>
                                            </div>
                                        </form>
                                        <!--end::Form-->
                                    </div>
                                    <!--end::Edit-->
                                    <!--begin::Action-->
                                    <div id="kt_signin_password_button" class="ms-auto">
                                        <button class="btn btn-light btn-active-light-primary">Restablecer
                                            contraseña</button>
                                    </div>
                                    <!--end::Action-->
                                </div>
                                <!--end::Password-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Sign-in Method-->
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
    <script>
        $("#kt_datepicker_2").flatpickr({
            dateFormat: "d/m/Y",
            locale: "es" // opcional, para usar formato europeo
        });
    </script>
    <script>
        // Define form element
        const form = document.getElementById('kt_docs_formvalidation_text');

        // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
        var validator = FormValidation.formValidation(
            form, {
                fields: {
                    'name': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la entrada de texto'
                            },
                            stringLength: {
                                min: 3,
                                max: 24,
                                message: 'El nombre  debe tener entre 3 y 24 caracteres'
                            },

                        }
                    },
                    'lastname_patern': {
                        validators: {
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El apellido paterno debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'lastname_matern': {
                        validators: {
                            stringLength: {
                                min: 3,
                                max: 30,
                                message: 'El apellido materno debe tener entre 3 y 30 caracteres'
                            },

                        }
                    },
                    'number_document': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El numero de documento no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'email': {
                        validators: {
                            stringLength: {
                                max: 50,
                                message: 'El correo electronico no debe exceder los 50 caracteres'
                            },
                        }
                    },
                    'sex': {
                        validators: {
                            notEmpty: {
                                message: 'Se requiere la seleccion'
                            }
                        }
                    },

                    'phone': {
                        validators: {
                            stringLength: {
                                max: 11,
                                message: 'El numero de telefono no debe exceder los 11 caracteres'
                            },
                        }
                    },
                    'operator': {
                        validators: {
                            stringLength: {
                                max: 20,
                                message: 'El precio de la categoría no debe exceder los 20 caracteres'
                            },
                        }
                    },
                    'detail_via': {
                        validators: {
                            stringLength: {
                                max: 24,
                                message: 'El detalle de via no debe exceder los 24 caracteres'
                            },
                        }
                    },
                    'number': {
                        validators: {
                            regexp: {
                                regexp: /^[0-9]+$/,
                                message: 'El numero de via solo puede contener números enteros'
                            },
                            stringLength: {
                                max: 10,
                                message: 'La cantidad del almacen no debe exceder los 10 caracteres'
                            },
                        }
                    },
                    'ubigeo': {
                        validators: {
                            stringLength: {
                                min: 6,
                                max: 6,
                                message: 'El ubigeo tiene que tener 6 caracteres'
                            },
                        }
                    },
                    'province': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'La provincia no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'department': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El departamento no debe exceder los 30 caracteres'
                            },
                        }
                    },
                    'district': {
                        validators: {
                            stringLength: {
                                max: 30,
                                message: 'El distrito no debe exceder los 30 caracteres'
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
                                        'kt_inputmask_2': {
                        validators: {
                            stringLength: {
                                max: 11,
                                message: 'El numero de telefono no debe exceder los 11 caracteres'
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
        "use strict";
        var KTAccountSettingsSigninMethods = function() {
            var t, e, n, o, i, s, r, a, l, d = function() {
                    e.classList.toggle("d-none"),
                        s.classList.toggle("d-none"),
                        n.classList.toggle("d-none")
                },
                c = function() {
                    o.classList.toggle("d-none"),
                        a.classList.toggle("d-none"),
                        i.classList.toggle("d-none")
                };
            return {
                init: function() {
                    var m;
                    t = document.getElementById("kt_signin_change_email"),
                        e = document.getElementById("kt_signin_email"),
                        n = document.getElementById("kt_signin_email_edit"),
                        o = document.getElementById("kt_signin_password"),
                        i = document.getElementById("kt_signin_password_edit"),
                        s = document.getElementById("kt_signin_email_button"),
                        r = document.getElementById("kt_signin_cancel"),
                        a = document.getElementById("kt_signin_password_button"),
                        e && (s.querySelector("button").addEventListener("click", (function() {
                                d()
                            })),
                            r.addEventListener("click", (function() {
                                d()
                            })),
                            a.querySelector("button").addEventListener("click", (function() {
                                c()
                            }))),
                        t && (m = FormValidation.formValidation(t, {
                                fields: {
                                    emailaddress: {
                                        validators: {
                                            notEmpty: {
                                                message: "Se requiere nombre de usuario"
                                            }
                                        }
                                    },
                                    confirmemailpassword: {
                                        validators: {
                                            notEmpty: {
                                                message: "Se requiere contraseña"
                                            }
                                        }
                                    }
                                },
                                plugins: {
                                    trigger: new FormValidation.plugins.Trigger,
                                    bootstrap: new FormValidation.plugins.Bootstrap5({
                                        rowSelector: ".fv-row"
                                    })
                                }
                            }),
                            t.querySelector("#kt_signin_submit").addEventListener("click", (function(e) {
                                e.preventDefault(),
                                    console.log("click"),
                                    m.validate().then((function(e) {
                                        "Valid" == e ? swal.fire({
                                            text: "Restablecimiento de nombre de usuario.",
                                            icon: "success",
                                            buttonsStyling: !1,
                                            confirmButtonText: "Proceder",
                                            customClass: {
                                                confirmButton: "btn font-weight-bold btn-light-primary"
                                            }
                                        }).then((function() {
                                            t.submit();
                                        })) : swal.fire({
                                            text: "Lo siento, parece que hay algunos errores detectados, intente nuevamente.",
                                            icon: "error",
                                            buttonsStyling: !1,
                                            confirmButtonText: "Ok, lo tengo!",
                                            customClass: {
                                                confirmButton: "btn font-weight-bold btn-light-primary"
                                            }
                                        })
                                    }))
                            }))),
                        function(t) {
                            var e, n = document.getElementById("kt_signin_change_password");
                            n && (e = FormValidation.formValidation(n, {
                                    fields: {
                                        currentpassword: {
                                            validators: {
                                                notEmpty: {
                                                    message: "Se requiere una contraseña actual"
                                                }
                                            }
                                        },
                                        newpassword: {
                                            validators: {
                                                notEmpty: {
                                                    message: "Se requiere una nueva contraseña"
                                                }
                                            }
                                        },
                                        confirmpassword: {
                                            validators: {
                                                notEmpty: {
                                                    message: "Confirmar que se requiere contraseña"
                                                },
                                                identical: {
                                                    compare: function() {
                                                        return n.querySelector('[name="newpassword"]')
                                                            .value
                                                    },
                                                    message: "The password and its confirm are not the same"
                                                }
                                            }
                                        }
                                    },
                                    plugins: {
                                        trigger: new FormValidation.plugins.Trigger,
                                        bootstrap: new FormValidation.plugins.Bootstrap5({
                                            rowSelector: ".fv-row"
                                        })
                                    }
                                }),
                                n.querySelector("#kt_password_submit").addEventListener("click", (function(t) {
                                    t.preventDefault(),
                                        console.log("click"),
                                        e.validate().then((function(t) {
                                            "Valid" == t ? swal.fire({
                                                text: "Restablecimiento de contraseña.",
                                                icon: "success",
                                                buttonsStyling: !1,
                                                confirmButtonText: "Proceder",
                                                customClass: {
                                                    confirmButton: "btn font-weight-bold btn-light-primary"
                                                }
                                            }).then((function() {
                                                n.submit();

                                            })) : swal.fire({
                                                text: "Lo siento, parece que hay algunos errores detectados, intente nuevamente.",
                                                icon: "error",
                                                buttonsStyling: !1,
                                                confirmButtonText: "Ok, lo tengo!",
                                                customClass: {
                                                    confirmButton: "btn font-weight-bold btn-light-primary"
                                                }
                                            })
                                        }))
                                })))
                        }()
                }
            }
        }();
        KTUtil.onDOMContentLoaded((function() {
            KTAccountSettingsSigninMethods.init()
        }));
    </script>
    <!--end::Custom Javascript-->
@endpush
