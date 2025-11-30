<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = DB::select('CALL sp_view_marca()');

        return view('brand.brand', compact('brands'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brand.create_brand');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'brand_name' => 'required|string|min:3|max:30|unique:marcas,nombre_marca',
                'brand_description' => 'nullable|string|max:256',
                'brand_status' => 'required|boolean',
            ], [
                'brand_name.unique' => 'El nombre de la marca ya está en uso.',
            ]);

            $nombre_brand = $request->input('brand_name');
            $descripcion_brand = $request->input('brand_description');
            $estado_brand = (int) $request->input('brand_status');
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado


            DB::insert('CALL sp_insert_marca(?, ?, ?)', [
                $nombre_brand,
                $descripcion_brand,
                $estado_brand,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Creacion de ' . $nombre_brand,
            'Marca',
            'ki-add-item',
            3,
            ]);

            $usuario = Session::get('usu');
            if ($usuario && $usuario->hasPermiso('ver_marca')) {
                return redirect()->route('brand.index')->with('Success', 'Marca creada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Marca creada correctamente.');
            }        
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('brand.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('brand.index')
                ->with('Error', 'Ocurrió un error al crear la marca: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $brands = DB::select('CALL sp_show_marca(?)', [$id]);

            if (empty($brands)) {
                return redirect()->route('brand.index')->with('Error', 'Marca no encontrada.');
            }
            $brand = $brands[0];
            $nombre_brand = $brand->nombre_marca;
            $descripcion_brand = $brand->descripcion;
            $estado_brand = $brand->estado;

            return view('brand.show_brand', compact('nombre_brand', 'descripcion_brand', 'estado_brand'));
        } catch (\Exception $e) {
            return redirect()->route('brand.index')
                ->with('Error', 'Ocurrió un error al mostrar la marca: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $brands = DB::select('CALL sp_show_marca(?)', [$id]);

            if (empty($brands)) {
                return redirect()->route('brand.index')->with('Error', 'Marca no encontrada.');
            }
            $brand = $brands[0];
            $nombre_brand = $brand->nombre_marca;
            $descripcion_brand = $brand->descripcion;
            $estado_brand = $brand->estado;

            return view('brand.edit_brand', compact('id', 'nombre_brand', 'descripcion_brand', 'estado_brand'));
        } catch (\Exception $e) {
            return redirect()->route('brand.index')
                ->with('Error', 'Ocurrió un error al editar la marca: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'brand_name' => 'required|string|min:3|max:30|unique:marcas,nombre_marca,' . $id . ',id_marca',
                'brand_description' => 'nullable|string|max:256',
                'brand_status' => 'required|boolean',
            ], [
                'brand_name.unique' => 'El nombre de la marca ya está en uso.',
            ]);

            $nombre_brand = $request->input('brand_name');
            $descripcion_brand = $request->input('brand_description');
            $estado_brand = (int) $request->input('brand_status');
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            DB::update('CALL sp_update_marca(?, ?, ?, ?)', [
                $id,
                $nombre_brand,
                $descripcion_brand,
                $estado_brand,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de ' . $nombre_brand,
            'Marca',
            'ki-pencil',
            2,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_marca')) {
                return redirect()->route('brand.index')->with('Success', 'Marca actualizada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Marca actualizada correctamente.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('brand.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('brand.index')
                ->with('Error', 'Ocurrió un error al actualizar la marca: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $brands = DB::select('CALL sp_show_marca(?)', [$id]);


            if (empty($brands)) {
                return redirect()->route('brand.index')->with('Error', 'Marca no encontrada.');
            }
            $brand = $brands[0];
            $nombre_brand = $brand->nombre_marca;

            DB::delete('CALL sp_delete_marca(?)', [$id]);
            
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Eliminacion de ' . $nombre_brand,
            'Marca',
            'ki-trash',
            5,
            ]);

            return redirect()->route('brand.index')->with('Success', 'Marca eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('brand.index')
                    ->with('Error', 'No se puede eliminar la marca porque está relacionada con la tabla productos.');
            }
            return redirect()->route('category.index')
                ->with('Error', 'Ocurrió un error al eliminar la marca: ' . $e->getMessage());
        }  catch (\Exception $e) {
            return redirect()->route('brand.index')
                ->with('Error', 'Ocurrió un error al eliminar la marca: ' . $e->getMessage());
        }
    }

    public function status(string $id)
    {
        try {
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $brands = DB::select('CALL sp_show_marca(?)', [$id]);
            if (empty($brands)) {
                return redirect()->route('brand.index')->with('Error', 'Marca no encontrada.');
            }
            $brand = $brands[0];
            $nombre_brand = $brand->nombre_marca;
            DB::update('CALL sp_status_marca(?)', [$id]);
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de ' . $nombre_brand,
            'Marca',
            'ki-pencil',
            2,
            ]);
            return redirect()->route('brand.index')->with('Success', 'Estado de la marca actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('brand.index')
                ->with('Error', 'Ocurrió un error al actualizar el estado de la marca: ' . $e->getMessage());
        }
    }
}
