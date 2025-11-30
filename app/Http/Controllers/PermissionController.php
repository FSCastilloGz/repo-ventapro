<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = DB::select('CALL sp_view_permiso()');
        // Obtener los roles asociados por permiso
        $rolesPorPermiso = DB::table('permisos_roles as pero')
            ->join('roles_usuarios as rous', 'pero.id_rol_usuario', '=', 'rous.id_rol_usuario')
            ->select('pero.id_permiso', 'rous.nombre_rol_usuario')
            ->get()
            ->groupBy('id_permiso');

        return view('permission.permission', compact('permissions', 'rolesPorPermiso'));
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

        public function status(Request $request, string $id)
    {
        try {
            $permissions = DB::select('CALL sp_show_permiso(?)', [$id]);
            $permission = $permissions[0];
            $nombre_permission = $permission->nombre;
            $id_actor = session('id_actor'); 

              // Llamar al SP para habilitar o deshabilitar la categoría
            DB::update('CALL sp_status_permiso(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $nombre_permission,
                'Permiso',
                'ki-pencil',
                2,
            ]);

            return redirect()->route('permission.index')->with('Success', 'Permiso actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('permission.index')->with('Error', 'Ocurrió un error al actualizar el permiso: ' . $e->getMessage());
        }
    }
}
