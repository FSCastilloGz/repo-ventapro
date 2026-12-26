<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id_usuario = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_usuario]);
        $user = $users[0];
        $user_id_rol_usuario = $user->id_rol_usuario;
        $roles = DB::select('CALL sp_view_rol(?)', [$user_id_rol_usuario]);
        $rolesPorPermiso = DB::table('permisos_roles as pero')
            ->join('permisos as per', 'pero.id_permiso', '=', 'per.id_permiso')
            ->select('pero.id_rol_usuario', 'per.nombre')
            ->get()
            ->groupBy('id_rol_usuario');
        return view('rol.rol', compact('roles', 'rolesPorPermiso'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = DB::select('CALL sp_active_permiso()');
        $permisosActivados = collect($permissions)->pluck('id_permiso')->toArray();
        $permisosPorNombre = DB::table('permisos')->pluck('id_permiso', 'nombre_permiso')->all();

        return view('rol.create_rol', compact('permisosActivados', 'permisosPorNombre'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $id_actor = session('id_actor');
            // Validar la solicitud
            $request->validate([
                'rol_name' => 'required|string|min:3|max:30|unique:roles_usuarios,nombre_rol_usuario',
                'permission' => 'required',
                'rol_status' => 'required|boolean',
            ],
            [
                'rol_name.unique' => 'El nombre ya está en uso.',
            ]);

            $nombre_rol = $request->input('rol_name');
            $estado_rol = (int) $request->input('rol_status');
            $permisos = $request->input('permission'); // array de IDs


            // Llamar al SP para insertar la categoría
            $results = DB::select('CALL sp_insert_rol(?, ?)', [
                $nombre_rol,
                $estado_rol,
            ]);
            $var_id_rol = $results[0]->var_id_rol;
            foreach ($permisos as $idPermiso) {
                DB::statement("CALL sp_insertar_permiso_rol(?, ?)", [$var_id_rol, $idPermiso]);
            }

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $nombre_rol,
                'Rol',
                'ki-add-item',
                3,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_rol')) {
            return redirect()->route('rol.index')->with('Success', 'Rol creada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Rol creada correctamente.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('rol.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('rol.index')
                ->with('Error', 'Ocurrió un error al crear el rol: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $roles = DB::select('CALL sp_show_roles_usuarios(?)', [$id]);

            // Verificar si se obtuvo alguna noticia
            if (empty($roles)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }

            $rol = $roles[0];

            $nombre_rol_usuario_rol = $rol->nombre_rol_usuario;
            $estado_rol = $rol->estado;

            // 2. Obtener permisos asignados usando el SP
            $resultado = DB::select("CALL sp_show_permisos_rol(?)", [$id]);

            // 3. Convertir resultado a array de IDs
            $permisosAsignados = collect($resultado)->pluck('id_permiso')->toArray();
            $permisosPorNombre = DB::table('permisos')->pluck('id_permiso', 'nombre_permiso')->all();

            return view('rol.show_rol', compact(
                'nombre_rol_usuario_rol',
                'estado_rol',
                'permisosAsignados',
                'permisosPorNombre',
                'id'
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
                $roles = DB::select('CALL sp_show_roles_usuarios(?)', [$id]);
                $permissions = DB::select('CALL sp_active_permiso()');
                $permisosActivados = collect($permissions)->pluck('id_permiso')->toArray();


                // Verificar si se obtuvo alguna noticia
                if (empty($roles)) {
                    return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
                }

                $rol = $roles[0];

                $nombre_rol_usuario_rol = $rol->nombre_rol_usuario;
                $estado_rol = $rol->estado;

                // 2. Obtener permisos asignados usando el SP
                $resultado = DB::select("CALL sp_show_permisos_rol(?)", [$id]);

                // 3. Convertir resultado a array de IDs
                $permisosAsignados = collect($resultado)->pluck('id_permiso')->toArray();
                $permisosPorNombre = DB::table('permisos')->pluck('id_permiso', 'nombre_permiso')->all();

                return view('rol.edit_rol', compact(
                    'nombre_rol_usuario_rol',
                    'estado_rol',
                    'permisosAsignados',
                    'permisosActivados',
                    'permisosPorNombre',
                    'id'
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

            $id_actor = session('id_actor');
            // Validar la solicitud
            $request->validate([
                'rol_name' => 'required|string|min:3|max:50|unique:roles_usuarios,nombre_rol_usuario,' . $id . ',id_rol_usuario',
                'permission' => 'required',
                'rol_status' => 'required|boolean',
            ],
            [
                'rol_name.unique' => 'El nombre ya está en uso.',
            ]);

            $nombre_rol = $request->input('rol_name');
            $estado_rol = (int) $request->input('rol_status');
            $permisos = $request->input('permission'); // array de IDs


            // Llamar al SP para insertar la categoría
            $results = DB::select('CALL sp_update_rol(?, ? , ?)', [
                $id,
                $nombre_rol,
                $estado_rol,
            ]);

            DB::statement('CALL sp_delete_permiso_rol(?)', [$id]);

            foreach ($permisos as $idPermiso) {
                DB::statement("CALL sp_insertar_permiso_rol(?, ?)", [$id, $idPermiso]);
            }

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $nombre_rol,
                'Rol',
                'ki-pencil',
                2,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_rol')) {
            return redirect()->route('rol.index')->with('Success', 'Rol actualizada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Rol actualizada correctamente.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('rol.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('rol.index')
                ->with('Error', 'Ocurrió un error al crear el rol: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $id_actor = session('id_actor');
            $roles = DB::select('CALL sp_show_roles_usuarios(?)', [$id]);
            // Verificar si se obtuvo alguna noticia
            if (empty($roles)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }
            $rol = $roles[0];

            $nombre_rol_usuario_rol = $rol->nombre_rol_usuario;
            DB::delete('CALL sp_delete_permiso_rol(?)', [$id]);
            DB::delete('CALL sp_delete_rol(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Eliminacion de ' . $nombre_rol_usuario_rol,
                'Rol',
                'ki-trash',
                5,
            ]);

            return redirect()->route('rol.index')->with('Success', 'Rol eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('rol.index')
                    ->with('Error', 'No se puede eliminar el rol porque está relacionada con la tabla productos.');
            }
            return redirect()->route('rol.index')
                ->with('Error', 'Ocurrió un error al eliminar el rol: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('rol.index')
                ->with('Error', 'Ocurrió un error al eliminar el rol: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function status(Request $request, string $id)
    {
        try {
            $id_actor = session('id_actor');
            $roles = DB::select('CALL sp_show_roles_usuarios(?)', [$id]);
            // Verificar si se obtuvo alguna noticia
            if (empty($roles)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }
            $rol = $roles[0];

            $nombre_rol_usuario_rol = $rol->nombre_rol_usuario;

              // Llamar al SP para habilitar o deshabilitar la categoría
            DB::update('CALL sp_status_rol(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Eliminacion de ' . $nombre_rol_usuario_rol,
                'Rol',
                'ki-pencil',
                2,
            ]);

            return redirect()->route('rol.index')->with('Success', 'Rol actualizada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('rol.index')->with('Error', 'Ocurrió un error al actualizar el rol: ' . $e->getMessage());
        }
    }

}
