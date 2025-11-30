<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = DB::select('CALL sp_view_cliente()');
        return view('customer.customer', compact('customers'));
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

        return view('customer.create_natural_customer', compact('sexs', 'types_documents', 'types_vias', 'types_zonas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_legal()
    {
        $types_vias = DB::select('CALL sp_view_tipo_via()');
        $types_zonas = DB::select('CALL sp_view_tipo_zona()');

        return view('customer.create_legal_customer', compact('types_vias', 'types_zonas'));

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
                'customer_status' => 'required|boolean',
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
            $id_actor = session('id_actor');

            $imagen_customer = $request->file('avatar');
            $status_customer = (int) $request->input('customer_status');
            $name_customer = $request->input('name');
            $last_name_patern_customer = $request->input('lastname_patern');
            $last_name_matern_customer = $request->input('lastname_matern');
            $type_document_customer = $request->input('type_document');
            $number_document_customer = $request->input('number_document');
            $email_customer = $request->input('email');
            $sex_customer = $request->input('sex');
            $date_birthday_raw = $request->input('date_birthday');
            $date_birthday_customer = null;
            if (!empty($date_birthday_raw)) {
                $date_birthday_customer = Carbon::createFromFormat('d/m/Y', $date_birthday_raw)->format('Y-m-d');
            }
            $phone_customer = $request->input('phone');
            $operator_customer = $request->input('operator');
            $detail_via_customer = $request->input('detail_via');
            $number_customer = $request->input('number');
            $denomiation_via_customer = $request->input('denomination_via');
            $denomination_area_customer = $request->input('denomination_area');
            $ubigeo_customer = $request->input('ubigeo');
            $department_customer = $request->input('department');
            $province_customer = $request->input('province');
            $district_customer = $request->input('district');

            // Validar la imagen
            if ($imagen_customer) {
                // Guardar la imagen en el storage
                $imagen_customer = $imagen_customer->store('media/customers', 'public');
            }


            // Llamar al SP para insertar el cliente
            DB::insert('CALL sp_insert_cliente_natural(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $imagen_customer,
                $name_customer,
                $last_name_patern_customer,
                $last_name_matern_customer,
                $sex_customer,
                $date_birthday_customer,
                $email_customer,
                1,
                $status_customer,
                $type_document_customer,
                $number_document_customer,
                $phone_customer,
                $operator_customer,
                $detail_via_customer,
                $number_customer,
                $denomiation_via_customer,
                $denomination_area_customer,
                $ubigeo_customer,
                $department_customer,
                $province_customer,
                $district_customer,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Creacion de ' . $name_customer,
            'Cliente',
            'ki-add-item',
            3,
           ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_cliente')) {
            return redirect()->route('customer.index')->with('Success', 'Cliente natural creado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Cliente natural creado correctamente.');
            }
    }
    catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->route('customer.index')
            ->withErrors($e->validator)
            ->withInput();
    }
    catch (\Exception $e) {
        return redirect()->route('customer.index')
            ->with('Error', 'Ocurrió un error al crear el cliente natural: ' . $e->getMessage());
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
                    'customer_status' => 'required|boolean',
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

                $id_actor = session('id_actor');
                $imagen_customer = $request->file('avatar');
                $status_customer = (int) $request->input('customer_status');
                $reason_social_customer = $request->input('reason_social');
                $trade_name_customer = $request->input('trade_name');
                $website_customer = $request->input('website');
                $type_document_customer = $request->input('type_document');
                $number_document_customer = $request->input('number_document');
                $email_customer = $request->input('email');
                $phone_customer = $request->input('phone');
                $operator_customer = $request->input('operator');
                $detail_via_customer = $request->input('detail_via');
                $number_customer = $request->input('number');
                $denomiation_via_customer = $request->input('denomination_via');
                $denomination_area_customer = $request->input('denomination_area');
                $ubigeo_customer = $request->input('ubigeo');
                $department_customer = $request->input('department');
                $province_customer = $request->input('province');
                $district_customer = $request->input('district');

                
                // Validar la imagen
                if ($imagen_customer) {
                    // Guardar la imagen en el storage
                    $imagen_customer = $imagen_customer->store('media/customers', 'public');
                }

                // Llamar al SP para insertar el cliente
                DB::insert('CALL sp_insert_cliente_legal(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $imagen_customer,
                    $reason_social_customer,
                    $trade_name_customer,
                    $email_customer,
                    $website_customer,
                    0,
                    $status_customer,
                    $type_document_customer,
                    $number_document_customer,
                    $phone_customer,
                    $operator_customer,
                    $detail_via_customer,
                    $number_customer,
                    $denomiation_via_customer,
                    $denomination_area_customer,
                    $ubigeo_customer,
                    $department_customer,
                    $province_customer,
                    $district_customer,
                ]);

                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $trade_name_customer,
                'Cliente',
                'ki-add-item',
                3,
            ]);
                $usuario = Session::get('usu');

                if ($usuario && $usuario->hasPermiso('ver_cliente')) {
                return redirect()->route('customer.index')->with('Success', 'Cliente legal creado correctamente.');
                }
                else {
                    return redirect()->route('dashboard.index')->with('Success', 'Cliente legal creado correctamente.');
                }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('customer.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('customer.index')
                ->with('Error', 'Ocurrió un error al crear el cliente legal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
            if (empty($customers)) {
                return redirect()->route('customer.index')->with('Error', 'Cliente no encontrado.');
            }
            $customer = $customers[0];
            $cliente_tipo_cliente = $customer->tipo_cliente;
            $cliente_estado = $customer->estado;
            $cliente_numero_documento = $customer->numero_documento;
            $cliente_nombre_documento = $customer->nombre_documento;
            $cliente_peju_imagen = $customer->peju_imagen;
            $cliente_razon_social = $customer->razon_social;
            $cliente_nombre_comercial = $customer->nombre_comercial;
            $cliente_sitio_web = $customer->sitio_web;
            $cliente_peju_correo_electronico = $customer->peju_correo_electronico;
            $cliente_pena_imagen = $customer->pena_imagen;
            $cliente_nombre = $customer->nombre;
            $cliente_apellido_paterno = $customer->apellido_paterno;
            $cliente_apellido_materno = $customer->apellido_materno;
            $cliente_denominacion_sexo = $customer->denominacion_sexo;
            $cliente_fecha_nacimiento = $customer->fecha_nacimiento;
            $cliente_pena_correo_electronico = $customer->pena_correo_electronico;
            $cliente_detalle_via = $customer->detalle_via;
            $cliente_numero = $customer->numero;
            $cliente_denominacion_via = $customer->denominacion_via;
            $cliente_denominacion_zona = $customer->denominacion_zona;
            $cliente_ubigeo = $customer->ubigeo;
            $cliente_departamento = $customer->departamento;
            $cliente_provincia = $customer->provincia;
            $cliente_distrito = $customer->distrito;
            $cliente_numero_telefono = $customer->numero_telefono;
            $cliente_operador = $customer->operador;

            return view('customer.show_customer', compact( 
            'cliente_tipo_cliente', 
            'cliente_estado', 
            'cliente_numero_documento', 
            'cliente_nombre_documento', 
            'cliente_peju_imagen', 
            'cliente_razon_social', 
            'cliente_nombre_comercial', 
            'cliente_sitio_web', 
            'cliente_peju_correo_electronico', 
            'cliente_pena_imagen', 
            'cliente_nombre', 
            'cliente_apellido_paterno', 
            'cliente_apellido_materno', 
            'cliente_denominacion_sexo', 
            'cliente_fecha_nacimiento', 
            'cliente_pena_correo_electronico', 
            'cliente_detalle_via', 
            'cliente_numero',
            'cliente_denominacion_via', 
            'cliente_denominacion_zona', 
            'cliente_ubigeo',
            'cliente_departamento', 
            'cliente_provincia', 
            'cliente_distrito', 
            'cliente_numero_telefono', 
            'cliente_operador', 
            ));
        } catch (\Exception $e) {
            return redirect()->route('customer.index')->with('Error', 'Error al obtener el cliente: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit_natural(string $id)
    {
        try {
            $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
            if (empty($customers)) {
                return redirect()->route('customer.index')->with('Error', 'cliente no encontrado.');
            }

            $customer = $customers[0];
            $cliente_tipo_cliente = $customer->tipo_cliente;
            $cliente_estado = $customer->estado;
            $cliente_numero_documento = $customer->numero_documento;

            $cliente_id_nombre_documento = $customer->id_tipo_documento;
            $cliente_nombre_documento = $customer->nombre_documento;
            $cliente_pena_imagen = $customer->pena_imagen;
            $cliente_nombre = $customer->nombre;
            $cliente_apellido_paterno = $customer->apellido_paterno;
            $cliente_apellido_materno = $customer->apellido_materno;

            $cliente_id_denominacion_sexo = $customer->id_sexo;
            $cliente_denominacion_sexo = $customer->denominacion_sexo;

            $cliente_fecha_nacimiento = Carbon::parse($customer->fecha_nacimiento)->format('d/m/Y');           
            $cliente_pena_correo_electronico = $customer->pena_correo_electronico;
            $cliente_detalle_via = $customer->detalle_via;
            $cliente_numero = $customer->numero;

            $cliente_id_denominacion_via = $customer->id_tipo_via;
            $cliente_denominacion_via = $customer->denominacion_via;

            $cliente_id_denominacion_zona = $customer->id_tipo_zona;
            $cliente_denominacion_zona = $customer->denominacion_zona;
            $cliente_ubigeo = $customer->ubigeo;
            $cliente_departamento = $customer->departamento;
            $cliente_provincia = $customer->provincia;
            $cliente_distrito = $customer->distrito;
            $cliente_numero_telefono = $customer->numero_telefono;
            $cliente_operador = $customer->operador;

            $types_documents = DB::select('CALL sp_exception_tipo_documento(?)', [$cliente_id_nombre_documento]);
            $types_vias = DB::select('CALL sp_exception_tipo_via(?)', [$cliente_id_denominacion_via]);
            $types_zonas = DB::select('CALL sp_exception_tipo_zona(?)', [$cliente_id_denominacion_zona]);
            $sexs = DB::select('CALL sp_exception_sexo(?)', [$cliente_id_denominacion_sexo]);
            
            return view('customer.edit_natural_customer', compact(
            'id', 
            'cliente_tipo_cliente', 
            'cliente_estado', 
            'cliente_numero_documento',
            'cliente_id_nombre_documento', 
            'cliente_nombre_documento', 
            'cliente_pena_imagen', 
            'cliente_nombre', 
            'cliente_apellido_paterno', 
            'cliente_apellido_materno',
            'cliente_id_denominacion_sexo', 
            'cliente_denominacion_sexo', 
            'cliente_fecha_nacimiento', 
            'cliente_pena_correo_electronico', 
            'cliente_detalle_via', 
            'cliente_numero',
            'cliente_id_denominacion_via',
            'cliente_denominacion_via',
            'cliente_id_denominacion_zona', 
            'cliente_denominacion_zona', 
            'cliente_ubigeo',
            'cliente_departamento', 
            'cliente_provincia', 
            'cliente_distrito', 
            'cliente_numero_telefono', 
            'cliente_operador',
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
            $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
            if (empty($customers)) {
                return redirect()->route('customer.index')->with('Error', 'cliente no encontrado.');
            }

            $customer = $customers[0];
            $cliente_tipo_cliente = $customer->tipo_cliente;
            $cliente_estado = $customer->estado;
            $cliente_numero_documento = $customer->numero_documento;

            $cliente_id_nombre_documento = $customer->id_tipo_documento;
            $cliente_nombre_documento = $customer->nombre_documento;

            $cliente_peju_imagen = $customer->peju_imagen;
            $cliente_razon_social = $customer->razon_social;
            $cliente_nombre_comercial = $customer->nombre_comercial;
            $cliente_sitio_web = $customer->sitio_web;

            $cliente_peju_correo_electronico = $customer->peju_correo_electronico;
            $cliente_detalle_via = $customer->detalle_via;
            $cliente_numero = $customer->numero;

            $cliente_id_denominacion_via = $customer->id_tipo_via;
            $cliente_denominacion_via = $customer->denominacion_via;

            $cliente_id_denominacion_zona = $customer->id_tipo_zona;
            $cliente_denominacion_zona = $customer->denominacion_zona;
            $cliente_ubigeo = $customer->ubigeo;
            $cliente_departamento = $customer->departamento;
            $cliente_provincia = $customer->provincia;
            $cliente_distrito = $customer->distrito;
            $cliente_numero_telefono = $customer->numero_telefono;
            $cliente_operador = $customer->operador;

            $types_documents = DB::select('CALL sp_exception_tipo_documento(?)', [$cliente_id_nombre_documento]);
            $types_vias = DB::select('CALL sp_exception_tipo_via(?)', [$cliente_id_denominacion_via]);
            $types_zonas = DB::select('CALL sp_exception_tipo_zona(?)', [$cliente_id_denominacion_zona]);
            
            return view('customer.edit_legal_customer', compact(
            'id', 
            'cliente_tipo_cliente', 
            'cliente_estado', 
            'cliente_numero_documento',
            'cliente_id_nombre_documento', 
            'cliente_nombre_documento', 
            'cliente_peju_imagen', 
            'cliente_razon_social', 
            'cliente_nombre_comercial', 
            'cliente_sitio_web',
            'cliente_peju_correo_electronico', 
            'cliente_detalle_via', 
            'cliente_numero',
            'cliente_id_denominacion_via',
            'cliente_denominacion_via',
            'cliente_id_denominacion_zona', 
            'cliente_denominacion_zona', 
            'cliente_ubigeo',
            'cliente_departamento', 
            'cliente_provincia', 
            'cliente_distrito', 
            'cliente_numero_telefono', 
            'cliente_operador',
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
                $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
                $customer = $customers[0];
                $id_actor_customer = $customer->id_actor;



                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'customer_status' => 'required|boolean',
                    'name' => 'required|string|min:3|max:24',
                    'lastname_patern' => 'nullable|string|max:30',
                    'lastname_matern' => 'nullable|string|max:30',
                    'type_document' => 'nullable',
                    'number_document' => 'nullable|string|max:30|unique:actores,numero_documento,' . $id_actor_customer . ',id_actor',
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
                $id_actor = session('id_actor');
                $imagen_customer = $request->file('avatar');
                $status_customer = (int) $request->input('customer_status');
                $name_customer = $request->input('name');
                $last_name_patern_customer = $request->input('lastname_patern');
                $last_name_matern_customer = $request->input('lastname_matern');
                $type_document_customer = $request->input('type_document');
                $number_document_customer = $request->input('number_document');
                $email_customer = $request->input('email');
                $sex_customer = $request->input('sex');
                $date_birthday_raw = $request->input('date_birthday');
                $date_birthday_customer = null;
                if (!empty($date_birthday_raw)) {
                    $date_birthday_customer = Carbon::createFromFormat('d/m/Y', $date_birthday_raw)->format('Y-m-d');
                }
                $phone_customer = $request->input('phone');
                $operator_customer = $request->input('operator');
                $detail_via_customer = $request->input('detail_via');
                $number_customer = $request->input('number');
                $denomiation_via_customer = $request->input('denomination_via');
                $denomination_area_customer = $request->input('denomination_area');
                $ubigeo_customer = $request->input('ubigeo');
                $department_customer = $request->input('department');
                $province_customer = $request->input('province');
                $district_customer = $request->input('district');

                $imagen_cliente = $customer->pena_imagen;

                $removeImage = $request->input('avatar_remove');

                // Si el usuario marcó para eliminar la imagen existente
                if ($removeImage && $imagen_cliente) {
                    if (Storage::disk('public')->exists($imagen_cliente)) {
                        Storage::disk('public')->delete($imagen_cliente);
                    }
                    $imagen_cliente = null; // ya no guardamos nada
                }
                if ($imagen_customer) {
                    if ($imagen_cliente && Storage::disk('public')->exists($imagen_cliente)) {
                        Storage::disk('public')->delete($imagen_cliente);
                    }
                    $imagen_customer = $imagen_customer->store('media/customers', 'public');
                }
                else {
                    $imagen_customer = $imagen_cliente; // conservar si no hay cambios
                }



                // Llamar al SP para insertar el cliente
                DB::insert('CALL sp_update_cliente_natural(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $id,
                    $imagen_customer,
                    $name_customer,
                    $last_name_patern_customer,
                    $last_name_matern_customer,
                    $sex_customer,
                    $date_birthday_customer,
                    $email_customer,
                    1,
                    $status_customer,
                    $type_document_customer,
                    $number_document_customer,
                    $phone_customer,
                    $operator_customer,
                    $detail_via_customer,
                    $number_customer,
                    $denomiation_via_customer,
                    $denomination_area_customer,
                    $ubigeo_customer,
                    $department_customer,
                    $province_customer,
                    $district_customer,
                ]);


                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $name_customer,
                'Cliente',
                'ki-pencil',
                2,
            ]);

            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_cliente')) {
                return redirect()->route('customer.index')->with('Success', 'cliente natural editado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'cliente natural editado correctamente.');
            }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('customer.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('customer.index')
                ->with('Error', 'Ocurrió un error al editar el cliente natural: ' . $e->getMessage());
        }
    }

    public function update_legal(Request $request, string $id)
    {
        try {
                $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
                $customer = $customers[0];
                $id_actor_customer = $customer->id_actor;


                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'customer_status' => 'required|boolean',
                    'reason_social' => 'nullable|string|min:3|max:24',
                    'trade_name' => 'required|string|max:30|unique:personas_juridicas,nombre_comercial,' . $id_actor_customer . ',id_actor',
                    'website' => 'nullable|string|max:60',
                    'type_document' => 'nullable',
                    'number_document' => 'nullable|string|max:30|unique:actores,numero_documento,' . $id_actor_customer . ',id_actor',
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


                ],);
                $id_actor = session('id_actor');
                $imagen_customer = $request->file('avatar');
                $status_customer = (int) $request->input('customer_status');
                $reason_social_customer = $request->input('reason_social');
                $trade_name_customer = $request->input('trade_name');
                $website_customer = $request->input('website');
                $type_document_customer = $request->input('type_document');
                $number_document_customer = $request->input('number_document');
                $email_customer = $request->input('email');
                $phone_customer = $request->input('phone');
                $operator_customer = $request->input('operator');
                $detail_via_customer = $request->input('detail_via');
                $number_customer = $request->input('number');
                $denomiation_via_customer = $request->input('denomination_via');
                $denomination_area_customer = $request->input('denomination_area');
                $ubigeo_customer = $request->input('ubigeo');
                $department_customer = $request->input('department');
                $province_customer = $request->input('province');
                $district_customer = $request->input('district');

                $imagen_cliente = $customer->peju_imagen;

                $removeImage = $request->input('avatar_remove');
                // Si el usuario marcó para eliminar la imagen existente
                if ($removeImage && $imagen_cliente) {
                    if (Storage::disk('public')->exists($imagen_cliente)) {
                        Storage::disk('public')->delete($imagen_cliente);
                    }
                    $imagen_cliente = null; // ya no guardamos nada
                }
                if ($imagen_customer) {
                    if ($imagen_cliente && Storage::disk('public')->exists($imagen_cliente)) {
                        Storage::disk('public')->delete($imagen_cliente);
                    }
                    $imagen_customer = $imagen_customer->store('media/customers', 'public');
                }
                else {
                    $imagen_customer = $imagen_cliente; // conservar si no hay cambios
                }

                // Llamar al SP para insertar el cliente
                DB::insert('CALL sp_update_cliente_legal(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $id,
                    $imagen_customer,
                    $reason_social_customer,
                    $trade_name_customer,
                    $website_customer,
                    $email_customer,
                    0,
                    $status_customer,
                    $type_document_customer,
                    $number_document_customer,
                    $phone_customer,
                    $operator_customer,
                    $detail_via_customer,
                    $number_customer,
                    $denomiation_via_customer,
                    $denomination_area_customer,
                    $ubigeo_customer,
                    $department_customer,
                    $province_customer,
                    $district_customer,
                ]);
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $trade_name_customer,
                'Cliente',
                'ki-pencil',
                2,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_cliente')) {
                return redirect()->route('customer.index')->with('Success', 'cliente legal editado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'cliente legal editado correctamente.');
            }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('customer.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('customer.index')
                ->with('Error', 'Ocurrió un error al editar el cliente legal: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
            $customer = $customers[0];
            $tipo_customer = $customer->tipo_cliente;
            $cliente_nombre_comercial = $customer->nombre_comercial;
            $cliente_nombre = $customer->nombre;
            $id_actor = session('id_actor');
            if ($tipo_customer == 1){
                $imagen_customer = $customer->pena_imagen;
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Eliminacion de ' . $cliente_nombre,
                    'Cliente',
                    'ki-trash',
                    5,
                ]);
            }
            else {
                $imagen_customer = $customer->peju_imagen;
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Eliminacion de ' . $cliente_nombre_comercial,
                    'Cliente',
                    'ki-trash',
                    5,
                ]);
            }
            if ($imagen_customer) {
                if (Storage::disk('public')->exists($imagen_customer)) {
                    Storage::disk('public')->delete($imagen_customer);
                }
            }
            DB::delete('CALL sp_delete_cliente(?)', [$id]);
            return redirect()->route('customer.index')->with('Success', 'cliente eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('customer.index')
                    ->with('Error', 'No se puede eliminar el cliente porque está relacionada con otras tablas');
            }
            return redirect()->route('customer.index')
                ->with('Error', 'Ocurrió un error al eliminar el cliente: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('customer.index')
                ->with('Error', 'Ocurrió un error al eliminar el cliente: ' . $e->getMessage());
        }
    }
    
    public function status(Request $request, string $id)
    {
        try {
            $customers = DB::select('CALL sp_show_cliente(?)', [$id]);
            $customer = $customers[0];
            $tipo_customer = $customer->tipo_cliente;
            $cliente_nombre_comercial = $customer->nombre_comercial;
            $cliente_nombre = $customer->nombre;
            $id_actor = session('id_actor');
            if ($tipo_customer == 1){
                $imagen_customer = $customer->pena_imagen;
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Edicion de ' . $cliente_nombre,
                    'Cliente',
                    'ki-pencil',
                    2,
                ]);
            }
            else {
                $imagen_customer = $customer->peju_imagen;
                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Edicion de ' . $cliente_nombre_comercial,
                    'Cliente',
                    'ki-pencil',
                    2,
                ]);
            }
            DB::update('CALL sp_status_cliente(?)', [$id]);
            return redirect()->route('customer.index')->with('Success', 'cliente actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('customer.index')->with('Error', 'Ocurrió un error al actualizar el cliente: ' . $e->getMessage());
        }
    }
}