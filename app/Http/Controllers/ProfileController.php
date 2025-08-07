<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        try {
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $profiles = DB::select('CALL sp_show_profile(?)', [$id_actor]);
            if (empty($profiles)) {
                return redirect()->route('dashboard.index')->with('Error', 'perfil no encontrado.');
            }
            $profile = $profiles[0];
            $estado = $profile->estado;
            $numero_documento = $profile->numero_documento;
            $nombre_documento = $profile->nombre_documento;
            $pena_imagen = $profile->pena_imagen;
            $nombre = $profile->nombre;
            $apellido_paterno = $profile->apellido_paterno;
            $apellido_materno = $profile->apellido_materno;
            $denominacion_sexo = $profile->denominacion_sexo;
            $fecha_nacimiento = $profile->fecha_nacimiento;
            $pena_correo_electronico = $profile->pena_correo_electronico;
            $cargo = $profile->cargo;
            $detalle_via = $profile->detalle_via;
            $numero = $profile->numero;
            $denominacion_via = $profile->denominacion_via;
            $denominacion_zona = $profile->denominacion_zona;
            $ubigeo = $profile->ubigeo;
            $departamento = $profile->departamento;
            $provincia = $profile->provincia;
            $distrito = $profile->distrito;
            $numero_telefono = $profile->numero_telefono;
            $operador = $profile->operador;

            return view('profile.profile', compact( 
            'estado', 
            'numero_documento', 
            'nombre_documento', 
            'pena_imagen', 
            'nombre', 
            'apellido_paterno', 
            'apellido_materno', 
            'denominacion_sexo', 
            'fecha_nacimiento', 
            'pena_correo_electronico', 
            'detalle_via', 
            'numero',
            'denominacion_via', 
            'denominacion_zona', 
            'ubigeo',
            'departamento', 
            'provincia', 
            'distrito', 
            'numero_telefono', 
            'operador', 
            'cargo',
            ));
        } catch (\Exception $e) {
            return redirect()->route('dashboard.index')->with('Error', 'Error al obtener el perfil: ' . $e->getMessage());
        }    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function setting()
    {

        try {
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $profiles = DB::select('CALL sp_show_profile(?)', [$id_actor]);
            if (empty($profiles)) {
                return redirect()->route('dashboard.index')->with('Error', 'perfil no encontrado.');
            }
            $profile = $profiles[0];
            $estado = $profile->estado;
            $numero_documento = $profile->numero_documento;
            $nombre_documento = $profile->nombre_documento;
            $pena_imagen = $profile->pena_imagen;
            $nombre = $profile->nombre;
            $apellido_paterno = $profile->apellido_paterno;
            $apellido_materno = $profile->apellido_materno;
            $denominacion_sexo = $profile->denominacion_sexo;
            $fecha_nacimiento = $profile->fecha_nacimiento;
            $pena_correo_electronico = $profile->pena_correo_electronico;
            $cargo = $profile->cargo;
            $detalle_via = $profile->detalle_via;
            $numero = $profile->numero;
            $denominacion_via = $profile->denominacion_via;
            $denominacion_zona = $profile->denominacion_zona;
            $ubigeo = $profile->ubigeo;
            $departamento = $profile->departamento;
            $provincia = $profile->provincia;
            $distrito = $profile->distrito;
            $numero_telefono = $profile->numero_telefono;
            $operador = $profile->operador;

            return view('profile.setting_profile', compact( 
            'estado', 
            'numero_documento', 
            'nombre_documento', 
            'pena_imagen', 
            'nombre', 
            'apellido_paterno', 
            'apellido_materno', 
            'denominacion_sexo', 
            'fecha_nacimiento', 
            'pena_correo_electronico', 
            'detalle_via', 
            'numero',
            'denominacion_via', 
            'denominacion_zona', 
            'ubigeo',
            'departamento', 
            'provincia', 
            'distrito', 
            'numero_telefono', 
            'operador', 
            'cargo',
            ));
        } catch (\Exception $e) {
            return redirect()->route('dashboard.index')->with('Error', 'Error al obtener el perfil: ' . $e->getMessage());
        }    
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
