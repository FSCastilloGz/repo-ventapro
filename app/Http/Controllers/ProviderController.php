<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;



class ProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $providers = DB::select('CALL sp_view_proveedor()');
        return view('provider.provider', compact('providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_natural()
    {
        $sexs = DB::select('CALL sp_view_sexo()');
        $types_documents = DB::select('CALL sp_view_tipo_documento()');
        $types_vias = DB::select('CALL sp_view_tipo_via()');
        $types_zonas = DB::select('CALL sp_view_tipo_zona()');

        return view('provider.create_natural_provider', compact('sexs', 'types_documents', 'types_vias', 'types_zonas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_legal()
    {
        $types_vias = DB::select('CALL sp_view_tipo_via()');
        $types_zonas = DB::select('CALL sp_view_tipo_zona()');

        return view('provider.create_legal_provider', compact('types_vias', 'types_zonas'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store_natural(Request $request)
    {
    try {

            // Validar la solicitud
            $request->validate([
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'provider_status' => 'required|boolean',
                'name' => 'required|string|min:3|max:24',
                'lastname_patern' => 'nullable|string|max:30',
                'lastname_matern' => 'nullable|string|max:30',
                'type_document' => 'nullable',
                'number_document' => 'nullable|string|max:30|unique:actores,numero_documento',
                'email' => 'nullable|string|max:50',
                'sex' => 'nullable',
                'date_birthday'=> 'nullable',
                'phone' => 'nullable',
                'operator' => 'nullable',
                'detail_via' => 'nullable',
                'number' => 'nullable',
                'ubigeo' => 'nullable',
                'department' => 'nullable',
                'province' => 'nullable',
                'district' => 'nullable'
            ],
            [
                'number_document.unique' => 'El numero de documento ya está en uso.',

            ],

        );
        $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $imagen_provider = $request->file('avatar');
            $status_provider = (int) $request->input('provider_status');
            $name_provider = $request->input('name');
            $last_name_patern_provider = $request->input('lastname_patern');
            $last_name_matern_provider = $request->input('lastname_matern');
            $type_document_provider = $request->input('type_document');
            $number_document_provider = $request->input('number_document');
            $email_provider = $request->input('email');
            $sex_provider = $request->input('sex');
            $date_birthday_raw = $request->input('date_birthday');
            $date_birthday_provider = null;
            if (!empty($date_birthday_raw)) {
                $date_birthday_provider = Carbon::createFromFormat('d/m/Y', $date_birthday_raw)->format('Y-m-d');
            }
            $phone_provider = $request->input('phone');
            $operator_provider = $request->input('operator');
            $detail_via_provider = $request->input('detail_via');
            $number_provider = $request->input('number');
            $denomiation_via_provider = $request->input('denomination_via');
            $denomination_area_provider = $request->input('denomination_area');
            $ubigeo_provider = $request->input('ubigeo');
            $department_provider = $request->input('department');
            $province_provider = $request->input('province');
            $district_provider = $request->input('district');

                        // Validar la imagen
            if ($imagen_provider) {
                // Guardar la imagen en el storage
                $imagen_provider = $imagen_provider->store('media/providers', 'public');
            }


            // Llamar al SP para insertar el proveedor
            DB::insert('CALL sp_insert_proveedor_natural(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $imagen_provider,
                $name_provider,
                $last_name_patern_provider,
                $last_name_matern_provider,
                $sex_provider,
                $date_birthday_provider,
                $email_provider,
                1,
                $status_provider,
                $type_document_provider,
                $number_document_provider,
                $phone_provider,
                $operator_provider,
                $detail_via_provider,
                $number_provider,
                $denomiation_via_provider,
                $denomination_area_provider,
                $ubigeo_provider,
                $department_provider,
                $province_provider,
                $district_provider,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $name_provider,
                'Proveedor',
                'ki-add-item',
                3,
            ]);

            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_proveedor')) {
            return redirect()->route('provider.index')->with('Success', 'Proveedor natural creado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Proveedor natural creado correctamente.');
            }

    }
    catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->route('provider.index')
            ->withErrors($e->validator)
            ->withInput();
    }
    catch (\Exception $e) {
        return redirect()->route('provider.index')
            ->with('Error', 'Ocurrió un error al crear el proveedor natural: ' . $e->getMessage());
    }
    }

        /**
     * Store a newly created resource in storage.
     */
    public function store_legal(Request $request)
    {
    try {
            // Validar la solicitud
            $request->validate([
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'provider_status' => 'required|boolean',
                'reason_social' => 'nullable|string|min:3|max:24',
                'trade_name' => 'required|string|max:30|unique:personas_juridicas,nombre_comercial',
                'website' => 'nullable|string|max:60',
                'type_document' => 'nullable',
                'number_document' => 'nullable|string|max:30|unique:actores,numero_documento',
                'email' => 'nullable|string|max:50',
                'date_birthday'=> 'nullable',
                'phone' => 'nullable',
                'operator' => 'nullable',
                'detail_via' => 'nullable',
                'number' => 'nullable',
                'denomination_via' => 'nullable',
                'denomination_area' => 'nullable',
                'ubigeo' => 'nullable',
                'department' => 'nullable',
                'province' => 'nullable',
                'district' => 'nullable'
            ],
            [
                'number_document.unique' => 'El numero de documento ya está en uso.',
                'trade_name.unique' => 'El nombre comercial ya está en uso.',


            ],

        );
        $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $imagen_provider = $request->file('avatar');
            $status_provider = (int) $request->input('provider_status');
            $reason_social_provider = $request->input('reason_social');
            $trade_name_provider = $request->input('trade_name');
            $website_provider = $request->input('website');
            $type_document_provider = $request->input('type_document');
            $number_document_provider = $request->input('number_document');
            $email_provider = $request->input('email');
            $phone_provider = $request->input('phone');
            $operator_provider = $request->input('operator');
            $detail_via_provider = $request->input('detail_via');
            $number_provider = $request->input('number');
            $denomiation_via_provider = $request->input('denomination_via');
            $denomination_area_provider = $request->input('denomination_area');
            $ubigeo_provider = $request->input('ubigeo');
            $department_provider = $request->input('department');
            $province_provider = $request->input('province');
            $district_provider = $request->input('district');

                        if ($imagen_provider) {
                // Guardar la imagen en el storage
                $imagen_provider = $imagen_provider->store('media/providers', 'public');
            }

            // Llamar al SP para insertar el proveedor
            DB::insert('CALL sp_insert_proveedor_legal(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $imagen_provider,
                $reason_social_provider,
                $trade_name_provider,
                $email_provider,
                $website_provider,
                0,
                $status_provider,
                $type_document_provider,
                $number_document_provider,
                $phone_provider,
                $operator_provider,
                $detail_via_provider,
                $number_provider,
                $denomiation_via_provider,
                $denomination_area_provider,
                $ubigeo_provider,
                $department_provider,
                $province_provider,
                $district_provider,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $trade_name_provider,
                'Proveedor',
                'ki-add-item',
                3,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_proveedor')) {
            return redirect()->route('provider.index')->with('Success', 'Proveedor legal creado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Proveedor legal creado correctamente.');
            }

    }
    catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->route('provider.index')
            ->withErrors($e->validator)
            ->withInput();
    }
    catch (\Exception $e) {
        return redirect()->route('provider.index')
            ->with('Error', 'Ocurrió un error al crear el proveedor legal: ' . $e->getMessage());
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $providers = DB::select('CALL sp_show_proveedor(?)', [$id]);
            if (empty($providers)) {
                return redirect()->route('provider.index')->with('Error', 'Proveedor no encontrado.');
            }
            $provider = $providers[0];
            $proveedor_tipo_proveedor = $provider->tipo_proveedor;
            $proveedor_estado = $provider->estado;
            $proveedor_numero_documento = $provider->numero_documento;
            $proveedor_nombre_documento = $provider->nombre_documento;
            $proveedor_peju_imagen = $provider->peju_imagen;
            $proveedor_razon_social = $provider->razon_social;
            $proveedor_nombre_comercial = $provider->nombre_comercial;
            $proveedor_sitio_web = $provider->sitio_web;
            $proveedor_peju_correo_electronico = $provider->peju_correo_electronico;
            $proveedor_pena_imagen = $provider->pena_imagen;
            $proveedor_nombre = $provider->nombre;
            $proveedor_apellido_paterno = $provider->apellido_paterno;
            $proveedor_apellido_materno = $provider->apellido_materno;
            $proveedor_denominacion_sexo = $provider->denominacion_sexo;
            $proveedor_fecha_nacimiento = $provider->fecha_nacimiento;
            $proveedor_pena_correo_electronico = $provider->pena_correo_electronico;
            $proveedor_detalle_via = $provider->detalle_via;
            $proveedor_numero = $provider->numero;
            $proveedor_denominacion_via = $provider->denominacion_via;
            $proveedor_denominacion_zona = $provider->denominacion_zona;
            $proveedor_ubigeo = $provider->ubigeo;
            $proveedor_departamento = $provider->departamento;
            $proveedor_provincia = $provider->provincia;
            $proveedor_distrito = $provider->distrito;
            $proveedor_numero_telefono = $provider->numero_telefono;
            $proveedor_operador = $provider->operador;

            return view('provider.show_provider', compact( 
            'proveedor_tipo_proveedor', 
            'proveedor_estado', 
            'proveedor_numero_documento', 
            'proveedor_nombre_documento', 
            'proveedor_peju_imagen', 
            'proveedor_razon_social', 
            'proveedor_nombre_comercial', 
            'proveedor_sitio_web', 
            'proveedor_peju_correo_electronico', 
            'proveedor_pena_imagen', 
            'proveedor_nombre', 
            'proveedor_apellido_paterno', 
            'proveedor_apellido_materno', 
            'proveedor_denominacion_sexo', 
            'proveedor_fecha_nacimiento', 
            'proveedor_pena_correo_electronico', 
            'proveedor_detalle_via', 
            'proveedor_numero',
            'proveedor_denominacion_via', 
            'proveedor_denominacion_zona', 
            'proveedor_ubigeo',
            'proveedor_departamento', 
            'proveedor_provincia', 
            'proveedor_distrito', 
            'proveedor_numero_telefono', 
            'proveedor_operador', 
            ));
        } catch (\Exception $e) {
            return redirect()->route('provider.index')->with('Error', 'Error al obtener el proveedor: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit_natural(string $id)
    {
        try {
            $providers = DB::select('CALL sp_show_proveedor(?)', [$id]);
            if (empty($providers)) {
                return redirect()->route('provider.index')->with('Error', 'Proveedor no encontrado.');
            }

            $provider = $providers[0];
            $proveedor_tipo_proveedor = $provider->tipo_proveedor;
            $proveedor_estado = $provider->estado;
            $proveedor_numero_documento = $provider->numero_documento;

            $proveedor_id_nombre_documento = $provider->id_tipo_documento;
            $proveedor_nombre_documento = $provider->nombre_documento;
            $proveedor_pena_imagen = $provider->pena_imagen;
            $proveedor_nombre = $provider->nombre;
            $proveedor_apellido_paterno = $provider->apellido_paterno;
            $proveedor_apellido_materno = $provider->apellido_materno;

            $proveedor_id_denominacion_sexo = $provider->id_sexo;
            $proveedor_denominacion_sexo = $provider->denominacion_sexo;

            $proveedor_fecha_nacimiento = Carbon::parse($provider->fecha_nacimiento)->format('d/m/Y');           
            $proveedor_pena_correo_electronico = $provider->pena_correo_electronico;
            $proveedor_detalle_via = $provider->detalle_via;
            $proveedor_numero = $provider->numero;

            $proveedor_id_denominacion_via = $provider->id_tipo_via;
            $proveedor_denominacion_via = $provider->denominacion_via;

            $proveedor_id_denominacion_zona = $provider->id_tipo_zona;
            $proveedor_denominacion_zona = $provider->denominacion_zona;
            $proveedor_ubigeo = $provider->ubigeo;
            $proveedor_departamento = $provider->departamento;
            $proveedor_provincia = $provider->provincia;
            $proveedor_distrito = $provider->distrito;
            $proveedor_numero_telefono = $provider->numero_telefono;
            $proveedor_operador = $provider->operador;

            $types_documents = DB::select('CALL sp_exception_tipo_documento(?)', [$proveedor_id_nombre_documento]);
            $types_vias = DB::select('CALL sp_exception_tipo_via(?)', [$proveedor_id_denominacion_via]);
            $types_zonas = DB::select('CALL sp_exception_tipo_zona(?)', [$proveedor_id_denominacion_zona]);
            $sexs = DB::select('CALL sp_exception_sexo(?)', [$proveedor_id_denominacion_sexo]);
            
            return view('provider.edit_natural_provider', compact(
            'id', 
            'proveedor_tipo_proveedor', 
            'proveedor_estado', 
            'proveedor_numero_documento',
            'proveedor_id_nombre_documento', 
            'proveedor_nombre_documento', 
            'proveedor_pena_imagen', 
            'proveedor_nombre', 
            'proveedor_apellido_paterno', 
            'proveedor_apellido_materno',
            'proveedor_id_denominacion_sexo', 
            'proveedor_denominacion_sexo', 
            'proveedor_fecha_nacimiento', 
            'proveedor_pena_correo_electronico', 
            'proveedor_detalle_via', 
            'proveedor_numero',
            'proveedor_id_denominacion_via',
            'proveedor_denominacion_via',
            'proveedor_id_denominacion_zona', 
            'proveedor_denominacion_zona', 
            'proveedor_ubigeo',
            'proveedor_departamento', 
            'proveedor_provincia', 
            'proveedor_distrito', 
            'proveedor_numero_telefono', 
            'proveedor_operador',
            'types_documents', 
            'types_vias', 
            'types_zonas', 
            'sexs', 
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error inesperado: ' . $e->getMessage());
        }

    }

    public function edit_legal(string $id)
    {
        try {
            $providers = DB::select('CALL sp_show_proveedor(?)', [$id]);
            if (empty($providers)) {
                return redirect()->route('provider.index')->with('Error', 'Proveedor no encontrado.');
            }

            $provider = $providers[0];
            $proveedor_tipo_proveedor = $provider->tipo_proveedor;
            $proveedor_estado = $provider->estado;
            $proveedor_numero_documento = $provider->numero_documento;

            $proveedor_id_nombre_documento = $provider->id_tipo_documento;
            $proveedor_nombre_documento = $provider->nombre_documento;

            $proveedor_peju_imagen = $provider->peju_imagen;
            $proveedor_razon_social = $provider->razon_social;
            $proveedor_nombre_comercial = $provider->nombre_comercial;
            $proveedor_sitio_web = $provider->sitio_web;

            $proveedor_peju_correo_electronico = $provider->peju_correo_electronico;
            $proveedor_detalle_via = $provider->detalle_via;
            $proveedor_numero = $provider->numero;

            $proveedor_id_denominacion_via = $provider->id_tipo_via;
            $proveedor_denominacion_via = $provider->denominacion_via;

            $proveedor_id_denominacion_zona = $provider->id_tipo_zona;
            $proveedor_denominacion_zona = $provider->denominacion_zona;
            $proveedor_ubigeo = $provider->ubigeo;
            $proveedor_departamento = $provider->departamento;
            $proveedor_provincia = $provider->provincia;
            $proveedor_distrito = $provider->distrito;
            $proveedor_numero_telefono = $provider->numero_telefono;
            $proveedor_operador = $provider->operador;

            $types_documents = DB::select('CALL sp_exception_tipo_documento(?)', [$proveedor_id_nombre_documento]);
            $types_vias = DB::select('CALL sp_exception_tipo_via(?)', [$proveedor_id_denominacion_via]);
            $types_zonas = DB::select('CALL sp_exception_tipo_zona(?)', [$proveedor_id_denominacion_zona]);
            
            return view('provider.edit_legal_provider', compact(
            'id', 
            'proveedor_tipo_proveedor', 
            'proveedor_estado', 
            'proveedor_numero_documento',
            'proveedor_id_nombre_documento', 
            'proveedor_nombre_documento', 
            'proveedor_peju_imagen', 
            'proveedor_razon_social', 
            'proveedor_nombre_comercial', 
            'proveedor_sitio_web',
            'proveedor_peju_correo_electronico', 
            'proveedor_detalle_via', 
            'proveedor_numero',
            'proveedor_id_denominacion_via',
            'proveedor_denominacion_via',
            'proveedor_id_denominacion_zona', 
            'proveedor_denominacion_zona', 
            'proveedor_ubigeo',
            'proveedor_departamento', 
            'proveedor_provincia', 
            'proveedor_distrito', 
            'proveedor_numero_telefono', 
            'proveedor_operador',
            'types_documents', 
            'types_vias', 
            'types_zonas', 
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error inesperado: ' . $e->getMessage());
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update_natural(Request $request, string $id)
    {
        try {
                $providers = DB::select('CALL sp_show_proveedor(?)', [$id]);
                $provider = $providers[0];
                $id_actor_provider = $provider->id_actor;



                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'provider_status' => 'required|boolean',
                    'name' => 'required|string|min:3|max:24',
                    'lastname_patern' => 'nullable|string|max:30',
                    'lastname_matern' => 'nullable|string|max:30',
                    'type_document' => 'nullable',
                    'number_document' => 'nullable|string|max:30|unique:actores,numero_documento,' . $id_actor_provider . ',id_actor',
                    'email' => 'nullable|string|max:50',
                    'sex' => 'nullable',
                    'date_birthday'=> 'nullable',
                    'phone' => 'nullable',
                    'operator' => 'nullable',
                    'detail_via' => 'nullable',
                    'number' => 'nullable',
                    'ubigeo' => 'nullable',
                    'department' => 'nullable',
                    'province' => 'nullable',
                    'district' => 'nullable'
                ],
                [
                    'number_document.unique' => 'El numero de documento ya está en uso.',

                ],

            );
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

                $imagen_provider = $request->file('avatar');
                $status_provider = (int) $request->input('provider_status');
                $name_provider = $request->input('name');
                $last_name_patern_provider = $request->input('lastname_patern');
                $last_name_matern_provider = $request->input('lastname_matern');
                $type_document_provider = $request->input('type_document');
                $number_document_provider = $request->input('number_document');
                $email_provider = $request->input('email');
                $sex_provider = $request->input('sex');
                $date_birthday_raw = $request->input('date_birthday');
                $date_birthday_provider = null;
                if (!empty($date_birthday_raw)) {
                    $date_birthday_provider = Carbon::createFromFormat('d/m/Y', $date_birthday_raw)->format('Y-m-d');
                }
                $phone_provider = $request->input('phone');
                $operator_provider = $request->input('operator');
                $detail_via_provider = $request->input('detail_via');
                $number_provider = $request->input('number');
                $denomiation_via_provider = $request->input('denomination_via');
                $denomination_area_provider = $request->input('denomination_area');
                $ubigeo_provider = $request->input('ubigeo');
                $department_provider = $request->input('department');
                $province_provider = $request->input('province');
                $district_provider = $request->input('district');

                $imagen_proveedor = $provider->pena_imagen;

                $removeImage = $request->input('avatar_remove');
                // Si el usuario marcó para eliminar la imagen existente
                if ($removeImage && $imagen_proveedor) {
                    if (Storage::disk('public')->exists($imagen_proveedor)) {
                        Storage::disk('public')->delete($imagen_proveedor);
                    }
                    $imagen_proveedor = null;
                }
                if ($imagen_provider) {
                    if ($imagen_proveedor && Storage::disk('public')->exists($imagen_proveedor)) {
                        Storage::disk('public')->delete($imagen_proveedor);
                    }
                    $imagen_provider = $imagen_provider->store('media/providers', 'public');
                }
                else {
                    $imagen_provider = $imagen_proveedor; // conservar si no hay cambios
                }


                // Llamar al SP para insertar el proveedor
                DB::insert('CALL sp_update_proveedor_natural(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $id,
                    $imagen_provider,
                    $name_provider,
                    $last_name_patern_provider,
                    $last_name_matern_provider,
                    $sex_provider,
                    $date_birthday_provider,
                    $email_provider,
                    1,
                    $status_provider,
                    $type_document_provider,
                    $number_document_provider,
                    $phone_provider,
                    $operator_provider,
                    $detail_via_provider,
                    $number_provider,
                    $denomiation_via_provider,
                    $denomination_area_provider,
                    $ubigeo_provider,
                    $department_provider,
                    $province_provider,
                    $district_provider,
                ]);


                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Edicion de ' . $name_provider,
                    'Proveedor',
                    'ki-pencil',
                    2,
                ]);

            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_proveedor')) {
                return redirect()->route('provider.index')->with('Success', 'Proveedor natural editado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Proveedor natural editoado correctamente.');
            }

        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('provider.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('provider.index')
                ->with('Error', 'Ocurrió un error al editar el proveedor natural: ' . $e->getMessage());
        }
    }

    public function update_legal(Request $request, string $id)
    {
    try {
            $providers = DB::select('CALL sp_show_proveedor(?)', [$id]);
            $provider = $providers[0];
            $id_actor_provider = $provider->id_actor;


            // Validar la solicitud
            $request->validate([
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'provider_status' => 'required|boolean',
                'reason_social' => 'nullable|string|min:3|max:24',
                'trade_name' => 'required|string|max:30|unique:personas_juridicas,nombre_comercial,' . $id_actor_provider . ',id_actor',
                'website' => 'nullable|string|max:60',
                'type_document' => 'nullable',
                'number_document' => 'nullable|string|max:30|unique:actores,numero_documento,' . $id_actor_provider . ',id_actor',
                'email' => 'nullable|string|max:50',
                'date_birthday'=> 'nullable',
                'phone' => 'nullable',
                'operator' => 'nullable',
                'detail_via' => 'nullable',
                'number' => 'nullable',
                'denomination_via' => 'nullable',
                'denomination_area' => 'nullable',
                'ubigeo' => 'nullable',
                'department' => 'nullable',
                'province' => 'nullable',
                'district' => 'nullable'
            ],
            [
                'number_document.unique' => 'El numero de documento ya está en uso.',
                'trade_name.unique' => 'El nombre comercial ya está en uso.',


            ],

        );
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $imagen_provider = $request->file('avatar');
            $status_provider = (int) $request->input('provider_status');
            $reason_social_provider = $request->input('reason_social');
            $trade_name_provider = $request->input('trade_name');
            $website_provider = $request->input('website');
            $type_document_provider = $request->input('type_document');
            $number_document_provider = $request->input('number_document');
            $email_provider = $request->input('email');
            $phone_provider = $request->input('phone');
            $operator_provider = $request->input('operator');
            $detail_via_provider = $request->input('detail_via');
            $number_provider = $request->input('number');
            $denomiation_via_provider = $request->input('denomination_via');
            $denomination_area_provider = $request->input('denomination_area');
            $ubigeo_provider = $request->input('ubigeo');
            $department_provider = $request->input('department');
            $province_provider = $request->input('province');
            $district_provider = $request->input('district');

            $imagen_proveedor = $provider->peju_imagen;

            $removeImage = $request->input('avatar_remove');

            // Si el usuario marcó para eliminar la imagen existente
            if ($removeImage && $imagen_proveedor) {
                if (Storage::disk('public')->exists($imagen_proveedor)) {
                    Storage::disk('public')->delete($imagen_proveedor);
                }
                $imagen_proveedor = null;
            }
            if ($imagen_provider) {
                if ($imagen_proveedor && Storage::disk('public')->exists($imagen_proveedor)) {
                    Storage::disk('public')->delete($imagen_proveedor);
                }
                $imagen_provider = $imagen_provider->store('media/providers', 'public');
            }
            else {
                $imagen_provider = $imagen_proveedor; // conservar si no hay cambios
            }



            // Llamar al SP para insertar el proveedor
            DB::insert('CALL sp_update_proveedor_legal(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $imagen_provider,
                $reason_social_provider,
                $trade_name_provider,
                $website_provider,
                $email_provider,
                0,
                $status_provider,
                $type_document_provider,
                $number_document_provider,
                $phone_provider,
                $operator_provider,
                $detail_via_provider,
                $number_provider,
                $denomiation_via_provider,
                $denomination_area_provider,
                $ubigeo_provider,
                $department_provider,
                $province_provider,
                $district_provider,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $trade_name_provider,
                'Proveedor',
                'ki-pencil',
                2,
            ]);

                        $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_proveedor')) {
            return redirect()->route('provider.index')->with('Success', 'Proveedor legal editado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Proveedor legal editado correctamente.');
            }

    }
    catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->route('provider.index')
            ->withErrors($e->validator)
            ->withInput();
    }
    catch (\Exception $e) {
        return redirect()->route('provider.index')
            ->with('Error', 'Ocurrió un error al editar el proveedor legal: ' . $e->getMessage());
    }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $id_actor = session('id_actor');
            $providers = DB::select('CALL sp_show_proveedor(?)', [$id]);
            $provider = $providers[0];
            $trade_name_provider = $provider->nombre_comercial;
            $name_provider = $provider->nombre;
            $tipo_provider = $provider->tipo_proveedor;
            if ($tipo_provider == 1){
                $imagen_provider = $provider->pena_imagen;
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Eliminacion de ' . $name_provider,
                    'Proveedor',
                    'ki-trash',
                    5,
                 ]);

            }
            else {
                $imagen_provider = $provider->peju_imagen;
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Eliminacion de ' . $trade_name_provider,
                    'Proveedor',
                    'ki-trash',
                    5,
                 ]);

            }
            
            if ($imagen_provider) {
                if (Storage::disk('public')->exists($imagen_provider)) {
                    Storage::disk('public')->delete($imagen_provider);
                }
            }
            DB::delete('CALL sp_delete_proveedor(?)', [$id]);


            return redirect()->route('provider.index')->with('Success', 'Proveedor eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('provider.index')
                    ->with('Error', 'No se puede eliminar el proveedor porque está relacionada con otras tablas');
            }
            return redirect()->route('provider.index')
                ->with('Error', 'Ocurrió un error al eliminar el proveedor: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('provider.index')
                ->with('Error', 'Ocurrió un error al eliminar el proveedor: ' . $e->getMessage());
        }
    }
    
    public function status(Request $request, string $id)
    {
        try {
              // Llamar al SP para habilitar o deshabilitar la categoría
            DB::update('CALL sp_status_proveedor(?)', [$id]);

            return redirect()->route('provider.index')->with('Success', 'Proveedor actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('provider.index')->with('Error', 'Ocurrió un error al actualizar el proveedor: ' . $e->getMessage());
        }
    }
}
