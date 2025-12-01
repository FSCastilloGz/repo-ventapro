<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        \Carbon\Carbon::setLocale('es');

        $count_customers = DB::select('CALL sp_count_clientes()');
        $count_customer = $count_customers[0];
        $total_clientes = $count_customer->total_clientes;

        $count_customers_mensual = DB::select('CALL sp_clientes_nuevos_mes_actual()');
        $count_customer_mensual = $count_customers_mensual[0];
        $total_nuevos_clientes = $count_customer_mensual->total_nuevos_clientes;


        $count_purchases = DB::select('CALL sp_count_compras()');
        $count_purchase = $count_purchases[0];
        $total_compras = $count_purchase->total_compras;

        $count_purchases_mensual = DB::select('CALL sp_count_compras_mes_actual()');
        $count_purchase_mensual = $count_purchases_mensual[0];
        $total_compras_mes = $count_purchase_mensual->total_compras_mes;
        
        $count_categories = DB::select('CALL sp_count_categorias()');
        $count_category = $count_categories[0];
        $total_categorias = $count_category->total_categorias;
        
        $count_brands = DB::select('CALL sp_count_marcas()');
        $count_brand = $count_brands[0];
        $total_marcas = $count_brand->total_marcas;
        
        $count_providers = DB::select('CALL sp_count_proveedores()');
        $count_provider = $count_providers[0];
        $total_proveedores = $count_provider->total_proveedores;
                
        $count_sales = DB::select('CALL sp_count_ventas()');
        $count_sale = $count_sales[0];
        $total_ventas = $count_sale->total_ventas;
                
        $count_products = DB::select('CALL sp_count_productos()');
        $count_product = $count_products[0];
        $total_productos = $count_product->total_productos;
                
        $count_presentations = DB::select('CALL sp_count_presentaciones()');
        $count_presentation = $count_presentations[0];
        $total_presentaciones = $count_presentation->total_presentaciones;
        $datos = DB::select("CALL sp_ventas_ultimos_7_dias()");
        $labels = [];
        $values = [];

        foreach ($datos as $registro) {
        $labels[] = \Carbon\Carbon::parse($registro->dia)->translatedFormat('d M');            
        $values[] = (float) $registro->total;
        }

        $datos_mensual = DB::select("CALL sp_ventas_mes_actual()");
        $labels_mensual = [];
        $values_mensual = [];
        foreach ($datos_mensual as $registro_mensual) {
            $labels_mensual[] = \Carbon\Carbon::parse($registro_mensual->dia)->translatedFormat('d M');
            $values_mensual[] = $registro_mensual->total ; // para mostrar en "K"
        }

        
        $total_mes = DB::select("CALL sp_total_ventas_mes_actual()");
        $valor_total = number_format($total_mes[0]->total_mes, 2);


        $categorias = DB::select("CALL sp_count_categorias_mas_vendidas()");
        $labels_categorias = array_column($categorias, 'nombre_categoria');
        $data_categorias = array_column($categorias, 'total_vendidos');

        $promedio = DB::select("CALL sp_ventas_diarias_promedio()");
        $valor = number_format($promedio[0]->promedio_diario, 2);

        $productos_top = DB::select("CALL sp_productos_mas_vendidos_mes()");

        $productos = DB::select("CALL sp_reporte_stock()");
        
        $active_categories = DB::select("CALL sp_view_active_categoria()");


        return view('dashboard.dashboard', compact('total_clientes', 
        'total_compras', 'total_categorias', 'total_marcas', 'total_proveedores'
        , 'total_ventas', 'total_productos', 'total_presentaciones',
        'labels', 'values', 'valor', 'labels_mensual', 'values_mensual', 'valor_total', 'total_nuevos_clientes', 'total_compras_mes', 'labels_categorias',
'data_categorias', 'productos_top', 'productos', 'active_categories'));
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
