<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PresentationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $presentations = DB::select('CALL sp_view_unidad_medida()');
        return view('presentation.presentation', compact('presentations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('presentation.create_presentation');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'presentation_name' => 'required|string|min:3|max:30|unique:unidades_medidas,unidad_medida',
                'acronym_name' => 'nullable|string|min:1|max:10',
                'presentation_description' => 'nullable|string|max:256',
                'presentation_status' => 'required|boolean',
            ], [
                'presentation_name.unique' => 'El nombre de la unidad de medida ya está en uso.',
            ]);
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado

            $nombre_presentacion = $request->input('presentation_name');
            $acronimo_presentacion = $request->input('acronym_name');
            $descripcion_presentacion = $request->input('presentation_description');
            $estado_presentacion = (int) $request->input('presentation_status');

            DB::insert('CALL sp_insert_unidad_medida(?, ?, ?, ?)', [
                $nombre_presentacion,
                $acronimo_presentacion,
                $descripcion_presentacion,
                $estado_presentacion,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
            $id_actor,
            'Creacion de ' . $nombre_presentacion,
            'Presentacion',
            'ki-add-item',
            3,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_presentacion')) {
                return redirect()->route('presentation.index')->with('Success', 'Presentación creada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Presentación creada correctamente.');
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('presentation.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('presentation.index')
                ->with('Error', 'Error al crear la presentación: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $presentations = DB::select('CALL sp_show_unidad_medida(?)', [$id]);
            if (empty($presentations)) {
                return redirect()->route('presentation.index')
                    ->with('Error', 'Presentación no encontrada.');
            }
            $presentation = $presentations[0];
            $nombre_presentacion = $presentation->unidad_medida;
            $acronimo_presentacion = $presentation->sigla;
            $descripcion_presentacion = $presentation->descripcion;
            $estado_presentacion = $presentation->estado;

            return view('presentation.show_presentation', compact(
                'nombre_presentacion',
                'acronimo_presentacion',
                'descripcion_presentacion',
                'estado_presentacion'
            ));
        } catch (\Exception $e) {
            return redirect()->route('presentation.index')
                ->with('Error', 'Error al mostrar la presentación: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $presentations = DB::select('CALL sp_show_unidad_medida(?)', [$id]);
        if (empty($presentations)) {
            return redirect()->route('presentation.index')
                ->with('Error', 'Presentación no encontrada.');
        }
        $presentation = $presentations[0];
        $nombre_presentacion = $presentation->unidad_medida;
        $acronimo_presentacion = $presentation->sigla;
        $descripcion_presentacion = $presentation->descripcion;
        $estado_presentacion = $presentation->estado;
        return view('presentation.edit_presentation', compact(
            'id',
            'nombre_presentacion',
            'acronimo_presentacion',
            'descripcion_presentacion',
            'estado_presentacion'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'presentation_name' => 'required|string|min:3|max:30|unique:unidades_medidas,unidad_medida,' . $id . ',id_unidad_medida',
                'acronym_name' => 'nullable|string|min:1|max:10',
                'presentation_description' => 'nullable|string|max:256',
                'presentation_status' => 'required|boolean',
            ], [
                'presentation_name.unique' => 'El nombre de la unidad de medida ya está en uso.',
            ]);
            $id_actor = session('id_actor'); // Suponiendo que el id del actor es el id del usuario autenticado
            $nombre_presentacion = $request->input('presentation_name');
            $acronimo_presentacion = $request->input('acronym_name');
            $descripcion_presentacion = $request->input('presentation_description');
            $estado_presentacion = (int) $request->input('presentation_status');

            DB::update('CALL sp_update_unidad_medida(?, ?, ?, ?, ?)', [
                $id,
                $nombre_presentacion,
                $acronimo_presentacion,
                $descripcion_presentacion,
                $estado_presentacion,
            ]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $nombre_presentacion,
                'Presentacion',
                'ki-pencil',
                2,
            ]);
            $usuario = Session::get('usu');

            if ($usuario && $usuario->hasPermiso('ver_presentacion')) {
                return redirect()->route('presentation.index')->with('Success', 'Presentación actualizada correctamente.');
            }
            else {
                return redirect()->route('dashboard.index')->with('Success', 'Presentación actualizada correctamente.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('presentation.index')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->route('presentation.index')
                ->with('Error', 'Error al actualizar la presentación: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $id_actor = session('id_actor'); 
            $presentations = DB::select('CALL sp_show_unidad_medida(?)', [$id]);
            if (empty($presentations)) {
                return redirect()->route('presentation.index')
                    ->with('Error', 'Presentación no encontrada.');
            }
            $presentation = $presentations[0];
            $nombre_presentacion = $presentation->unidad_medida;

            DB::delete('CALL sp_delete_unidad_medida(?)', [$id]);

            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Eliminacion de ' . $nombre_presentacion,
                'Presentacion',
                'ki-trash',
                5,
            ]);

            return redirect()->route('presentation.index')->with('Success', 'Presentación eliminada correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de restricción de clave foránea (relación con otras tablas)
            if ($e->getCode() == '23000') {
                return redirect()->route('presentation.index')
                    ->with('Error', 'No se puede eliminar la presentacion porque está relacionada con la tabla productos.');
            }
            return redirect()->route('presentation.index')
                ->with('Error', 'Ocurrió un error al eliminar la categoría: ' . $e->getMessage());
        }  catch (\Exception $e) {
            return redirect()->route('presentation.index')
                ->with('Error', 'Error al eliminar la presentación: ' . $e->getMessage());
        }
    }

    public function status(string $id)
    {
        try {
            $presentations = DB::select('CALL sp_show_unidad_medida(?)', [$id]);
            $id_actor = session('id_actor'); 

            if (empty($presentations)) {
                return redirect()->route('presentation.index')
                    ->with('Error', 'Presentación no encontrada.');
            }
            $presentation = $presentations[0];
            $nombre_presentacion = $presentation->unidad_medida;
            
            DB::update('CALL sp_status_unidad_medida(?)', [$id]);
            DB::insert('CALL sp_insert_registro(?, ?, ?, ?, ?)', [
                $id_actor,
                'Edicion de ' . $nombre_presentacion,
                'Presentacion',
                'ki-pencil',
                2,
            ]);
            return redirect()->route('presentation.index')->with('Success', 'Estado de la presentación actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('presentation.index')
                ->with('Error', 'Error al cambiar el estado de la presentación: ' . $e->getMessage());
        }
    }
}
