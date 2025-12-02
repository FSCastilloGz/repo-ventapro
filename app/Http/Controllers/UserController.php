<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id_usuario = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_usuario]);
        $user = $users[0];
        $user_id_actor = $user->id_actor;
        $users = DB::select('CALL sp_view_usuario(?)', [$user_id_actor]);
        return view('user.user', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $id_actor = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_actor]);
        $user = $users[0];
        $user_id_rol_usuario = $user->id_rol_usuario;
        $roles = DB::select('CALL sp_view_rol_usuario(?)', [$user_id_rol_usuario]);
        $employees = DB::select('CALL sp_view_active_empleado()');
        return view('user.create_user' ,compact('roles', 'employees'));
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
                'employee' => 'required',
                'name' => 'required|string|max:100|unique:usuarios,usuario',
                'confirm_password' => 'required',
                'rol' => 'required',
                'users_status' => 'required|boolean',
            ],
            [
                'name.unique' => 'El nombre de la categoría ya está en uso.',
            ]);
            $empleado_user = $request->input('employee');
            $name_user = $request->input('name');
            $confirm_password_user = Hash::make($request->input('confirm_password'));
            $estado_user = (int) $request->input('users_status');
            $rol_user = $request->input('rol');
            // Llamar al SP para insertar la categoría
            DB::insert('CALL sp_insert_usuario(?, ?, ?, ?, ?, ?)', [
                $empleado_user,
                $rol_user,
                $estado_user,
                $name_user,
                $confirm_password_user,
                1
            ]);
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Creacion de ' . $name_user,
                'Usuario',
                'ki-add-item',
                3,
            ]);

            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_usuario')) {
            return redirect()->route('user.index')->with('Success', 'Usuario creado correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Usuario creado correctamente.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('user.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('user.index')
                ->with('Error', 'Ocurrió un error al crear el usuario: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $id_actor = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_actor]);
        $user = $users[0];
        $user_id_empleado = $user->id_empleado;
        $user_id_rol_usuario = $user->id_rol_usuario;
        $employees = DB::select('CALL sp_view_empleado(?)', [$user_id_empleado]);
        
        $users = DB::select('CALL sp_show_usuario(?)', [$id]);
        // Verificar si se obtuvo alguna noticia
        if (empty($users)) {
            return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
        }
        $user = $users[0];
        $usuario_user = $user->usuario;
        $estado_user = $user->estado_us;
        $id_rol_usuario_user = $user->id_rol_usuario;
        $id_actor_user = $user->id_actor;
        $roles = DB::select('CALL sp_edit_rol_usuario(?, ?)', [$user_id_rol_usuario, $id_rol_usuario_user]);

        return view('user.show_user' ,compact('roles', 'employees',
        'usuario_user'
        ,'estado_user'
        ,'id_rol_usuario_user'
        ,'id_actor_user'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $id_actor = session('id_actor');
        $users = DB::select('CALL sp_show_usuario(?)', [$id_actor]);
        $user = $users[0];
        $user_id_empleado = $user->id_empleado;
        $user_sp_view_rol_usuario = $user->id_rol_usuario;
        $employees = DB::select('CALL sp_view_empleado(?)', [$user_id_empleado]);

        $users = DB::select('CALL sp_show_usuario(?)', [$id]);
        // Verificar si se obtuvo alguna noticia
        if (empty($users)) {
            return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
        }
        $user = $users[0];
        $usuario_user = $user->usuario;
        $estado_user = $user->estado_us;
        $id_rol_usuario_user = $user->id_rol_usuario;
        $id_actor_user = $user->id_actor;
        $roles = DB::select('CALL sp_edit_rol_usuario(?,?)', [$user_sp_view_rol_usuario, $id_rol_usuario_user]);


        return view('user.edit_user' ,compact('roles', 'employees','id',
        'usuario_user'
        ,'estado_user'
        ,'id_rol_usuario_user'
        ,'id_actor_user'));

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
                'employee' => 'required',
                'name' => 'required|string|max:100|unique:usuarios,usuario,' . $id . ',id_usuario',
                'confirm_password' => 'required',
                'rol' => 'required',
                'users_status' => 'required|boolean',
            ],
            [
                'name.unique' => 'El nombre de la categoría ya está en uso.',
            ]);

            $empleado_user = $request->input('employee');
            $name_user = $request->input('name');
            $confirm_password_user = Hash::make($request->input('confirm_password'));
            $estado_user = (int) $request->input('users_status');
            $rol_user = $request->input('rol');
            
            // Llamar al SP para insertar la categoría
            DB::insert('CALL sp_update_usuario(?, ?, ?, ?, ?, ?, ?)', [
                $empleado_user,
                $id,
                $rol_user,
                $estado_user,
                $name_user,
                $confirm_password_user,
                1
            ]);
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $name_user,
                'Usuario',
                'ki-pencil',
                2,
            ]);

                $usuario = Session::get('usu');

                if ($usuario && $usuario->hasPermiso('ver_usuario')) {
                return redirect()->route('user.index')->with('Success', 'Usuario actualizado correctamente.');
                }
                else {
                    return redirect()->route('dashboard.index')->with('Success', 'Usuario actualizado correctamente.');
                }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('user.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('user.index')
                ->with('Error', 'Ocurrió un error al crear el usuario: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $users = DB::select('CALL sp_show_usuario(?)', [$id]);
            $id_actor = session('id_actor'); 

            // Verificar si se obtuvo alguna noticia
            if (empty($users)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }
            $user = $users[0];
            $usuario_user = $user->usuario;
            DB::delete('CALL sp_delete_usuario(?)', [$id]);
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Eliminacion de ' . $usuario_user,
                'Usuario',
                'ki-trash',
                5,
            ]);
            return redirect()->route('user.index')->with('Success', 'Usuario eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('user.index')
                    ->with('Error', 'No se puede eliminar la usuario porque está relacionada con la tabla productos.');
            }
            return redirect()->route('user.index')
                ->with('Error', 'Ocurrió un error al eliminar la usuario: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('user.index')
                ->with('Error', 'Ocurrió un error al eliminar la usuario: ' . $e->getMessage());
        }
    }

    public function status(Request $request, string $id)
    {
        try {
            $id_actor = session('id_actor'); 

            $users = DB::select('CALL sp_show_usuario(?)', [$id]);
            // Verificar si se obtuvo alguna noticia
            if (empty($users)) {
                return redirect()->back()->with('Error', 'Hubo un error al cargar. El registro no existe.');
            }
            $user = $users[0];
            $usuario_user = $user->usuario;
            DB::update('CALL sp_status_usuario(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $usuario_user,
                'Usuario',
                'ki-pencil',
                2,
            ]);
            return redirect()->route('user.index')->with('Success', 'Usuario actualizada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('user.index')->with('Error', 'Ocurrió un error al actualizar el usuario: ' . $e->getMessage());
        }
    }
}
