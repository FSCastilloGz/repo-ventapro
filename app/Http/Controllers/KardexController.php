<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KardexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $product_id = $request->get('product');

        $kardexs = DB::select('CALL sp_producto_kardex()');
        $movimientos = DB::select('CALL sp_show_producto_kardex(?)', [$product_id]);

        usort($movimientos, static function ($left, $right): int {
            $dateOrder = strcmp((string) $left->fecha, (string) $right->fecha);

            return $dateOrder !== 0
                ? $dateOrder
                : ((int) $left->id_movimiento <=> (int) $right->id_movimiento);
        });

        $saldo = null;
        foreach ($movimientos as $movimiento) {
            $isBalanceSnapshot = in_array($movimiento->transaccion, ['Apertura', 'Ajuste'], true)
                && $movimiento->saldo !== null;

            $isLegacySaleCancellation = str_starts_with(
                (string) $movimiento->descripcion,
                'Anular venta de producto.'
            ) && $movimiento->entrada === null && $movimiento->salida !== null;

            if ($isLegacySaleCancellation) {
                $movimiento->entrada = $movimiento->salida;
                $movimiento->salida = null;
            }

            if ($isBalanceSnapshot) {
                $saldo = (int) $movimiento->saldo;
            } elseif ($saldo === null) {
                if ($movimiento->saldo !== null) {
                    $saldo = (int) $movimiento->saldo;
                }
            } else {
                $saldo += (int) ($movimiento->entrada ?? 0) - (int) ($movimiento->salida ?? 0);
            }

            $movimiento->saldo = $saldo;
        }

        return view('kardex.kardex', compact('kardexs', 'movimientos', 'product_id'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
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
