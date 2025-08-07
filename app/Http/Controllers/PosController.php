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

        return view('pos.pos', compact('categorias', 'productosPorCategoria', 'typepayments'));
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

            // Procesar los datos de venta
            $CustomerId = 3;
            $paymentMethodId = 1;
            $type_paymentId = $request->input('type_payment');
            $serie = 'fa';
            $numero = 12;
            $date = date('Y-m-d');
            $igv_amount = $request->input('igv_amount_input');
            $perception_amount = 0;
            $igv_checkbox = 1;
            $igv_porcentage = $request->input('igv_porcentage');
            $grand_total = $request->input('grand_total');
            $notes = 'no se';
            $products = $request->input('products');
            $file_comprobante = null;

            if ($file_comprobante) {
                // Guardar la imagen en el storage
                $file_comprobante = $file_comprobante->store('media/sales', 'public');
            }

                                   // Validar la imagen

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
                DB::insert('CALL sp_insert_producto_pos(?, ?, ?, ?, ?)', [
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

            return redirect()->route('pos.index')->with([
                'Success' => 'Venta creada correctamente.',
                'lastVentaId' => $lastVentaId,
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

        // Obtener la venta. Como sp_view_venta() devuelve muchas ventas,
        // aquí podrías filtrar la que necesitas, por ejemplo:
        $ventas = DB::select("CALL sp_view_venta()");
        $total_subtotales = DB::select("CALL sp_total_por_venta(?)", [$id]);
        $total_subtotal = $total_subtotales[0];
        $total_venta = $total_subtotal->total_venta;

        // Filtramos la venta específica
        $venta = collect($ventas)->firstWhere('id_venta', $id);

        $pdf = Pdf::loadView('pos.receipt_pos', compact('venta', 'productos', 'total_venta'));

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
