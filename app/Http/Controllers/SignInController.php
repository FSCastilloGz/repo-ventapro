<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Models\UsuarioExtendido;
use Illuminate\Support\Facades\Auth;

class SignInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('sign-in/sign-in');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function authentication(Request $request)
    {
        // $recaptcha = $request->input('g-recaptcha-response');
        // $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        //     'secret' => '6LeRUEwrAAAAAJmCQdWv6iGKWECAhs0oO0zMha4b',
        //     'response' => $recaptcha,
        //     'remoteip' => $request->ip(),
        // ]);
        // $result = $response->json();

        // if (!($result['success'] ?? false) || ($result['score'] ?? 0) < 0.5) {
        //     return redirect()->route('signin.index')->with('notification', 'not-robot');
        // }

        $user = $request->input('user');
        $password = $request->input('password');

        // Llamada al procedimiento almacenado para obtener los datos del usuario
        try {
            $datos = DB::select('CALL sp_signin_usuario(?)', [$user]);
        } catch (\Throwable $e) {
            // Error al ejecutar el SP — registrar y devolver un mensaje genérico
            report($e);
            return redirect()->route('signin.index')->with('notification', 'denied');
        }

        // Verificar si se encontró el usuario
        if (empty($datos)) {
            // No se encontraron filas — evitar acceso a $datos[0]
            return redirect()->route('signin.index')->with('notification', 'denied');
        }

        // Ya hay por lo menos un registro
        $dato = $datos[0];
        $estado_usuario = $dato->estado;

        if ($datos) {
            if ($estado_usuario == 1) {
                // Verificar la contraseña usando Hash::check
                if (Hash::check($password, $datos[0]->contrasena)) {
                    // Login exitoso
                        $idUsuario = $datos[0]->id_usuario;
                        $permisos = DB::select('CALL sp_obtener_permisos_usuario(?)', [$idUsuario]);
                        $permisos = collect($permisos)->pluck('nombre_permiso')->toArray();
    
                        $usuario = new UsuarioExtendido();
                        $usuario->id = $idUsuario;
                        $usuario->setPermisos($permisos);
                        
    
    
                    $sessionData = [
                        'id_actor' => $datos[0]->id_usuario,
                        'usuario' => $datos[0]->usuario,
                        'imagen' => $datos[0]->imagen,
                        'rol' => $datos[0]->rol,
                        'nombre' => $datos[0]->nombre,
                        'apellido' => $datos[0]->apellido_paterno,
                        'estado' => $datos[0]->estado,
                        'permisos' => $permisos,
                        'usu' => $usuario,
    
    
                    ];
                    $request->session()->put($sessionData);
                    $fecha = now();
                    $ipUsuario = $request->ip();
                    DB::insert('CALL sp_insert_sesion(?,?,?,?,?)',[
                        $datos[0]->id_usuario,
                        $fecha,
                        null,
                        $ipUsuario,
                        null,
                    ]);
                    // Redirigir según el rol del usuario
                    // switch ($datos[0]->rol) {
                    //     case 'Administrador':
                    //         return redirect()->route('dashboard.index')->with('notification', 'success');
                    //     case 'Vendedor':
                    //         return redirect()->route('pos.index')->with('notification', 'success');
                    // }
                    return redirect()->route('dashboard.index');
    
                }
                return redirect()->route('signin.index')->with('notification', 'denied');

            }
            return redirect()->route('signin.index')->with('notification', 'baja');
        }

        // Si no se encontró el usuario o la contraseña es incorrecta
        return redirect()->route('signin.index')->with('notification', 'denied');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        $request->session()->regenerateToken();
        return redirect()->route('signin.index');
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
