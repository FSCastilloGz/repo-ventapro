<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = DB::select('CALL sp_view_venta()');
        return view('sale.sale', compact('sales'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = DB::select('CALL sp_cliente_venta()');
        $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
        $products = DB::select('CALL sp_producto_venta()');
        $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');
        return view('sale.create_sale', compact('customers', 'paymentmethods', 'products', 'typepayments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'customer' => 'required',
                'payment_method' => 'required',
                'type_payment' => 'required',
                'serie' => 'nullable|string|max:10',
                'numero' => 'nullable|integer',
                'date' => 'required',
                'notes' => 'nullable|string|max:256',
                'igv_amount_input' => 'required|numeric|min:0',
                'igv_porcentage' => 'required|numeric|min:0|max:100',
                'perception_amount' => 'nullable|numeric|min:0',
                'grand_total' => 'required|numeric|min:0',
                'products' => 'required|array|min:1',
                'products.*.id' => 'required',
                'products.*.quantity' => 'required|numeric|min:1',
                'products.*.price' => 'required|numeric|min:0',
                'products.*.subtotal' => 'required|numeric|min:0',
            ]);

            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            // Procesar los datos de venta
            $CustomerId = $request->input('customer');
            $paymentMethodId = $request->input('payment_method');
            $type_paymentId = $request->input('type_payment');
            $serie = $request->input('serie');
            $numero = $request->input('numero');
            $date = Carbon::createFromFormat('d/m/Y', $request->input('date'))->format('Y-m-d');
            $igv_amount = $request->input('igv_amount_input');
            $perception_amount = $request->input('perception_amount');
            $igv_checkbox = (int) $request->input('igv_checkbox');
            $igv_porcentage = $request->input('igv_porcentage');
            $grand_total = $request->input('grand_total');
            $notes = $request->input('notes');
            $products = $request->input('products');
            $file_comprobante = $request->file('file_comprobante');

            if ($file_comprobante) {
                // Guardar la imagen en el storage
                $file_comprobante = $file_comprobante->store('media/sales', 'public');
            }

                                   // Validar la imagen

            // Llamar al SP para insertar venta
            $results = DB::select('CALL sp_insert_venta(?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)', [
                $date,
                $grand_total,
                $igv_amount,
                $perception_amount,
                $igv_checkbox,
                $igv_porcentage,
                $type_paymentId,
                $CustomerId,
                $notes,
                $numero,
                $serie,
                $id_actor,
                $paymentMethodId,
                $file_comprobante,
                1,
                0,
                1
            ]);

           $lastVentaId = $results[0]->last_venta_id;
            $fecha = date('Y-m-d');


            // Insertar los productos asociados de venta
            foreach ($products as $product) {
                DB::insert('CALL sp_insert_producto_venta(?, ?, ?, ?, ?)', [
                    $lastVentaId,
                    $product['id'],
                    $product['quantity'],
                    $product['price'],
                    $product['subtotal'],
                ]);

                    $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                    $producto = $productos[0];
                    $producto_estante = $producto->stock_estante;
                    $producto_almacen = $producto->stock_almacen;
                    $total_stock =  $producto_estante - $product['quantity'];
                    $subtotal = $product['quantity'] * $product['price'];

                    DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                        $product['id'],
                        'Venta',
                        $fecha,
                        'Venta de producto',
                        null,
                        $product['quantity'],
                        $total_stock,
                        $product['price'],
                        $subtotal,
                        $paymentMethodId,
                        $id_actor,
                        $lastVentaId,
                        null,
                    ]);
            }

            return redirect()->route('sale.index')->with('Success', 'Venta creada correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error al crear la venta: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $sales = DB::select('CALL sp_show_venta(?)', [$id]);
            if (empty($sales)) {
                return redirect()->route('sale.index')->with('Error', 'Venta no encontrada.');
            }
            $sale = $sales[0];
            $sale_fecha = $sale->fecha;
            $fechaFormateada = Carbon::parse($sale_fecha)->format('d-m-Y');

            $sale_monto_total = $sale->monto_total;
            $sale_monto_igv = $sale->monto_igv;
            $sale_monto_percepcion = $sale->monto_percepcion;
            $sale_estado_igv = $sale->estado_igv;

            $sale_porcentaje_igv = $sale->porcentaje_igv;
            $sale_id_tipo_medio_pago = $sale->id_tipo_medio_pago;
            $sale_id_cliente = $sale->id_cliente;
            $sale_observaciones = $sale->observaciones;
            $sale_numero_comprobante = $sale->numero_comprobante;
            $sale_serie = $sale->serie;
            $sale_id_usuario = $sale->id_usuario;
            $sale_id_tipo_comprobante = $sale->id_tipo_comprobante;
            $sale_archivo = $sale->archivo;

            $customers = DB::select('CALL sp_show_cliente_venta(?)', [$sale_id_cliente]);
            $customer = $customers[0];
            $customer_nombre = $customer->nombre_visible;
            $customer_imagen = $customer->imagen_visible;
            
            $type_vouchers = DB::select('CALL sp_show_tipo_comprobante(?)', [$sale_id_tipo_comprobante]);
            $type_voucher = $type_vouchers[0];
            $type_voucher_nombre = $type_voucher->nombre_comprobante;

            $type_payments = DB::select('CALL sp_show_tipo_medio_pago(?)', [$sale_id_tipo_medio_pago]);
            $type_payment = $type_payments[0];
            $type_payment_nombre = $type_payment->nombre_medio;

            $productos = DB::select('CALL sp_show_producto_venta(?)', [$id]);
            $products = DB::select('CALL sp_producto_venta()');


            return view('sale.show_sale', compact( 
            'fechaFormateada', 
            'sale_monto_total', 
            'sale_monto_igv', 
            'sale_monto_percepcion', 
            'sale_estado_igv', 
            'sale_porcentaje_igv', 
            'sale_id_tipo_medio_pago', 
            'sale_id_cliente', 
            'sale_observaciones', 
            'sale_numero_comprobante', 
            'sale_serie', 
            'sale_id_usuario', 
            'sale_id_tipo_comprobante', 
            'sale_archivo',
            'customer_nombre', 
            'customer_imagen',
            'type_voucher_nombre',
            'type_payment_nombre',
            'products',
            'productos',
            
            ));
        } catch (\Exception $e) {
            return redirect()->route('sale.index')->with('Error', 'Error al obtener la venta: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $sales = DB::select('CALL sp_show_venta(?)', [$id]);
            if (empty($sales)) {
                return redirect()->route('sale.index')->with('Error', 'venta no encontrada.');
            }
            $sale = $sales[0];
            $sale_fecha = $sale->fecha;
            $fechaFormateada = Carbon::parse($sale_fecha)->format('d-m-Y');

            $sale_monto_total = $sale->monto_total;
            $sale_monto_igv = $sale->monto_igv;
            $sale_monto_percepcion = $sale->monto_percepcion;
            $sale_estado_igv = $sale->estado_igv;

            $sale_porcentaje_igv = $sale->porcentaje_igv;
            $sale_id_tipo_medio_pago = $sale->id_tipo_medio_pago;
            $sale_id_cliente = $sale->id_cliente;
            $sale_observaciones = $sale->observaciones;
            $sale_numero_comprobante = $sale->numero_comprobante;
            $sale_serie = $sale->serie;
            $sale_id_usuario = $sale->id_usuario;
            $sale_id_tipo_comprobante = $sale->id_tipo_comprobante;
            $sale_archivo = $sale->archivo;

            $customers = DB::select('CALL sp_show_cliente_venta(?)', [$sale_id_cliente]);
            $customer = $customers[0];
            $customer_id = $customer->id_cliente;
            $customer_nombre = $customer->nombre_visible;
            $customer_imagen = $customer->imagen_visible;

            $clientes = DB::select('CALL sp_cliente_venta()');
            $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
            $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');
            
            $type_vouchers = DB::select('CALL sp_show_tipo_comprobante(?)', [$sale_id_tipo_comprobante]);
            $type_voucher = $type_vouchers[0];
            $type_voucher_id = $type_voucher->id_tipo_comprobante;

            $type_payments = DB::select('CALL sp_show_tipo_medio_pago(?)', [$sale_id_tipo_medio_pago]);
            $type_payment = $type_payments[0];
            $type_payment_id = $type_payment->id_tipo_medio_pago;

            $products = DB::select('CALL sp_edit_producto_venta(?)', [$id]);


            return view('sale.edit_sale', compact( 
            'id',
            'fechaFormateada', 
            'sale_monto_total', 
            'sale_monto_igv', 
            'sale_monto_percepcion', 
            'sale_estado_igv', 
            'sale_porcentaje_igv', 
            'sale_id_tipo_medio_pago', 
            'sale_id_cliente', 
            'sale_observaciones', 
            'sale_numero_comprobante', 
            'sale_serie', 
            'sale_id_usuario', 
            'sale_id_tipo_comprobante', 
            'sale_archivo',
            'customer_id',
            'customer_nombre', 
            'customer_imagen',
            'type_voucher_id',
            'type_payment_id',
            'products',
            'clientes',
            'paymentmethods',
            'typepayments',
            
            ));
        } catch (\Exception $e) {
            return redirect()->route('sale.index')->with('Error', 'Error al obtener la venta: ' . $e->getMessage());
        }

    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    try {
        // Validar la solicitud
        $request->validate([
            'customer' => 'required',
            'payment_method' => 'required',
            'type_payment' => 'required',
            'serie' => 'nullable|string|max:10',
            'numero' => 'nullable|integer',
            'date' => 'required',
            'notes' => 'nullable|string|max:256',
            'igv_amount_input' => 'required|numeric|min:0',
            'igv_porcentage' => 'required|numeric|min:0|max:100',
            'perception_amount' => 'nullable|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.subtotal' => 'required|numeric|min:0',
        ]);

        $id_actor = session('id_actor');
        $customerId = $request->input('customer');
        $paymentMethodId = $request->input('payment_method');
        $type_paymentId = $request->input('type_payment');
        $serie = $request->input('serie');
        $numero = $request->input('numero');
        $date = Carbon::createFromFormat('d/m/Y', $request->input('date'))->format('Y-m-d');
        $igv_amount = $request->input('igv_amount_input');
        $perception_amount = $request->input('perception_amount');
        $igv_checkbox = (int) $request->input('igv_checkbox');
        $igv_porcentage = $request->input('igv_porcentage');
        $grand_total = $request->input('grand_total');
        $notes = $request->input('notes');
        $products = $request->input('products');
        $file_comprobante = $request->file('file_comprobante');
        $eliminarArchivo = $request->filled('eliminar_archivo');

            $sales = DB::select('CALL sp_show_venta(?)', [$id]);
            $sale = $sales[0];
            $archivo_sale = $sale->archivo;
                    // Si el usuario marcó para eliminar la imagen existente

        if ($eliminarArchivo) {
            if ($archivo_sale && Storage::disk('public')->exists($archivo_sale)) {
                Storage::disk('public')->delete($archivo_sale);
            }
            $file_comprobante = null;
        } elseif ($file_comprobante) {
            if ($archivo_sale && Storage::disk('public')->exists($archivo_sale)) {
                Storage::disk('public')->delete($archivo_sale);
            }
            $file_comprobante = $file_comprobante->store('media/sales', 'public');
        } else {
            $file_comprobante = $archivo_sale; // conservar si no hay cambios
        }

        // Llamar al SP para actualizar la orden de compra
        DB::statement('CALL sp_update_venta(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $id,
            $date,
            $grand_total,
            $igv_amount,
            $perception_amount,
            $igv_checkbox,
            $igv_porcentage,
            $type_paymentId,
            $customerId,
            $notes,
            $numero,
            $serie,
            $id_actor,
            $paymentMethodId,
            $file_comprobante,
            1,
            0
        ]);

        // Eliminar productos actuales de esa venta para hacer una actualización limpia
        DB::statement('CALL sp_delete_producto_por_venta(?)', [$id]);
        DB::statement('CALL sp_delete_venta_kardex(?)', [$id]);

        $fecha = date('Y-m-d');

        // Insertar los productos actualizados
        foreach ($products as $product) {
            DB::insert('CALL sp_insert_producto_venta(?, ?, ?, ?, ?)', [
                $id,
                $product['id'],
                $product['quantity'],
                $product['price'],
                $product['subtotal'],
            ]);

                    $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                    $producto = $productos[0];
                    $producto_estante = $producto->stock_estante;
                    $producto_almacen = $producto->stock_almacen;
                    $total_stock =  $producto_estante - $product['quantity'];
                    $subtotal = $product['quantity'] * $product['price'];

                    DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                        $product['id'],
                        'Venta',
                        $fecha,
                        'Venta de producto',
                        null,
                        $product['quantity'],
                        $total_stock,
                        $product['price'],
                        $subtotal,
                        $paymentMethodId,
                        $id_actor,
                        $id,
                        null,
                    ]);
        }

        return redirect()->route('sale.index')->with('Success', 'Venta actualizada correctamente.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        return redirect()->back()->with('Error', 'Ocurrió un error al actualizar la venta: ' . $e->getMessage());
    }

    }


    public function receiptPdf($id)
    {
        // Obtener los productos del comprobante
        $productos = DB::select("CALL sp_show_producto_venta(?)", [$id]);

        // Obtener la venta. Como sp_view_venta() devuelve muchas ventas,
        // aquí podrías filtrar la que necesitas, por ejemplo:
        $ventas = DB::select("CALL sp_view_venta()");
        $total_subtotales = DB::select("CALL sp_total_por_venta(?)", [$id]);
        $total_subtotal = $total_subtotales[0];
        $total_venta = $total_subtotal->total_venta;

        // Filtramos la venta específica
        $venta = collect($ventas)->firstWhere('id_venta', $id);

        $pdf = Pdf::loadView('sale.receipt_sale', compact('venta', 'productos', 'total_venta'));

        return $pdf->download('comprobante-'.$venta->id_venta.'.pdf');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $sales = DB::select('CALL sp_show_venta(?)', [$id]);
            $sale = $sales[0];
            $archivo_sale = $sale->archivo;

            if ($archivo_sale) {
                if (Storage::disk('public')->exists($archivo_sale)) {
                    Storage::disk('public')->delete($archivo_sale);
                }
            }


            DB::delete('CALL sp_delete_venta(?)', [$id]);
            DB::delete('CALL sp_delete_venta_kardex(?)', [$id]);
            return redirect()->route('sale.index')->with('Success', 'Compra eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('sale.index')
                    ->with('Error', 'No se puede eliminar la compra porque está relacionada con otras tablas');
            }
            return redirect()->route('sale.index')
                ->with('Error', 'Ocurrió un error al eliminar la compra: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('sale.index')
                ->with('Error', 'Ocurrió un error al eliminar la compra: ' . $e->getMessage());
        }
    }
}
