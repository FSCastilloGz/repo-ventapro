<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = DB::select('CALL sp_view_usuario()');
        return view('user.user', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = DB::select('CALL sp_view_rol_usuario()');
        $employees = DB::select('CALL sp_view_active_empleado()');
        return view('user.create_user' ,compact('roles', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud
            $request->validate([
                'employee' => 'required',
                'name' => 'required|string|max:100',
                'confirm_password' => 'required',
                'rol' => 'required',
                'users_status' => 'required|boolean',
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'category_name.unique' => 'El nombre de la categoría ya está en uso.',
            ]
        );

            $empleado_user = $request->input('employee');
            $estado_user = (int) $request->input('users_status');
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
            
            return redirect()->route('category.index')->with('Success', 'Categoría creada correctamente.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('category.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('category.index')
                ->with('Error', 'Ocurrió un error al crear la categoría: ' . $e->getMessage());
        }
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
