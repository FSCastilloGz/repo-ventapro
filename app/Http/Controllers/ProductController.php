<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = DB::select('CALL sp_view_producto()');
        return view('product.product', compact('products')  );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = DB:: select('CALL sp_categoria_producto()');
        $presentations = DB:: select('CALL sp_unidad_medida_producto()');
        $brands = DB:: select('CALL sp_marca_producto()');
        return view('product.create_product', compact('categories', 'presentations', 'brands'));

    }

    public function create_service()
    {
        $categories = DB:: select('CALL sp_categoria_producto()');
        $presentations = DB:: select('CALL sp_unidad_medida_producto()');
        $brands = DB:: select('CALL sp_marca_producto()');
        return view('product.create_service', compact('categories', 'presentations', 'brands'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'product_name' => 'required|string|min:3|max:30|unique:productos,nombre_producto',
                    'product_description' => 'nullable|string|max:256',
                    'price' => 'required|numeric|min:0',
                    'sku' => 'required|string|min:3|max:30|unique:productos,sku',
                    'barcode' => 'nullable|string|min:3|max:30',
                    'shelf' => 'required',
                    'warehouse' => 'nullable',
                    'color' => 'nullable|string|min:3|max:30',
                    'material' => 'nullable|string|min:3|max:30',
                    'size' => 'nullable|string|min:3|max:30',
                    'style' => 'nullable|string|min:3|max:30',
                    'product_category' => 'nullable',
                    'product_brand' => 'nullable',
                    'product_presentation' => 'nullable',
                    'product_status' => 'required|boolean',

                ],
                [
                    'product_name.unique' => 'El nombre del producto ya está en uso.',
                    'sku.unique' => 'El SKU del producto ya está en uso.',

                ]
            );

                        $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado


                $imagen_product = $request->file('avatar');
                $nombre_product = $request->input('product_name');
                $descripcion_product = $request->input('product_description');
                $price_product = $request->input('price');
                $sku_product = $request->input('sku');
                $barcode_product = $request->input('barcode');
                $shelf_product = $request->input('shelf');
                $warehouse_product = $request->input('warehouse');
                $color_product = $request->input('color');
                $material_product = $request->input('material');
                $size_product = $request->input('size');
                $style_product = $request->input('style');
                $category_product = $request->input('product_category');
                $brand_product = $request->input('product_brand');
                $presentation_product = $request->input('product_presentation');
                $status_product = (int) $request->input('product_status');

                            // Validar la imagen
                if ($imagen_product) {
                    // Guardar la imagen en el storage
                    $imagen_product = $imagen_product->store('media/products', 'public');
                }

                if ($shelf_product == 0 and $status_product == 1) {
                    return redirect()->route('product.index')->with('Error', 'El producto no tiene stock de estante disponible. Cree de nuevo y ajuste el stock de estante para activar el producto.');

                } else {

                    $results =DB::select('CALL sp_insert_producto(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                        $imagen_product,
                        $nombre_product,
                        $descripcion_product,
                        $sku_product,
                        $barcode_product,
                        $shelf_product,
                        $warehouse_product,
                        $color_product,
                        $size_product,
                        $material_product,
                        $style_product,
                        $price_product,
                        $status_product,
                        0,
                        $brand_product,
                        $category_product,
                        $presentation_product,
                    ]);
                }
                
                // Llamar al SP para insertar el producto

                $fecha = date('Y-m-d');
                $lastProductoId = $results[0]->last_producto_id;
                $total_stock = $shelf_product + $warehouse_product;
                $subtotal = $total_stock * $price_product;

                $descripcion = 'Apertura de producto: Estante: ' . $shelf_product . ' Almacén: ' . $warehouse_product;


                DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $lastProductoId,
                    'Apertura',
                    $fecha,
                    $descripcion,
                    $total_stock,
                    null,
                    $total_stock,
                    $price_product,
                    $subtotal,
                    null,
                    $id_actor,
                    null,
                    null

                ]);

                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $nombre_product,
                'Producto',
                'ki-add-item',
                3,
                ]);

                $usuario = Session::get('usu');

                if ($usuario && $usuario->hasPermiso('ver_producto')) {
                    return redirect()->route('product.index')->with('Success', 'Producto creado correctamente.');
                }
                else {
                    return redirect()->route('dashboard.index')->with('Success', 'Producto creado correctamente.');
                }

        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('product.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('product.index')
                ->with('Error', 'Ocurrió un error al crear el producto: ' . $e->getMessage());
        }
    }

    public function store_service(Request $request)
    {
        try {
                // Validar la solicitud
                $request->validate([
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'product_name' => 'required|string|min:3|max:30|unique:productos,nombre_producto',
                    'product_description' => 'nullable|string|max:256',
                    'sku' => 'required|string|min:3|max:30|unique:productos,sku',
                    'barcode' => 'nullable|string|min:3|max:30',
                    'color' => 'nullable|string|min:3|max:30',
                    'material' => 'nullable|string|min:3|max:30',
                    'size' => 'nullable|string|min:3|max:30',
                    'style' => 'nullable|string|min:3|max:30',
                    'product_category' => 'nullable',
                    'product_brand' => 'nullable',
                    'product_presentation' => 'nullable',
                    'product_status' => 'required|boolean',

                ],
                [
                    'product_name.unique' => 'El nombre del producto ya está en uso.',
                    'sku.unique' => 'El SKU del producto ya está en uso.',

                ]
            );

                $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

                $imagen_product = $request->file('avatar');
                $nombre_product = $request->input('product_name');
                $descripcion_product = $request->input('product_description');
                $sku_product = $request->input('sku');
                $barcode_product = $request->input('barcode');                
                $color_product = $request->input('color');
                $material_product = $request->input('material');
                $size_product = $request->input('size');
                $style_product = $request->input('style');
                $category_product = $request->input('product_category');
                $brand_product = $request->input('product_brand');
                $presentation_product = $request->input('product_presentation');
                $status_product = (int) $request->input('product_status');

                 // Validar la imagen
                if ($imagen_product) {
                    // Guardar la imagen en el storage
                    $imagen_product = $imagen_product->store('media/products', 'public');
                }

                $results =DB::select('CALL sp_insert_producto(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $imagen_product,
                    $nombre_product,
                    $descripcion_product,
                    $sku_product,
                    $barcode_product,
                    null,
                    null,
                    $color_product,
                    $size_product,
                    $material_product,
                    $style_product,
                    null,
                    $status_product,
                    1,
                    $brand_product,
                    $category_product,
                    $presentation_product,
                ]);

                $fecha = date('Y-m-d');
                $lastProductoId = $results[0]->last_producto_id;


                DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $lastProductoId,
                    'Apertura',
                    $fecha,
                    'Apertura de servicio',
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    $id_actor,
                    null,
                    null

                ]);


                DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de servicio:' . $nombre_product,
                'Producto',
                'ki-add-item',
                3,
                ]);

                $usuario = Session::get('usu');

                if ($usuario && $usuario->hasPermiso('ver_producto')) {
                    return redirect()->route('product.index')->with('Success', 'Producto creado correctamente.');
                }
                else {
                    return redirect()->route('dashboard.index')->with('Success', 'Producto creado correctamente.');
                }
            }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('product.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('product.index')
                ->with('Error', 'Ocurrió un error al crear el producto: ' . $e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $products = DB::select('CALL sp_show_producto(?)', [$id]);
            if (empty($products)) {
                return redirect()->route('product.index')->with('Error', 'Producto no encontrado.');
            }
            $product = $products[0];
            $producto_imagen = $product->imagen;
            $producto_nombre = $product->nombre_producto;
            $producto_descripcion = $product->descripcion;
            $producto_sku = $product->sku;
            $producto_codigo_barra = $product->codigo_barra;
            $producto_estante = $product->stock_estante;
            $producto_almacen = $product->stock_almacen;
            $producto_total = $product->stock_total;
            $producto_color = $product->color;
            $producto_tamano = $product->tamano;
            $producto_material = $product->material;
            $producto_estilo = $product->estilo;
            $producto_precio = $product->precio;
            $producto_estado = $product->estado;
            $producto_marca = $product->nombre_marca;
            $producto_categoria = $product->nombre_categoria;
            $producto_presentacion = $product->unidad_medida;
            $producto_servicio = $product->servicio;
            if ($producto_servicio) {
                return view('product.show_service', compact('producto_imagen', 'producto_nombre', 'producto_descripcion', 'producto_sku', 'producto_codigo_barra', 'producto_total', 'producto_color', 'producto_tamano', 'producto_material', 'producto_estilo', 'producto_estado', 'producto_marca', 'producto_categoria', 'producto_presentacion'));
            }
            else {
                return view('product.show_product', compact('producto_imagen', 'producto_nombre', 'producto_descripcion', 'producto_sku', 'producto_codigo_barra', 'producto_estante', 'producto_almacen', 'producto_total', 'producto_color', 'producto_tamano', 'producto_material', 'producto_estilo', 'producto_precio', 'producto_estado', 'producto_marca', 'producto_categoria', 'producto_presentacion'));
            }
        } catch (\Exception $e) {
            return redirect()->route('product.index')->with('Error', 'Error al obtener el producto: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $products = DB::select('CALL sp_show_producto(?)', [$id]);

            // Verificar si se obtuvo alguna noticia
            if (empty($products)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }

            $product = $products[0];
            $producto_imagen = $product->imagen;
            $producto_nombre = $product->nombre_producto;
            $producto_descripcion = $product->descripcion;
            $producto_sku = $product->sku;
            $producto_codigo_barra = $product->codigo_barra;
            $producto_estante = $product->stock_estante;
            $producto_almacen = $product->stock_almacen;
            $producto_total = $product->stock_total;
            $producto_color = $product->color;
            $producto_tamano = $product->tamano;
            $producto_material = $product->material;
            $producto_estilo = $product->estilo;
            $producto_precio = $product->precio;
            $producto_estado = $product->estado;
            $producto_marca = $product->nombre_marca;
            $producto_id_marca = $product->id_marca;
            $producto_categoria = $product->nombre_categoria;
            $producto_id_categoria = $product->id_categoria;
            $producto_presentacion = $product->unidad_medida;
            $producto_id_presentacion = $product->id_unidad_medida;
            $producto_servicio = $product->servicio;
            
            $categories = DB:: select('CALL sp_edit_categoria_producto(?)', [$producto_id_categoria]);
            $brands = DB:: select('CALL sp_edit_marca_producto(?)', [$producto_id_marca]);
            $presentations = DB:: select('CALL sp_edit_unidad_medida_producto(?)', [$producto_id_presentacion]);

            if ($producto_servicio) {
                return view('product.edit_service', compact(
                'id', 'producto_imagen', 'producto_nombre','producto_id_marca', 'producto_id_categoria', 'producto_id_presentacion',
                'producto_descripcion', 'producto_sku', 'producto_codigo_barra', 'producto_color', 'producto_tamano',
                'producto_material', 'producto_estilo', 'producto_estado',
                'producto_marca', 'producto_categoria', 'producto_presentacion', 'categories', 'brands', 'presentations'
            ));
            }
            else {
                return view('product.edit_product', compact(
                'id', 'producto_imagen', 'producto_nombre','producto_id_marca', 'producto_id_categoria', 'producto_id_presentacion',
                'producto_descripcion', 'producto_sku', 'producto_codigo_barra', 'producto_estante',
                'producto_almacen', 'producto_total', 'producto_color', 'producto_tamano',
                'producto_material', 'producto_estilo', 'producto_precio', 'producto_estado',
                'producto_marca', 'producto_categoria', 'producto_presentacion', 'categories', 'brands', 'presentations'
            ));
            }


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
            // Validar la solicitud
            $request->validate([
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'product_name' => 'required|string|min:3|max:30|unique:productos,nombre_producto,' . $id . ',id_producto',
                'product_description' => 'nullable|string|max:256',
                'price' => 'required|numeric|min:0',
                'sku' => 'required|string|min:3|max:30|unique:productos,sku,'  . $id . ',id_producto',
                'barcode' => 'nullable|string|min:3|max:30',
                'shelf' => 'required',
                'warehouse' => 'nullable',
                'color' => 'nullable|string|min:3|max:30',
                'material' => 'nullable|string|min:3|max:30',
                'size' => 'nullable|string|min:3|max:30',
                'style' => 'nullable|string|min:3|max:30',
                'product_category' => 'nullable',
                'product_brand' => 'nullable',
                'product_presentation' => 'nullable',
                'product_status' => 'required|boolean',

            ],
            [
                'product_name.unique' => 'El nombre del producto ya está en uso.',
                'sku.unique' => 'El SKU del producto ya está en uso.',

            ]
            );

            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado


            $imagen_product = $request->file('avatar');
            $nombre_product = $request->input('product_name');
            $descripcion_product = $request->input('product_description');
            $price_product = $request->input('price');
            $sku_product = $request->input('sku');
            $barcode_product = $request->input('barcode');
            $shelf_product = $request->input('shelf');
            $warehouse_product = $request->input('warehouse');
            $color_product = $request->input('color');
            $material_product = $request->input('material');
            $size_product = $request->input('size');
            $style_product = $request->input('style');
            $category_product = $request->input('product_category');
            $brand_product = $request->input('product_brand');
            $presentation_product = $request->input('product_presentation');
            $status_product = (int) $request->input('product_status');

            $products = DB::select('CALL sp_show_producto(?)', [$id]);
            $product = $products[0];
            $imagen_producto = $product->imagen;
            $stock_total_product = $product->stock_total;
            $precio_product = $product->precio;
            $stock_estante_product = $product->stock_estante;

            $removeImage = $request->input('avatar_remove');
            // Si el usuario marcó para eliminar la imagen existente
            if ($removeImage && $imagen_producto) {
                if (Storage::disk('public')->exists($imagen_producto)) {
                    Storage::disk('public')->delete($imagen_producto);
                }
                $imagen_producto = null; // ya no guardamos nada
            }
            if ($imagen_product) {
                if ($imagen_producto && Storage::disk('public')->exists($imagen_producto)) {
                    Storage::disk('public')->delete($imagen_producto);
                }
                $imagen_product = $imagen_product->store('media/products', 'public');
            }
            else {
                $imagen_product = $imagen_producto; // conservar si no hay cambios
            }


            if ($shelf_product == 0 and $status_product == 1) {
                return redirect()->route('product.index')->with('Error', 'El producto no tiene stock de estante disponible. Ajuste el stock de estante para activar el producto.');

            } else {
                // Llamar al SP para actualizar el producto
                DB::insert('CALL sp_update_producto( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $id,
                    $imagen_product,
                    $nombre_product,
                    $descripcion_product,
                    $sku_product,
                    $barcode_product,
                    $shelf_product,
                    $warehouse_product,
                    $color_product,
                    $size_product,
                    $material_product,
                    $style_product,
                    $price_product,
                    $status_product,
                    0,
                    $brand_product,
                    $category_product,
                    $presentation_product,
                ]);
            }
            

            $fecha = date('Y-m-d');
            $total_stock = $shelf_product + $warehouse_product;
            
            $subtotal = $total_stock * $price_product;
            $descripcion = 'Ajuste de producto: Estante: ' . $shelf_product . ' Almacén: ' . $warehouse_product;
            # code...
            DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                'Ajuste',
                $fecha,
                $descripcion,
                null,
                null,
                $total_stock,
                $price_product,
                $subtotal,
                null,
                $id_actor,
                null,
                null

            ]);
            
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de ' . $nombre_product,
            'Producto',
            'ki-pencil',
            2,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_producto')) {
                return redirect()->route('product.index')->with('Success', 'Producto editado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Producto editado correctamente.');
            }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('product.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('product.index')
                ->with('Error', 'Ocurrió un error al editar el producto: ' . $e->getMessage());
        }
    }

    public function update_service(Request $request, string $id)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'product_name' => 'required|string|min:3|max:30|unique:productos,nombre_producto,' . $id . ',id_producto',
                'product_description' => 'nullable|string|max:256',
                'sku' => 'required|string|min:3|max:30|unique:productos,sku,'  . $id . ',id_producto',
                'barcode' => 'nullable|string|min:3|max:30',
                'color' => 'nullable|string|min:3|max:30',
                'material' => 'nullable|string|min:3|max:30',
                'size' => 'nullable|string|min:3|max:30',
                'style' => 'nullable|string|min:3|max:30',
                'product_category' => 'nullable',
                'product_brand' => 'nullable',
                'product_presentation' => 'nullable',
                'product_status' => 'required|boolean',

            ],
            [
                'product_name.unique' => 'El nombre del producto ya está en uso.',
                'sku.unique' => 'El SKU del producto ya está en uso.',

            ]);

            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado


            $imagen_product = $request->file('avatar');
            $nombre_product = $request->input('product_name');
            $descripcion_product = $request->input('product_description');
            $sku_product = $request->input('sku');
            $barcode_product = $request->input('barcode');
            $color_product = $request->input('color');
            $material_product = $request->input('material');
            $size_product = $request->input('size');
            $style_product = $request->input('style');
            $category_product = $request->input('product_category');
            $brand_product = $request->input('product_brand');
            $presentation_product = $request->input('product_presentation');
            $status_product = (int) $request->input('product_status');

            $products = DB::select('CALL sp_show_producto(?)', [$id]);
            $product = $products[0];
            $imagen_producto = $product->imagen;
            $stock_total_product = $product->stock_total;
            $precio_product = $product->precio;
            $stock_estante_product = $product->stock_estante;

            $removeImage = $request->input('avatar_remove');
            // Si el usuario marcó para eliminar la imagen existente
            if ($removeImage && $imagen_producto) {
                if (Storage::disk('public')->exists($imagen_producto)) {
                    Storage::disk('public')->delete($imagen_producto);
                }
                $imagen_producto = null; // ya no guardamos nada
            }
            if ($imagen_product) {
                if ($imagen_producto && Storage::disk('public')->exists($imagen_producto)) {
                    Storage::disk('public')->delete($imagen_producto);
                }
                $imagen_product = $imagen_product->store('media/products', 'public');
            }
            else {
                $imagen_product = $imagen_producto; // conservar si no hay cambios
            }


                // Llamar al SP para actualizar el producto
                DB::insert('CALL sp_update_producto( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                    $id,
                    $imagen_product,
                    $nombre_product,
                    $descripcion_product,
                    $sku_product,
                    $barcode_product,
                    null,
                    null,
                    $color_product,
                    $size_product,
                    $material_product,
                    $style_product,
                    null,
                    $status_product,
                    1,
                    $brand_product,
                    $category_product,
                    $presentation_product,
                ]);

                            $fecha = date('Y-m-d');

            DB::insert('CALL sp_insert_kardex(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                'Ajuste',
                $fecha,
                'Ajuste de servicio',
                null,
                null,
                null,
                null,
                null,
                null,
                $id_actor,
                null,
                null

            ]);
                                    
            
            
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de servicio: ' . $nombre_product,
            'Producto',
            'ki-pencil',
            2,
            ]);


            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_producto')) {
                return redirect()->route('product.index')->with('Success', 'Producto editado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Producto editado correctamente.');
            }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('product.index')
                ->withErrors($e->validator)
                ->withInput();
        }
        catch (\Exception $e) {
            return redirect()->route('product.index')
                ->with('Error', 'Ocurrió un error al editar el producto: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $products = DB::select('CALL sp_show_producto(?)', [$id]);
            $product = $products[0];
            $nombre_product = $product->nombre_producto;
            $imagen_product = $product->imagen;
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            if ($imagen_product) {
                if (Storage::disk('public')->exists($imagen_product)) {
                    Storage::disk('public')->delete($imagen_product);
                }
            }
            DB::delete('CALL sp_delete_producto(?)', [$id]);
            DB::delete('CALL sp_delete_kardex(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Eliminacion de ' . $nombre_product,
            'Producto',
            'ki-trash',
            5,
            ]);

            return redirect()->route('product.index')->with('Success', 'Producto eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('product.index')
                    ->with('Error', 'No se puede eliminar el producto porque está relacionada con otras tablas');
            }
            return redirect()->route('product.index')
                ->with('Error', 'Ocurrió un error al eliminar el producto: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('product.index')
                ->with('Error', 'Ocurrió un error al eliminar el producto: ' . $e->getMessage());
        }
    }

    public function status(Request $request, string $id)
    {
        try {
            
            $products = DB::select('CALL sp_show_producto(?)', [$id]);
            $producto = $products[0];
            $nombre_producto = $producto->nombre_producto;
            $producto_stock_estante = $producto->stock_estante;
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            if ($producto_stock_estante == 0) {
                return redirect()->route('product.index')->with('Error', 'El producto no tiene stock de estante disponible. Ajuste el stock de estante antes de cambiar el estado.');

            }
            else {
                // Llamar al SP para habilitar o deshabilitar la categoría
                DB::update('CALL sp_status_producto(?)', [$id]);
                return redirect()->route('product.index')->with('Success', 'Producto actualizada correctamente.');
            }

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Edicion de ' . $nombre_producto,
            'Producto',
            'ki-pencil',
            2,
            ]);

        } catch (\Exception $e) {
            return redirect()->route('product.index')->with('Error', 'Ocurrió un error al actualizar el producto: ' . $e->getMessage());
        }
    }
}
