<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;


class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = DB::select('CALL sp_view_rol()');
        $rolesPorPermiso = DB::table('permisos_roles as pero')
            ->join('permisos as per', 'pero.id_permiso', '=', 'per.id_permiso')
            ->select('pero.id_rol_usuario', 'per.nombre_permiso')
            ->get()
            ->groupBy('id_rol_usuario');
        return view('rol.rol', compact('roles', 'rolesPorPermiso'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rol.create_rol');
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
