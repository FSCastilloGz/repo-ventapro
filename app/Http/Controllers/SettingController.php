<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = DB::select('CALL sp_view_empresa(?)', [1]);
        $setting = $settings[0];
        $empresa = $setting->nombre_empresa;
        $propietario = $setting->propietario;
        $ruc = $setting->ruc;
        $direccion = $setting->direccion;
        $porcentaje = $setting->porcentaje;
        $correo = $setting->correo;
        $telefono = $setting->telefono;
        $orden_compra_serie = $setting->orden_compra_serie;
        $orden_compra_numero = $setting->orden_compra_numero;
        $orden_compra_igv = $setting->orden_compra_igv;
        $compra_serie = $setting->compra_serie;
        $compra_numero = $setting->compra_numero;
        $compra_igv = $setting->compra_igv;
        $venta_serie = $setting->venta_serie;
        $venta_numero = $setting->venta_numero;
        $venta_igv = $setting->venta_igv;
        $tipo_comprobante_id = $setting->tipo_comprobante_id;

        $paymentmethods = DB::select('CALL sp_view_tipo_comprobante()');

        
        return view('setting.setting', compact('empresa',
        'propietario', 
        'ruc',
        'direccion',
        'porcentaje',
        'correo',
        'telefono',
        'orden_compra_serie',
        'orden_compra_numero',
        'orden_compra_igv',
        'compra_serie',
        'compra_numero',
        'compra_igv',
        'venta_serie',
        'venta_numero',
        'venta_igv',
        'paymentmethods',
        'tipo_comprobante_id'
        ));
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
    public function update(Request $request)
    {
        $update_empresa = $request->input('empresa');
        $update_propietario = $request->input('propietario');
        $update_ruc = $request->input('ruc');
        $update_direccion = $request->input('direccion');
        $update_porcentaje = $request->input('porcentaje');
        $update_correo = $request->input('correo');
        $update_telefono = $request->input('telefono');
        $update_orden_compra_serie = $request->input('orden_compra_serie');
        $update_orden_compra_numero = $request->input('orden_compra_numero');
        $update_orden_compra_igv = (int) $request->input('orden_compra_igv');
        $update_compra_serie = $request->input('compra_serie');
        $update_compra_numero = $request->input('compra_numero');
        $update_compra_igv = (int) $request->input('compra_igv');
        $update_venta_serie = $request->input('venta_serie');
        $update_venta_numero = $request->input('venta_numero');
        $update_venta_igv = (int) $request->input('venta_igv');
        $payment_method = $request->input('payment_method');
        
        $id_actor = session('id_actor');
        
        DB::select('CALL sp_update_empresa(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            1,
            $update_empresa,
            $update_propietario,
            $update_ruc,
            $update_direccion,
            $update_porcentaje,
            $update_correo,
            $update_telefono,
            $update_orden_compra_serie,
            $update_orden_compra_numero,
            $update_orden_compra_igv,
            $update_compra_serie,
            $update_compra_numero,
            $update_compra_igv,
            $update_venta_serie,
            $update_venta_numero,
            $update_venta_igv,
            $payment_method
        ]);

        DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de ajustes',
            'Ajuste',
            'ki-pencil',
            2,
        ]);

        return redirect()->route('setting.index')->with([
            'Success' => 'Empresa actualizada correctamente'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
