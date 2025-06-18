<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = DB::select('CALL sp_view_Categoria()');

        return view('administrator.category.category', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna la vista para crear una nueva categoría
        return view('administrator.category.create_category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'category_name' => 'required|string|min:3|max:30|unique:categorias,nombre_categoria',
                'category_description' => 'nullable|string|max:256',
                'category_status' => 'required|boolean',
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'category_name.unique' => 'El nombre de la categoría ya está en uso.',
            ]
        );

            $nombre_category = $request->input('category_name');
            $descripcion_category = $request->input('category_description');
            $estado_category = (int) $request->input('category_status');
            $imagen_category = $request->file('avatar');

            // Validar la imagen
            if ($imagen_category) {
                // Guardar la imagen en el storage
                $imagen_category = $imagen_category->store('media/categories', 'public');
            }

            // Llamar al SP para insertar la categoría
            DB::insert('CALL sp_insert_categoria(?, ?, ?, ?)', [
                $imagen_category,
                $nombre_category,
                $descripcion_category,
                $estado_category,
            ]);

            return redirect()->route('administrator.category.index')->with('Success', 'Categoría creada correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('administrator.category.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('administrator.category.index')
                ->with('Error', 'Ocurrió un error al crear la categoría: ' . $e->getMessage());
        }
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

            return view('administrator.category.show_category', compact(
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

            return view('administrator.category.edit_category', compact(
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
        try {

            // Validar unicidad antes de llamar al SP
            $request->validate([
                'category_name' => 'required|string|min:3|max:30|unique:categorias,nombre_categoria,' . $id . ',id_categoria',
                'category_description' => 'nullable|string|max:256',
                'category_status' => 'required|boolean',
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'category_name.unique' => 'El nombre de la categoría ya está en uso.',
            ]);
            $nombre_category = $request->input('category_name');
            $descripcion_category = $request->input('category_description');
            $estado_category = (int) $request->input('category_status');
            $imagen_category = $request->file('avatar');

            $categories = DB::select('CALL sp_show_categoria(?)', [$id]);
            $category = $categories[0];
            $imagen_categoria = $category->imagen;



            if ($imagen_category) {
                // Validar la imagen
                $request->validate([
                    'avatar' => 'image|mimes:jpg,jpeg,png|max:2048',
                ]);

                if ($imagen_categoria) {
                    if (Storage::disk('public')->exists($imagen_categoria)) {
                        Storage::disk('public')->delete($imagen_categoria);
                    }
                }
                // Guardar la nueva imagen
                $imagen_category = $imagen_category->store('media/categories', 'public');

            }else{
                if ($imagen_categoria) {
                    if (Storage::disk('public')->exists($imagen_categoria)) {
                        Storage::disk('public')->delete($imagen_categoria);
                    }
                }
            }


            // Llamar al SP solo si la validación pasa
            DB::update('CALL sp_update_categoria(?, ?, ?, ?, ?)', [
                $id,
                $imagen_category,
                $nombre_category,
                $descripcion_category,
                $estado_category,
            ]);

            return redirect()->route('administrator.category.index')->with('Success', 'Categoría actualizada correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('administrator.category.index')
                ->withErrors($e->validator)
                ->withInput();
    } catch (\Exception $e) {
            return redirect()->route('administrator.category.index')
                ->with('Error', 'Ocurrió un error al editar la categoría: ' . $e->getMessage());
    }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $categories = DB::select('CALL sp_show_categoria(?)', [$id]);
            $category = $categories[0];
            $imagen_category = $category->imagen;
            DB::delete('CALL sp_delete_categoria(?)', [$id]);

            if ($imagen_category) {
                if (Storage::disk('public')->exists($imagen_category)) {
                    Storage::disk('public')->delete($imagen_category);
                }
            }
            return redirect()->route('administrator.category.index')->with('Success', 'Categoría eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('administrator.category.index')
                    ->with('Error', 'No se puede eliminar la categoría porque está relacionada con la tabla productos.');
            }
            return redirect()->route('administrator.category.index')
                ->with('Error', 'Ocurrió un error al eliminar la categoría: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('administrator.category.index')
                ->with('Error', 'Ocurrió un error al eliminar la categoría: ' . $e->getMessage());
        }
    }

    public function status(Request $request, string $id)
    {
        try {
              // Llamar al SP para habilitar o deshabilitar la categoría
            DB::update('CALL sp_status_categoria(?)', [$id]);

            return redirect()->route('administrator.category.index')->with('Success', 'Categoría actualizada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('administrator.category.index')->with('Error', 'Ocurrió un error al actualizar la categoría: ' . $e->getMessage());
        }
    }
}
