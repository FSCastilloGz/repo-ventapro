<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;



class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = DB::select('CALL sp_view_compra()');
        $purchaseorders = DB::select('CALL sp_view_activate_orden_compra()');
        return view('purchase.purchase', compact('purchases', 'purchaseorders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $providers = DB::select('CALL sp_proveedor_compra()');
        $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
        $products = DB::select('CALL sp_producto_compra()');
        $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');
        return view('purchase.create_purchase', compact('providers', 'paymentmethods', 'products', 'typepayments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'provider' => 'required',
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

            // Procesar los datos de compra
            $providerId = $request->input('provider');
            $paymentMethodId = $request->input('payment_method');
            $type_paymentId = $request->input('type_payment');
            $serie = $request->input('serie');
            $numero = $request->input('numero');
            $date = Carbon::createFromFormat('d/m/Y', $request->input('date'))->format('Y-m-d');
            $file_comprobante = $request->file('file_comprobante');
            $igv_amount = $request->input('igv_amount_input');
            $perception_amount = $request->input('perception_amount');
            $igv_checkbox = (int) $request->input('igv_checkbox');
            $igv_porcentage = $request->input('igv_porcentage');
            $grand_total = $request->input('grand_total');
            $notes = $request->input('notes');
            $products = $request->input('products');

                                   // Validar la imagen
            if ($file_comprobante) {
                // Guardar la imagen en el storage
                $file_comprobante = $file_comprobante->store('media/purchases', 'public');
            }


            // Llamar al SP para insertar compra
            $results = DB::select('CALL sp_insert_compra(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $date,
                $grand_total,
                $igv_amount,
                $perception_amount,
                $igv_checkbox,
                $igv_porcentage,
                $type_paymentId,
                $providerId,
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

            $lastCompraId = $results[0]->last_compra_id;
            $fecha = date('Y-m-d');


            // Insertar los productos asociados de compra
            foreach ($products as $product) {
                DB::insert('CALL sp_insert_producto_compra(?, ?, ?, ?, ?, ?, ?)', [
                    $lastCompraId,
                    $product['id'],
                    $product['provider_id_bonus'],
                    $product['quantity_bonus'],
                    $product['quantity'],
                    $product['price'],
                    $product['subtotal'],
                ]);
                if ($product['provider_id_bonus'] != null) {
                    if ($product['id'] == $product['provider_id_bonus']) {
                        $total_cantidad = $product['quantity_bonus'] + $product['quantity'];
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $total_cantidad + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto con ' . $product['quantity_bonus'] . ' bonus extra',
                            $total_cantidad,
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);
                    }else{
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity'] + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto',
                            $product['quantity'],
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);


                        $productos = DB::select('CALL sp_show_producto(?)', [$product['provider_id_bonus']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity_bonus'] + $producto_estante + $producto_almacen;

                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['provider_id_bonus'],
                            'Bonus',
                            $fecha,
                            $product['quantity_bonus'] . ' bonus de compra',
                            $product['quantity_bonus'],
                            null,
                            $total_stock,
                            null,
                            null,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);
                    }
                }
                else {
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity'] + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto',
                            $product['quantity'],
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);
                }



            }

            return redirect()->route('purchase.index')->with('Success', 'Compra creada correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error al crear la compra: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $purchases = DB::select('CALL sp_show_compra(?)', [$id]);
            if (empty($purchases)) {
                return redirect()->route('purchase.index')->with('Error', 'Compra no encontrada.');
            }
            $purchase = $purchases[0];
            $purchase_fecha = $purchase->fecha;
            $fechaFormateada = Carbon::parse($purchase_fecha)->format('d-m-Y');

            $purchase_monto_total = $purchase->monto_total;
            $purchase_monto_igv = $purchase->monto_igv;
            $purchase_monto_percepcion = $purchase->monto_percepcion;
            $purchase_estado_igv = $purchase->estado_igv;

            $purchase_porcentaje_igv = $purchase->porcentaje_igv;
            $purchase_id_tipo_medio_pago = $purchase->id_tipo_medio_pago;
            $purchase_id_proveedor = $purchase->id_proveedor;
            $purchase_observaciones = $purchase->observaciones;
            $purchase_numero_comprobante = $purchase->numero_comprobante;
            $purchase_serie = $purchase->serie;
            $purchase_id_usuario = $purchase->id_usuario;
            $purchase_id_tipo_comprobante = $purchase->id_tipo_comprobante;
            $purchase_archivo = $purchase->archivo;

            $providers = DB::select('CALL sp_show_proveedor_compra(?)', [$purchase_id_proveedor]);
            $provider = $providers[0];
            $provider_nombre = $provider->nombre_visible;
            $provider_imagen = $provider->imagen_visible;
            
            $type_vouchers = DB::select('CALL sp_show_tipo_comprobante(?)', [$purchase_id_tipo_comprobante]);
            $type_voucher = $type_vouchers[0];
            $type_voucher_nombre = $type_voucher->nombre_comprobante;

            $type_payments = DB::select('CALL sp_show_tipo_medio_pago(?)', [$purchase_id_tipo_medio_pago]);
            $type_payment = $type_payments[0];
            $type_payment_nombre = $type_payment->nombre_medio;

            $productos = DB::select('CALL sp_show_producto_compra(?)', [$id]);
            $products = DB::select('CALL sp_producto_compra()');


            return view('purchase.show_purchase', compact( 
            'fechaFormateada', 
            'purchase_monto_total', 
            'purchase_monto_igv', 
            'purchase_monto_percepcion', 
            'purchase_estado_igv', 
            'purchase_porcentaje_igv', 
            'purchase_id_tipo_medio_pago', 
            'purchase_id_proveedor', 
            'purchase_observaciones', 
            'purchase_numero_comprobante', 
            'purchase_serie', 
            'purchase_id_usuario', 
            'purchase_id_tipo_comprobante', 
            'purchase_archivo',
            'provider_nombre', 
            'provider_imagen',
            'type_voucher_nombre',
            'type_payment_nombre',
            'products',
            'productos',
            
            ));
        } catch (\Exception $e) {
            return redirect()->route('purchase.index')->with('Error', 'Error al obtener la compra: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $purchases = DB::select('CALL sp_show_compra(?)', [$id]);
            if (empty($purchases)) {
                return redirect()->route('purchase.index')->with('Error', 'Compra no encontrada.');
            }
            $purchase = $purchases[0];
            $purchase_fecha = $purchase->fecha;
            $fechaFormateada = Carbon::parse($purchase_fecha)->format('d-m-Y');

            $purchase_monto_total = $purchase->monto_total;
            $purchase_monto_igv = $purchase->monto_igv;
            $purchase_monto_percepcion = $purchase->monto_percepcion;
            $purchase_estado_igv = $purchase->estado_igv;

            $purchase_porcentaje_igv = $purchase->porcentaje_igv;
            $purchase_id_tipo_medio_pago = $purchase->id_tipo_medio_pago;
            $purchase_id_proveedor = $purchase->id_proveedor;
            $purchase_observaciones = $purchase->observaciones;
            $purchase_numero_comprobante = $purchase->numero_comprobante;
            $purchase_serie = $purchase->serie;
            $purchase_id_usuario = $purchase->id_usuario;
            $purchase_id_tipo_comprobante = $purchase->id_tipo_comprobante;
            $purchase_archivo = $purchase->archivo;

            $providers = DB::select('CALL sp_show_proveedor_compra(?)', [$purchase_id_proveedor]);
            $provider = $providers[0];
            $provider_id = $provider->id_proveedor;
            $provider_nombre = $provider->nombre_visible;
            $provider_imagen = $provider->imagen_visible;

            $proveedores = DB::select('CALL sp_proveedor_compra()');
            $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
            $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');


            
            $type_vouchers = DB::select('CALL sp_show_tipo_comprobante(?)', [$purchase_id_tipo_comprobante]);
            $type_voucher = $type_vouchers[0];
            $type_voucher_id = $type_voucher->id_tipo_comprobante;

            $type_payments = DB::select('CALL sp_show_tipo_medio_pago(?)', [$purchase_id_tipo_medio_pago]);
            $type_payment = $type_payments[0];
            $type_payment_id = $type_payment->id_tipo_medio_pago;

            $products = DB::select('CALL sp_edit_producto_compra(?)', [$id]);


            return view('purchase.edit_purchase', compact( 
            'id',
            'fechaFormateada', 
            'purchase_monto_total', 
            'purchase_monto_igv', 
            'purchase_monto_percepcion', 
            'purchase_estado_igv', 
            'purchase_porcentaje_igv', 
            'purchase_id_tipo_medio_pago', 
            'purchase_id_proveedor', 
            'purchase_observaciones', 
            'purchase_numero_comprobante', 
            'purchase_serie', 
            'purchase_id_usuario', 
            'purchase_id_tipo_comprobante', 
            'purchase_archivo',
            'provider_id',
            'provider_nombre', 
            'provider_imagen',
            'type_voucher_id',
            'type_payment_id',
            'products',
            'proveedores',
            'paymentmethods',
            'typepayments',
            
            ));
        } catch (\Exception $e) {
            return redirect()->route('purchase.index')->with('Error', 'Error al obtener la compra: ' . $e->getMessage());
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
            'provider' => 'required',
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
        $providerId = $request->input('provider');
        $paymentMethodId = $request->input('payment_method');
        $type_paymentId = $request->input('type_payment');
        $serie = $request->input('serie');
        $numero = $request->input('numero');
        $date = Carbon::createFromFormat('d/m/Y', $request->input('date'))->format('Y-m-d');
        $file_comprobante = $request->file('file_comprobante');
        $eliminarArchivo = $request->filled('eliminar_archivo');

        $igv_amount = $request->input('igv_amount_input');
        $perception_amount = $request->input('perception_amount');
        $igv_checkbox = (int) $request->input('igv_checkbox');
        $igv_porcentage = $request->input('igv_porcentage');
        $grand_total = $request->input('grand_total');
        $notes = $request->input('notes');
        $products = $request->input('products');

            $purchases = DB::select('CALL sp_show_compra(?)', [$id]);
            $purchase = $purchases[0];
            $archivo_purchase = $purchase->archivo;
            $estado_purchase = $purchase->estado;
                    // Si el usuario marcó para eliminar la imagen existente

        if ($eliminarArchivo) {
            if ($archivo_purchase && Storage::disk('public')->exists($archivo_purchase)) {
                Storage::disk('public')->delete($archivo_purchase);
            }
            $file_comprobante = null;
        } elseif ($file_comprobante) {
            if ($archivo_purchase && Storage::disk('public')->exists($archivo_purchase)) {
                Storage::disk('public')->delete($archivo_purchase);
            }
            $file_comprobante = $file_comprobante->store('media/purchases', 'public');
        } else {
            $file_comprobante = $archivo_purchase; // conservar si no hay cambios
        }

        if ($estado_purchase === 1){
            // Llamar al SP para actualizar compra
            DB::statement('CALL sp_update_compra(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $date,
                $grand_total,
                $igv_amount,
                $perception_amount,
                $igv_checkbox,
                $igv_porcentage,
                $type_paymentId,
                $providerId,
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
            
            // Eliminar productos actuales de esa compra para hacer una actualización limpia
            DB::statement('CALL sp_delete_producto_por_compra(?)', [$id]);
            DB::statement('CALL sp_delete_compra_kardex(?)', [$id]);
            $fecha = date('Y-m-d');

            // Insertar los productos actualizados
            foreach ($products as $product) {
                DB::insert('CALL sp_insert_producto_compra(?, ?, ?, ?, ?, ?, ?)', [
                    $id,
                    $product['id'],
                    $product['provider_id_bonus'],
                    $product['quantity_bonus'],
                    $product['quantity'],
                    $product['price'],
                    $product['subtotal'],
                ]);
                                if ($product['provider_id_bonus'] != null) {
                    if ($product['id'] == $product['provider_id_bonus']) {
                        $total_cantidad = $product['quantity_bonus'] + $product['quantity'];
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $total_cantidad + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto con ' . $product['quantity_bonus'] . ' bonus extra',
                            $total_cantidad,
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $id
                        ]);
                    }else{
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity'] + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto',
                            $product['quantity'],
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $id
                        ]);


                        $productos = DB::select('CALL sp_show_producto(?)', [$product['provider_id_bonus']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity_bonus'] + $producto_estante + $producto_almacen;

                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['provider_id_bonus'],
                            'Bonus',
                            $fecha,
                            $product['quantity_bonus'] . ' bonus de compra',
                            $product['quantity_bonus'],
                            null,
                            $total_stock,
                            null,
                            null,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $id
                        ]);
                    }
                }
                else {
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity'] + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto',
                            $product['quantity'],
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $id
                        ]);
                }
            }
            
        }
        else{
            // Llamar al SP para insertar compra
            $results = DB::select('CALL sp_insert_active_compra( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $date,
                $grand_total,
                $igv_amount,
                $perception_amount,
                $igv_checkbox,
                $igv_porcentage,
                $type_paymentId,
                $providerId,
                $notes,
                $numero,
                $serie,
                $id_actor,
                $paymentMethodId,
                $file_comprobante,
                1,
                1,
                1
            ]);

           $lastCompraId = $results[0]->last_compra_id;
            $fecha = date('Y-m-d');


            // Insertar los productos asociados de compra
            foreach ($products as $product) {
                DB::insert('CALL sp_insert_producto_compra(?, ?, ?, ?, ?, ?, ?)', [
                    $lastCompraId,
                    $product['id'],
                    $product['provider_id_bonus'],
                    $product['quantity_bonus'],
                    $product['quantity'],
                    $product['price'],
                    $product['subtotal'],
                ]);

                                if ($product['provider_id_bonus'] != null) {
                    if ($product['id'] == $product['provider_id_bonus']) {
                        $total_cantidad = $product['quantity_bonus'] + $product['quantity'];
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $total_cantidad + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto con ' . $product['quantity_bonus'] . ' bonus extra',
                            $total_cantidad,
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);
                    }else{
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity'] + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto',
                            $product['quantity'],
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);


                        $productos = DB::select('CALL sp_show_producto(?)', [$product['provider_id_bonus']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity_bonus'] + $producto_estante + $producto_almacen;

                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['provider_id_bonus'],
                            'Bonus',
                            $fecha,
                            $product['quantity_bonus'] . ' bonus de compra',
                            $product['quantity_bonus'],
                            null,
                            $total_stock,
                            null,
                            null,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);
                    }
                }
                else {
                        $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                        $producto = $productos[0];
                        $producto_estante = $producto->stock_estante;
                        $producto_almacen = $producto->stock_almacen;
                        $total_stock = $product['quantity'] + $producto_estante + $producto_almacen;
                        $subtotal = $product['quantity'] * $product['price'];
    
                        DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $product['id'],
                            'Compra',
                            $fecha,
                            'Compra de producto',
                            $product['quantity'],
                            null,
                            $total_stock,
                            $product['price'],
                            $subtotal,
                            $paymentMethodId,
                            $id_actor,
                            null,
                            $lastCompraId
                        ]);
                }
            }
        }

        return redirect()->route('purchase.index')->with('Success', 'Compra actualizada correctamente.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        return redirect()->back()->with('Error', 'Ocurrió un error al actualizar la compra: ' . $e->getMessage());
    }

    }






    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
                        $purchases = DB::select('CALL sp_show_compra(?)', [$id]);
            $purchase = $purchases[0];
            $archivo_purchase = $purchase->archivo;

            if ($archivo_purchase) {
                if (Storage::disk('public')->exists($archivo_purchase)) {
                    Storage::disk('public')->delete($archivo_purchase);
                }
            }


            DB::delete('CALL sp_delete_compra(?)', [$id]);
            DB::statement('CALL sp_delete_compra_kardex(?)', [$id]);

            return redirect()->route('purchase.index')->with('Success', 'Compra eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('purchase.index')
                    ->with('Error', 'No se puede eliminar la compra porque está relacionada con otras tablas');
            }
            return redirect()->route('purchase.index')
                ->with('Error', 'Ocurrió un error al eliminar la compra: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('purchase.index')
                ->with('Error', 'Ocurrió un error al eliminar la compra: ' . $e->getMessage());
        }
    }


}
