<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = DB::select(query: 'CALL sp_view_Categoria()');

        return view('administrator/category/category', compact('categories'));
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
        try {
            $categories = DB::select('CALL sp_show_categoria(?)', [$id]);

            // Verificar si se obtuvo alguna noticia
            if (empty($categories)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }

            $category = $categories[0];

            $imagen_category = $category->imagen;
            $nombre_category = $category->nombre_categoria;
            $descripcion_category = $category->descripcion;
            $estado_category = $category->estado;

            return view('administrator/category/show_category', compact(
                'nombre_category',
                'descripcion_category',
                'estado_category',
                'imagen_category'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('Error', 'Ocurrió un error inesperado: ' . $e->getMessage());
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $categories = DB::select('CALL sp_show_categoria(?)', [$id]);

            // Verificar si se obtuvo alguna noticia
            if (empty($categories)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }

            $category = $categories[0];

            $imagen_category = $category->imagen;
            $nombre_category = $category->nombre_categoria;
            $descripcion_category = $category->descripcion;
            $estado_category = $category->estado;

            return view('administrator/category/edit_category', compact(
                'id',
                'nombre_category',
                'descripcion_category',
                'estado_category',
                'imagen_category'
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
