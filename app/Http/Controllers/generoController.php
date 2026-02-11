<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class generoController extends Controller
{
    //controlador genero

    public function index()
    {
        $datos = DB::select('select * from generos');
        return view('admin.genero')->with('datos', $datos);
    }

    public function create(Request $request)
    {
        try {
            $sql = DB::insert('insert into generos(descripcion) values(?)', [
                $request->txtdescripcion,

            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Género registrado correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }

    public function update(Request $request)
    {
        try {
            $sql = DB::update('update generos set descripcion=? where idgenero=?', [
                $request->txtdescripcion,
                $request->txtidgenero,
            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Género actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from generos where idgenero=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Género eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }

    
}
