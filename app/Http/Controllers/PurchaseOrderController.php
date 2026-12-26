<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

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
        $settings = DB::select('CALL sp_view_empresa(?)', [1]);
        $setting = $settings[0];
        $porcentaje = $setting->porcentaje;
        $orden_compra_igv = $setting->orden_compra_igv;
        $orden_compra_serie = $setting->orden_compra_serie;
        $orden_compra_numero = $setting->orden_compra_numero;


        $providers = DB::select('CALL sp_proveedor_compra()');
        $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
        $products = DB::select('CALL sp_producto_compra()');
        $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');
        return view('purchase_order.create_purchase_order', compact('providers', 'paymentmethods', 'products', 'typepayments', 'porcentaje',
        'orden_compra_igv',
        'orden_compra_serie',
        'orden_compra_numero'));
    }

    /**
     * Show the form for creating a new resource.
     */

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

            // Procesar los datos de la orden de compra
            $providerId = $request->input('provider');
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

            // Llamar al SP para insertar la orden de compra
            $results = DB::select('CALL sp_insert_orden_compra(?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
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
                null,
                0,
                0,
                1
            ]);

           $lastCompraId = $results[0]->last_compra_id;

            // Insertar los productos asociados a la orden de compra
            foreach ($products as $product) {
                DB::insert('CALL sp_insert_producto_orden_compra(?, ?, ?, ?, ?, ?, ?)', [
                    $lastCompraId,
                    $product['id'],
                    $product['provider_id_bonus'],
                    $product['quantity_bonus'],
                    $product['quantity'],
                    $product['price'],
                    $product['subtotal'],
                ]);
            }

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $serie. '-' . str_pad($numero, 7, '0', STR_PAD_LEFT),
                'Orden de compra',
                'ki-add-item',
                3,
            ]);

            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_orden_compra')) {
            return redirect()->route('purchase.order.index')->with('Success', 'Orden de compra creada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Orden de compra creada correctamente.');
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error al crear la orden de compra: ' . $e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $purchases = DB::select('CALL sp_show_orden_compra(?)', [$id]);
            if (empty($purchases)) {
                return redirect()->route('purchase.order.index')->with('Error', 'Orden de compra no encontrada.');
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
            $provider = collect($providers)->firstWhere('id_proveedor', $purchase_id_proveedor);
            if (!$provider) {
                throw new \RuntimeException('No se encontró el proveedor asociado a la orden de compra.');
            }
            $provider_nombre = $provider->nombre_visible;
            $provider_imagen = $provider->imagen_visible;
            $provider_numero_documento = $provider->numero_documento;
            
            $type_vouchers = DB::select('CALL sp_show_tipo_comprobante(?)', [$purchase_id_tipo_comprobante]);
            $type_voucher = $type_vouchers[0];
            $type_voucher_nombre = $type_voucher->nombre_comprobante;

            $type_payments = DB::select('CALL sp_show_tipo_medio_pago(?)', [$purchase_id_tipo_medio_pago]);
            $type_payment = $type_payments[0];
            $type_payment_nombre = $type_payment->nombre_medio;

            $productos = DB::select('CALL sp_show_producto_compra(?)', [$id]);
            $products = DB::select('CALL sp_producto_compra()');



            return view('purchase_order.show_purchase_order', compact( 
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
            'provider_numero_documento',
            'type_voucher_nombre',
            'type_payment_nombre',
            'products',
            'productos'
            
            ));
        } catch (\Exception $e) {
            return redirect()->route('purchase.order.index')->with('Error', 'Error al obtener la orden de compra: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $purchases = DB::select('CALL sp_show_orden_compra(?)', [$id]);
            if (empty($purchases)) {
                return redirect()->route('purchase.order.index')->with('Error', 'Orden de compra no encontrada.');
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
            $provider = collect($providers)->firstWhere('id_proveedor', $purchase_id_proveedor);
            if (!$provider) {
                throw new \RuntimeException('No se encontró el proveedor asociado a la orden de compra.');
            }
            $provider_id = $provider->id_proveedor;
            $provider_nombre = $provider->nombre_visible;
            $provider_imagen = $provider->imagen_visible;
            $provider_numero = $provider->numero_documento;

            $proveedores = DB::select('CALL sp_edit_proveedor_compra(?)', [$provider_id]);
            $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');
            $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');

            $type_vouchers = DB::select('CALL sp_show_tipo_comprobante(?)', [$purchase_id_tipo_comprobante]);
            $type_voucher = $type_vouchers[0];
            $type_voucher_id = $type_voucher->id_tipo_comprobante;

            $type_payments = DB::select('CALL sp_show_tipo_medio_pago(?)', [$purchase_id_tipo_medio_pago]);
            $type_payment = $type_payments[0];
            $type_payment_id = $type_payment->id_tipo_medio_pago;

            $products = DB::select('CALL sp_edit_producto_compra(?)', [$id]);


            return view('purchase_order.edit_purchase_order', compact( 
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
            'provider_numero',
            'type_voucher_id',
            'type_payment_id',
            'products',
            'proveedores',
            'paymentmethods',
            'typepayments',
            
            ));
        } catch (\Exception $e) {
            return redirect()->route('purchase.order.index')->with('Error', 'Error al obtener la orden de compra: ' . $e->getMessage());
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
        $igv_amount = $request->input('igv_amount_input');
        $perception_amount = $request->input('perception_amount');
        $igv_checkbox = (int) $request->input('igv_checkbox');
        $igv_porcentage = $request->input('igv_porcentage');
        $grand_total = $request->input('grand_total');
        $notes = $request->input('notes');
        $products = $request->input('products');

        // Llamar al SP para actualizar la orden de compra
        DB::statement('CALL sp_update_orden_compra(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)', [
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
            null,
            0,
            0,
            1
        ]);

        // Eliminar productos actuales de esa compra para hacer una actualización limpia
        DB::statement('CALL sp_delete_producto_por_compra(?)', [$id]);

        // Insertar los productos actualizados
        foreach ($products as $product) {
            DB::insert('CALL sp_insert_producto_orden_compra(?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $product['id'],
                $product['provider_id_bonus'],
                $product['quantity_bonus'],
                $product['quantity'],
                $product['price'],
                $product['subtotal'],
            ]);
        }

        DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de ' . $serie. '-' . str_pad($numero, 7, '0', STR_PAD_LEFT),
            'Orden de compra',
            'ki-pencil',
            2,
        ]);
        $usuario = Session::get('usu');

        if ($usuario && $usuario->hasPermiso('ver_orden_compra')) {
        return redirect()->route('purchase.order.index')->with('Success', 'Orden de compra actualizada correctamente.');
        }
        else {
            return redirect()->route('dashboard.index')->with('Success', 'Orden de compra actualizada correctamente.');
        }
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        return redirect()->back()->with('Error', 'Ocurrió un error al actualizar la orden de compra: ' . $e->getMessage());
    }

    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $id_actor = session('id_actor');
            $purchases = DB::select('CALL sp_show_orden_compra(?)', [$id]);
            if (empty($purchases)) {
                return redirect()->route('purchase.order.index')->with('Error', 'Orden de compra no encontrada.');
            }
            $purchase = $purchases[0];
            $purchase_numero_comprobante = $purchase->numero_comprobante;
            $purchase_serie = $purchase->serie;

            DB::delete('CALL sp_delete_orden_compra(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Eliminacion de ' . $purchase_serie. '-' . str_pad($purchase_numero_comprobante, 7, '0', STR_PAD_LEFT),
            'Orden de compra',
            'ki-trash',
            5,
           ]);
            return redirect()->route('purchase.order.index')->with('Success', 'orden de compra eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('purchase.order.index')
                    ->with('Error', 'No se puede eliminar la orden de compra porque está relacionada con otras tablas');
            }
            return redirect()->route('purchase.order.index')
                ->with('Error', 'Ocurrió un error al eliminar la orden de compra: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('purchase.order.index')
                ->with('Error', 'Ocurrió un error al eliminar la orden de compra: ' . $e->getMessage());
        }
    }
    

}
