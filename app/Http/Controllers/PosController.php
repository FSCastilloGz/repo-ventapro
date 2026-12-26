<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias  = DB::select('CALL sp_view_active_categoria()');
        $typepayments = DB::select('CALL sp_view_tipo_medio_pago()');
        $productosPorCategoria = [];
        foreach ($categorias as $categoria) {
            $productos = DB::select('CALL get_productos_por_categoria(?)', [$categoria->id_categoria]);
            $productosPorCategoria[$categoria->id_categoria] = $productos;
        }
        $settings = DB::select('CALL sp_view_empresa(?)', [1]);
        $setting = $settings[0];
        $porcentaje = $setting->porcentaje;
        $venta_igv = $setting->venta_igv;

        return view('pos.pos', compact('categorias', 'productosPorCategoria', 'typepayments', 'porcentaje', 'venta_igv'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'type_payment' => 'required',
                'igv_amount_input' => 'required|numeric|min:0',
                'igv_porcentage' => 'required|numeric|min:0|max:100',
                'grand_total' => 'required|numeric|min:0',
                'products' => 'required|array|min:1',
                'products.*.id' => 'required',
                'products.*.quantity' => 'required|numeric|min:1',
                'products.*.price' => 'required|numeric|min:0',
                'products.*.subtotal' => 'required|numeric|min:0',
            ]);

            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $settings = DB::select('CALL sp_view_empresa(?)', [1]);
            $setting = $settings[0];
            $porcentaje = $setting->porcentaje;
            $venta_igv = $setting->venta_igv;
            $venta_serie = $setting->venta_serie;
            $venta_numero = $setting->venta_numero;
            $tipo_comprobante_id = $setting->tipo_comprobante_id;
            $cliente_id = $setting->cliente_id;



            // Procesar los datos de venta
            $CustomerId = $cliente_id;
            $paymentMethodId = $tipo_comprobante_id;
            $type_paymentId = $request->input('type_payment');
            $serie = $venta_serie;
            $numero = $venta_numero;
            $date = date('Y-m-d');
            $igv_amount = $request->input('igv_amount_input');
            $perception_amount = 0;
            $igv_checkbox = $venta_igv;
            $igv_porcentage = $request->input('igv_porcentage');
            $grand_total = $request->input('grand_total');
            $notes = '';
            $products = $request->input('products');
            $file_comprobante = null;
            $comprobante_digital = $request->has('comprobante_digital');

            if ($file_comprobante) {
                // Guardar la imagen en el storage
                $file_comprobante = $file_comprobante->store('media/sales', 'public');
            }
            // Llamar al SP para insertar venta
            $results = DB::select('CALL sp_insert_pos(?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)', [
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
                    $productos = DB::select('CALL sp_show_producto(?)', [$product['id']]);
                    $producto = $productos[0];
                    $producto_estante = $producto->stock_estante;
                    $producto_almacen = $producto->stock_almacen;
                    $total_stock = $producto_estante + $producto_almacen - $product['quantity'];
                    $subtotal = $product['quantity'] * $product['price'];

                    DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                        $product['id'],
                        'Venta',
                        $fecha,
                        'Venta de producto, boleta: '. $serie. '-'. $numero,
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


                DB::insert('CALL sp_insert_producto_pos(?, ?, ?, ?, ?)', [
                    $lastVentaId,
                    $product['id'],
                    $product['quantity'],
                    $product['price'],
                    $product['subtotal'],
                ]);


            }

            if ($comprobante_digital) {
                return redirect()->route('pos.index')->with([
                'Success' => false,
                'lastVentaId' => $lastVentaId,
            ]);
            }
            else {
                return redirect()->route('pos.index')->with([
                'Success' => 'Venta creada correctamente.',
                'lastVentaId' => false,
            ]);
            }

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $serie. '-' . str_pad($numero, 7, '0', STR_PAD_LEFT) .
                'POS',
                'ki-add-item',
                3,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error al crear la venta: ' . $e->getMessage());
        }
    }

    public function receiptPdf($id)
    {   
        // Obtener los productos del comprobante
        $productos = DB::select("CALL sp_show_producto_venta(?)", [$id]);

        $settings = DB::select('CALL sp_view_empresa(?)', [1]);
        $setting = $settings[0];
        $empresa = $setting->nombre_empresa;
        $propietario = $setting->propietario;
        $ruc = $setting->ruc;
        $direccion = $setting->direccion;
        $porcentaje = $setting->porcentaje;
        $correo = $setting->correo;
        $telefono = $setting->telefono;


        // Obtener la venta. Como sp_view_venta() devuelve muchas ventas,
        // aquí podrías filtrar la que necesitas, por ejemplo:
        $ventas = DB::select("CALL sp_view_venta()");
        $total_subtotales = DB::select("CALL sp_total_por_venta(?)", [$id]);
        $total_subtotal = $total_subtotales[0];
        $total_venta = $total_subtotal->total_venta;

        // Filtramos la venta específica
        $venta = collect($ventas)->firstWhere('id_venta', $id);

        $pdf = Pdf::loadView('pos.receipt_pos', compact('venta', 'productos', 'total_venta'
        ,'empresa'
,'propietario'
,'ruc'
,'direccion'
,'porcentaje'
,'correo'
,'telefono'));

        return $pdf->stream('comprobante-'.$venta->id_venta.'.pdf');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
