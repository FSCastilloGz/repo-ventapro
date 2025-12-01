<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id_actor = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_actor]);
        $user = $users[0];
        $user_id_empleado = $user->id_empleado;
        if($id_actor == 3) {
            $employees = DB::select('CALL sp_view_admin_empleado()');
        }
        else{
            $employees = DB::select('CALL sp_view_empleado(?)', [$user_id_empleado]);
        }
        return view('employee.employee', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sexs = DB::select('CALL sp_view_sexo()');
        $types_documents = DB::select('CALL sp_view_tipo_documento()');
        $types_vias = DB::select('CALL sp_view_tipo_via()');
        $types_zonas = DB::select('CALL sp_view_tipo_zona()');

        return view('employee.create_employee', compact('sexs', 'types_documents', 'types_vias', 'types_zonas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'employee_status' => 'required|boolean',
                'name' => 'required|string|min:3|max:24',
                'lastname_patern' => 'nullable|string|max:30',
                'lastname_matern' => 'nullable|string|max:30',
                'type_document' => 'nullable',
                'number_document' => 'nullable|string|max:30|unique:actores,numero_documento',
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

            ],);
            $id_actor = session('id_actor');

            $imagen_employee = $request->file('avatar');
            $status_employee = (int) $request->input('employee_status');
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

            // Validar la imagen
            if ($imagen_employee) {
                // Guardar la imagen en el storage
                $imagen_employee = $imagen_employee->store('media/employees', 'public');
            }

            // Llamar al SP para insertar el empleado
            DB::insert('CALL sp_insert_empleado(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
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
                0
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $name_employee,
                'Empleado',
                'ki-add-item',
                3,
            ]);

                        $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_empleado')) {
            return redirect()->route('employee.index')->with('Success', 'Empleado creado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Empleado creado correctamente.');
            }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('employee.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('employee.index')
                ->with('Error', 'Ocurrió un error al crear el empleado : ' . $e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
            if (empty($employees)) {
                return redirect()->route('employee.index')->with('Error', 'empleado no encontrado.');
            }
            $employee = $employees[0];
            $empleado_estado = $employee->estado;
            $empleado_numero_documento = $employee->numero_documento;
            $empleado_nombre_documento = $employee->nombre_documento;
            $empleado_pena_imagen = $employee->pena_imagen;
            $empleado_nombre = $employee->nombre;
            $empleado_apellido_paterno = $employee->apellido_paterno;
            $empleado_apellido_materno = $employee->apellido_materno;
            $empleado_denominacion_sexo = $employee->denominacion_sexo;
            $empleado_fecha_nacimiento = $employee->fecha_nacimiento;
            $empleado_pena_correo_electronico = $employee->pena_correo_electronico;
            $empleado_cargo = $employee->cargo;
            $empleado_detalle_via = $employee->detalle_via;
            $empleado_numero = $employee->numero;
            $empleado_denominacion_via = $employee->denominacion_via;
            $empleado_denominacion_zona = $employee->denominacion_zona;
            $empleado_ubigeo = $employee->ubigeo;
            $empleado_departamento = $employee->departamento;
            $empleado_provincia = $employee->provincia;
            $empleado_distrito = $employee->distrito;
            $empleado_numero_telefono = $employee->numero_telefono;
            $empleado_operador = $employee->operador;

            return view('employee.show_employee', compact( 
            'empleado_estado', 
            'empleado_numero_documento', 
            'empleado_nombre_documento', 
            'empleado_pena_imagen', 
            'empleado_nombre', 
            'empleado_apellido_paterno', 
            'empleado_apellido_materno', 
            'empleado_denominacion_sexo', 
            'empleado_fecha_nacimiento', 
            'empleado_pena_correo_electronico', 
            'empleado_detalle_via', 
            'empleado_numero',
            'empleado_denominacion_via', 
            'empleado_denominacion_zona', 
            'empleado_ubigeo',
            'empleado_departamento', 
            'empleado_provincia', 
            'empleado_distrito', 
            'empleado_numero_telefono', 
            'empleado_operador', 
            'empleado_cargo',
            ));
        } catch (\Exception $e) {
            return redirect()->route('employee.index')->with('Error', 'Error al obtener el empleado: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
            if (empty($employees)) {
                return redirect()->route('employee.index')->with('Error', 'empleado no encontrado.');
            }

            $employee = $employees[0];
            $empleado_estado = $employee->estado;
            $empleado_numero_documento = $employee->numero_documento;

            $empleado_id_nombre_documento = $employee->id_tipo_documento;
            $empleado_nombre_documento = $employee->nombre_documento;
            $empleado_pena_imagen = $employee->pena_imagen;
            $empleado_nombre = $employee->nombre;
            $empleado_apellido_paterno = $employee->apellido_paterno;
            $empleado_apellido_materno = $employee->apellido_materno;

            $empleado_id_denominacion_sexo = $employee->id_sexo;
            $empleado_denominacion_sexo = $employee->denominacion_sexo;

            $empleado_fecha_nacimiento = Carbon::parse($employee->fecha_nacimiento)->format('d/m/Y');           
            $empleado_pena_correo_electronico = $employee->pena_correo_electronico;
            $empleado_detalle_via = $employee->detalle_via;
            $empleado_numero = $employee->numero;
            $empleado_cargo = $employee->cargo;

            $empleado_id_denominacion_via = $employee->id_tipo_via;
            $empleado_denominacion_via = $employee->denominacion_via;

            $empleado_id_denominacion_zona = $employee->id_tipo_zona;
            $empleado_denominacion_zona = $employee->denominacion_zona;
            $empleado_ubigeo = $employee->ubigeo;
            $empleado_departamento = $employee->departamento;
            $empleado_provincia = $employee->provincia;
            $empleado_distrito = $employee->distrito;
            $empleado_numero_telefono = $employee->numero_telefono;
            $empleado_operador = $employee->operador;

            $types_documents = DB::select('CALL sp_exception_tipo_documento(?)', [$empleado_id_nombre_documento]);
            $types_vias = DB::select('CALL sp_exception_tipo_via(?)', [$empleado_id_denominacion_via]);
            $types_zonas = DB::select('CALL sp_exception_tipo_zona(?)', [$empleado_id_denominacion_zona]);
            $sexs = DB::select('CALL sp_exception_sexo(?)', [$empleado_id_denominacion_sexo]);
            
            return view('employee.edit_employee', compact(
                'id', 
                'empleado_estado', 
                'empleado_numero_documento',
                'empleado_id_nombre_documento', 
                'empleado_nombre_documento', 
                'empleado_pena_imagen', 
                'empleado_nombre', 
                'empleado_apellido_paterno', 
                'empleado_apellido_materno',
                'empleado_id_denominacion_sexo', 
                'empleado_denominacion_sexo', 
                'empleado_fecha_nacimiento', 
                'empleado_pena_correo_electronico', 
                'empleado_detalle_via', 
                'empleado_numero',
                'empleado_id_denominacion_via',
                'empleado_denominacion_via',
                'empleado_id_denominacion_zona', 
                'empleado_denominacion_zona', 
                'empleado_ubigeo',
                'empleado_departamento', 
                'empleado_provincia', 
                'empleado_distrito', 
                'empleado_numero_telefono', 
                'empleado_operador',
                'types_documents', 
                'types_vias', 
                'types_zonas', 
                'sexs', 
                'empleado_cargo',

            ));



        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error inesperado: ' . $e->getMessage());
        }

    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
                $id_actor = session('id_actor');

                $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
                $employee = $employees[0];
                $id_actor_employee = $employee->id_actor;

                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'employee_status' => 'required|boolean',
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

                ],);

                $imagen_employee = $request->file('avatar');
                $status_employee = (int) $request->input('employee_status');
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

                $imagen_empleado = $employee->pena_imagen;

                $removeImage = $request->input('avatar_remove');
                // Si el usuario marcó para eliminar la imagen existente
                if ($removeImage && $imagen_empleado) {
                    if (Storage::disk('public')->exists($imagen_empleado)) {
                        Storage::disk('public')->delete($imagen_empleado);
                    }
                    $imagen_empleado = null; // ya no guardamos nada
                }
                if ($imagen_employee) {
                    if ($imagen_empleado && Storage::disk('public')->exists($imagen_empleado)) {
                        Storage::disk('public')->delete($imagen_empleado);
                    }
                    $imagen_employee = $imagen_employee->store('media/employees', 'public');
                }
                else {
                    $imagen_employee = $imagen_empleado; // conservar si no hay cambios
                }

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

                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                    $id_actor,
                    'Edicion de ' . $name_employee,
                    'Empleado',
                    'ki-pencil',
                    2,
                ]);
                $usuario = Session::get('usu');

                if ($usuario && $usuario->hasPermiso('ver_empleado')) {
                return redirect()->route('employee.index')->with('Success', 'Empleado editado correctamente.');
                }
                else {
                    return redirect()->route('dashboard.index')->with('Success', 'Empleado editado correctamente.');
                }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('employee.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('employee.index')
                ->with('Error', 'Ocurrió un error al editar el empleado: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $id_actor = session('id_actor');

            $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
            $employee = $employees[0];
            $imagen_employee = $employee->pena_imagen;
            $empleado_nombre = $employee->nombre;

            if ($imagen_employee) {
                if (Storage::disk('public')->exists($imagen_employee)) {
                    Storage::disk('public')->delete($imagen_employee);
                }
            }
            DB::delete('CALL sp_delete_empleado(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Eliminacion de ' . $empleado_nombre,
                'Empleado',
                'ki-destroy',
                5,
            ]);

            return redirect()->route('employee.index')->with('Success', 'empleado eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('employee.index')
                    ->with('Error', 'No se puede eliminar el empleado porque está relacionada con otras tablas');
            }
            return redirect()->route('employee.index')
                ->with('Error', 'Ocurrió un error al eliminar el empleado: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('employee.index')
                ->with('Error', 'Ocurrió un error al eliminar el empleado: ' . $e->getMessage());
        }
    }
    
    public function status(Request $request, string $id)
    {
        try {
            $id_actor = session('id_actor');
            $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
            if (empty($employees)) {
                return redirect()->route('employee.index')->with('Error', 'empleado no encontrado.');
            }
            $employee = $employees[0];
            $empleado_nombre = $employee->nombre;
            DB::update('CALL sp_status_empleado(?)', [$id]);
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $empleado_nombre,
                'Empleado',
                'ki-pencil',
                2,
            ]);
            return redirect()->route('employee.index')->with('Success', 'empleado actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('employee.index')->with('Error', 'Ocurrió un error al actualizar el empleado: ' . $e->getMessage());
        }
    }
}
