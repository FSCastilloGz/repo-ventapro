<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        try {
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $profiles = DB::select('CALL sp_show_profile(?)', [$id_actor]);
                    $settings = DB::select('CALL sp_view_empresa(?)', [1]);
        $setting = $settings[0];
        $empresa = $setting->nombre_empresa;
            if (empty($profiles)) {
                return redirect()->route('dashboard.index')->with('Error', 'perfil no encontrado.');
            }
            $profile = $profiles[0];
            $estado = $profile->estado;
            $numero_documento = $profile->numero_documento;
            $nombre_documento = $profile->nombre_documento;
            $pena_imagen = $profile->pena_imagen;
            $nombre = $profile->nombre;
            $apellido_paterno = $profile->apellido_paterno;
            $apellido_materno = $profile->apellido_materno;
            $denominacion_sexo = $profile->denominacion_sexo;
            $fecha_nacimiento = $profile->fecha_nacimiento;
            $pena_correo_electronico = $profile->pena_correo_electronico;
            $cargo = $profile->cargo;
            $detalle_via = $profile->detalle_via;
            $numero = $profile->numero;
            $denominacion_via = $profile->denominacion_via;
            $denominacion_zona = $profile->denominacion_zona;
            $ubigeo = $profile->ubigeo;
            $departamento = $profile->departamento;
            $provincia = $profile->provincia;
            $distrito = $profile->distrito;
            $numero_telefono = $profile->numero_telefono;
            $operador = $profile->operador;

            return view('profile.profile', compact( 
            'estado', 
            'empresa',
            'numero_documento', 
            'nombre_documento', 
            'pena_imagen', 
            'nombre', 
            'apellido_paterno', 
            'apellido_materno', 
            'denominacion_sexo', 
            'fecha_nacimiento', 
            'pena_correo_electronico', 
            'detalle_via', 
            'numero',
            'denominacion_via', 
            'denominacion_zona', 
            'ubigeo',
            'departamento', 
            'provincia', 
            'distrito', 
            'numero_telefono', 
            'operador', 
            'cargo',
            ));
        } catch (\Exception $e) {
            return redirect()->route('dashboard.index')->with('Error', 'Error al obtener el perfil: ' . $e->getMessage());
        }    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function setting()
    {

        try {
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $profiles = DB::select('CALL sp_show_profile(?)', [$id_actor]);
            if (empty($profiles)) {
                return redirect()->route('dashboard.index')->with('Error', 'perfil no encontrado.');
            }
            $profile = $profiles[0];
            $id = $profile->id;
            $estado = $profile->estado;
            $numero_documento = $profile->numero_documento;
            $id_tipo_documento = $profile->id_tipo_documento;
            $nombre_documento = $profile->nombre_documento;
            $pena_imagen = $profile->pena_imagen;
            $nombre = $profile->nombre;
            $apellido_paterno = $profile->apellido_paterno;
            $apellido_materno = $profile->apellido_materno;
            $id_sexo = $profile->id_sexo;
            $denominacion_sexo = $profile->denominacion_sexo;
            $fecha_nacimiento = $profile->fecha_nacimiento;
            $pena_correo_electronico = $profile->pena_correo_electronico;
            $cargo = $profile->cargo;
            $detalle_via = $profile->detalle_via;
            $numero = $profile->numero;
            $id_tipo_via = $profile->id_tipo_via;
            $denominacion_via = $profile->denominacion_via;
            $id_tipo_zona = $profile->id_tipo_zona;
            $denominacion_zona = $profile->denominacion_zona;
            $ubigeo = $profile->ubigeo;
            $departamento = $profile->departamento;
            $provincia = $profile->provincia;
            $distrito = $profile->distrito;
            $numero_telefono = $profile->numero_telefono;
            $operador = $profile->operador;

            $sexs = DB::select('CALL sp_view_sexo()');
            $types_documents = DB::select('CALL sp_view_tipo_documento()');
            $types_vias = DB::select('CALL sp_view_tipo_via()');
            $types_zonas = DB::select('CALL sp_view_tipo_zona()');

            return view('profile.setting_profile', compact( 
            'id',
            'estado', 
            'numero_documento', 
            'id_tipo_documento',
            'nombre_documento', 
            'pena_imagen', 
            'nombre', 
            'apellido_paterno', 
            'apellido_materno',
            'id_sexo', 
            'denominacion_sexo', 
            'fecha_nacimiento', 
            'pena_correo_electronico', 
            'detalle_via', 
            'numero',
            'denominacion_via', 
            'denominacion_zona', 
            'ubigeo',
            'departamento', 
            'provincia', 
            'distrito', 
            'numero_telefono', 
            'operador', 
            'cargo',
            'sexs',
            'types_documents',
            'id_tipo_via',
            'id_tipo_zona',
            'types_vias',
            'types_zonas'
            ));

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $nombre,
                'Perfil',
                'ki-pencil',
                2,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('profile.index')->with('Error', 'Error al obtener el perfil: ' . $e->getMessage());
        }    
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        //
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

                if (session('id_actor') == 3) {
                    $properties = DB::select('CALL sp_show_propietario(?)', [$id]);
                    $propertie = $properties[0];
                    $id_actor_employee = $propertie->id_actor;
                    $imagen_empleado = $propertie->pena_imagen;
            
                }
                else {
                    $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
                    $employee = $employees[0];
                    $id_actor_employee = $employee->id_actor;
                    $imagen_empleado = $employee->pena_imagen;

                }




                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'name' => 'required|string|min:3|max:24',
                    'lastname_patern' => 'nullable|string|max:30',
                    'lastname_matern' => 'nullable|string|max:30',
                    'type_document' => 'nullable',
                    'number_document' => 'nullable|string|max:30|unique:actores,numero_documento,' . $id_actor_employee . ',id_actor',
                    'cargo' => 'required|string|max:100',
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

                $imagen_employee = $request->file('avatar');
                $status_employee = 1;
                $name_employee = $request->input('name');
                $last_name_patern_employee = $request->input('lastname_patern');
                $last_name_matern_employee = $request->input('lastname_matern');
                $type_document_employee = $request->input('type_document');
                $number_document_employee = $request->input('number_document');
                $cargo_employee = $request->input('cargo');
                $email_employee = $request->input('email');
                $sex_employee = $request->input('sex');
                $date_birthday_raw = $request->input('date_birthday');
                $date_birthday_employee = null;
                if (!empty($date_birthday_raw)) {
                    $date_birthday_employee = Carbon::createFromFormat('d/m/Y', $date_birthday_raw)->format('Y-m-d');
                }
                $phone_employee = $request->input('phone');
                $operator_employee = $request->input('operator');
                $detail_via_employee = $request->input('detail_via');
                $number_employee = $request->input('number');
                $denomiation_via_employee = $request->input('denomination_via');
                $denomination_area_employee = $request->input('denomination_area');
                $ubigeo_employee = $request->input('ubigeo');
                $department_employee = $request->input('department');
                $province_employee = $request->input('province');
                $district_employee = $request->input('district');


                $removeImage = $request->input('avatar_remove');
                // Si el usuario marcó para eliminar la imagen existente
                if ($removeImage && $imagen_empleado) {
                    if (Storage::disk('public')->exists($imagen_empleado)) {
                        Storage::disk('public')->delete($imagen_empleado);
                    }
                    $imagen_employee = null; // ya no guardamos nada
                }
                elseif ($imagen_employee) {
                    if ($imagen_empleado && Storage::disk('public')->exists($imagen_empleado)) {
                        Storage::disk('public')->delete($imagen_empleado);
                    }
                    $imagen_employee = $imagen_employee->store('media/employees', 'public');
                }
                else {
                    $imagen_employee = $imagen_empleado; // conservar si no hay cambios
                }

                if(session('id_actor') == 3){
                                        // Llamar al SP para insertar el empleado
                        DB::insert('CALL sp_update_propietario(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            1,
                            $imagen_employee,
                            $name_employee,
                            $last_name_patern_employee,
                            $last_name_matern_employee,
                            $sex_employee,
                            $date_birthday_employee,
                            $email_employee,
                            $status_employee,
                            $cargo_employee,
                            $type_document_employee,
                            $number_document_employee,
                            $phone_employee,
                            $operator_employee,
                            $detail_via_employee,
                            $number_employee,
                            $denomiation_via_employee,
                            $denomination_area_employee,
                            $ubigeo_employee,
                            $department_employee,
                            $province_employee,
                            $district_employee,
                        ]);
                
                }
                else{
                        // Llamar al SP para insertar el empleado
                        DB::insert('CALL sp_update_empleado(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $id,
                            $imagen_employee,
                            $name_employee,
                            $last_name_patern_employee,
                            $last_name_matern_employee,
                            $sex_employee,
                            $date_birthday_employee,
                            $email_employee,
                            $status_employee,
                            $cargo_employee,
                            $type_document_employee,
                            $number_document_employee,
                            $phone_employee,
                            $operator_employee,
                            $detail_via_employee,
                            $number_employee,
                            $denomiation_via_employee,
                            $denomination_area_employee,
                            $ubigeo_employee,
                            $department_employee,
                            $province_employee,
                            $district_employee,
                        ]);
                }





                return redirect()->route('profile.setting')->with('Success', 'Actualizado correctamente. Vuelva a iniciar sesión para ver los cambios reflejados en su perfil.');
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('profile.setting')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('profile.setting')
                ->with('Error', 'Ocurrió un error al editar: ' . $e->getMessage());
        }
    }

    public function updateuser(Request $request, string $id){
        $users = DB::select('CALL sp_show_usuario(?)', [$id]);
        $user = $users[0];
        $usuario_user = $user->usuario;
        $contrasena = $user->contrasena;

        $inputPassword = $request->input('confirmemailpassword'); // contraseña ingresada por el usuario

        if (Hash::check($inputPassword, $contrasena)) {
                        // Llamar al SP para insertar la categoría
            DB::insert('CALL sp_update_name_user(?, ?)', [
                $id,
                $usuario_user,
            ]);

            return redirect()->route('profile.setting')->with('Success', 'Nombre de usuario actualizado correctamente. Cierre sesión e inicie con el nuevo usuario.');
        } else {
            return redirect()->route('profile.setting')->with('Error', 'Ocurrió un error al editar: Contraseña incorrecta');
        }



    }

    public function updatepassword(Request $request, string $id){
        $users = DB::select('CALL sp_show_usuario(?)', [$id]);
        $user = $users[0];
        $usuario_user = $user->usuario;
        $contrasena = $user->contrasena;

        $inputPassword = $request->input('confirmpassword'); // contraseña ingresada por el usuario
        $currentpassword = $request->input('currentpassword'); // contraseña ingresada por el usuario

        if (Hash::check($inputPassword, $contrasena)) {
            $passwordHash =Hash::make($currentpassword);
            DB::insert('CALL sp_update_name_password(?, ?)', [
                $id,
                $passwordHash,
            ]);

            return redirect()->route('profile.setting')->with('Success', 'Contraseña de usuario actualizado correctamente. Cierre sesión e inicie con la nueva contraseña.');
        } else {
            return redirect()->route('profile.setting')->with('Error', 'Ocurrió un error al editar: Contraseña incorrectas');
        }



    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
