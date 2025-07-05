<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchaseorders = DB::select('CALL sp_view_orden_compra()');
        return view('purchase_order.purchase_order', compact('purchaseorders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $providers = DB::select('CALL sp_proveedor_compra()');
        $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
        $products = DB::select('CALL sp_producto_compra()');
        return view('purchase_order.create_purchase_order', compact('providers', 'paymentmethods', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // try {
        //     // // Validar la solicitud
        //     // $request->validate([
        //     //     'provider' => 'required|exists:proveedores,id_proveedor',
        //     //     'payment_method' => 'required|exists:tipo_comprobantes,id_tipo_comprobante',
        //     //     'purchase_order_number' => 'required|string|max:20|unique:ordenes_compra,numero_orden_compra',
        //     //     'date_purchase_order' => 'required|date',
        //     //     'notes' => 'nullable|string|max:255',
        //     //     'products' => 'required|array|min:1',
        //     //     'products.*.id' => 'required|exists:productos,id_producto',
        //     //     'products.*.quantity' => 'required|numeric|min:1',
        //     //     'products.*.price' => 'required|numeric|min:0',
        //     // ]);

        //     // // Procesar los datos de la orden de compra
        //     // $providerId = $request->input('provider');
        //     // $paymentMethodId = $request->input('payment_method');
        //     // $purchaseOrderNumber = $request->input('purchase_order_number');
        //     // $datePurchaseOrder = Carbon::parse($request->input('date_purchase_order'))->format('Y-m-d');
        //     // $notes = $request->input('notes', '');
        //     // $products = $request->input('products');


        //     // // Llamar al SP para insertar la orden de compra
        //     // DB::insert('CALL sp_insert_orden_compra(?, ?, ?, ?, ?)', [
        //     //     $providerId,
        //     //     $paymentMethodId,
        //     //     $purchaseOrderNumber,
        //     //     $datePurchaseOrder,
        //     //     $notes,
        //     // ]);

        //     // // Obtener el ID de la última orden de compra insertada
        //     // $lastPurchaseOrderId = DB::getPdo()->lastInsertId();

        //     // // Insertar los productos asociados a la orden de compra
        //     // foreach ($products as $product) {
        //     //     DB::insert('CALL sp_insert_producto_orden_compra(?, ?, ?, ?)', [
        //     //         $lastPurchaseOrderId,
        //     //         $product['id'],
        //     //         $product['quantity'],
        //     //         $product['price'],
        //     //     ]);
        //     // }

        //     return redirect()->route('purchase.index')->with('Success', 'Orden de compra creada correctamente.');
        // } catch (\Illuminate\Validation\ValidationException $e) {
        //     return redirect()->back()->withErrors($e->validator)->withInput();
        // } catch (\Exception $e) {
        //     return redirect()->back()->with('Error', 'Ocurrió un error al crear la orden de compra: ' . $e->getMessage());
        // }
            $products = $request->input('products');

                    echo "<pre>";
            print_r("Datos de la orden de compra procesados:");
            print_r($products);
            echo "</pre>";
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
            $status_employee = (int) $request->input('employee_status');
            $name_employee = $request->input('name');
            $last_name_patern_employee = $request->input('lastname_patern');
            $last_name_matern_employee = $request->input('lastname_matern');
            $type_document_employee = $request->input('type_document');
            $number_document_employee = $request->input('number_document');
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

                       
            if ($imagen_employee) {
                // Validar la imagen
                $request->validate([
                    'avatar' => 'image|mimes:jpg,jpeg,png|max:2048',
                ]);

                if ($imagen_empleado) {
                    if (Storage::disk('public')->exists($imagen_empleado)) {
                        Storage::disk('public')->delete($imagen_empleado);
                    }
                }
                // Guardar la nueva imagen
                $imagen_employee = $imagen_employee->store('media/employees', 'public');

            }else{
                if ($imagen_empleado) {
                    if (Storage::disk('public')->exists($imagen_empleado)) {
                        Storage::disk('public')->delete($imagen_empleado);
                    }
                }
            }



            // Llamar al SP para insertar el empleado
            DB::insert('CALL sp_update_empleado(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $imagen_employee,
                $name_employee,
                $last_name_patern_employee,
                $last_name_matern_employee,
                $sex_employee,
                $date_birthday_employee,
                $email_employee,
                $status_employee,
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




            return redirect()->route('employee.index')->with('Success', 'empleado editado correctamente.');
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
            $employees = DB::select('CALL sp_show_empleado(?)', [$id]);
            $employee = $employees[0];
            $imagen_employee = $employee->pena_imagen;
            
            if ($imagen_employee) {
                if (Storage::disk('public')->exists($imagen_employee)) {
                    Storage::disk('public')->delete($imagen_employee);
                }
            }
            DB::delete('CALL sp_delete_empleado(?)', [$id]);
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
              // Llamar al SP para habilitar o deshabilitar la categoría
            DB::update('CALL sp_status_empleado(?)', [$id]);

            return redirect()->route('employee.index')->with('Success', 'empleado actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('employee.index')->with('Error', 'Ocurrió un error al actualizar el empleado: ' . $e->getMessage());
        }
    }
}
