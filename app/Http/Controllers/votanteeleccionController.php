<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class votanteeleccionController extends Controller
{
    //
    public function index()
    {
        //$datos=DB::select("select * from tipoeleccion");
        $datos = DB::select('select vt.id,vt.ci,vt.ideleccion,vt.ahvotado,e.titulo as eleccion
                            from votante_eleccion vt
                            join elecciones e
                            on vt.ideleccion =e.ideleccion');
        $elecciones = DB::select('select * from elecciones');
        $votantes=DB::select('select ci,nombrecompleto from votantes');
        
        return view('admin.votanteeleccion')->with([
            'datos' => $datos,
            'elecciones' => $elecciones,
            'votantes'=> $votantes,
            
        ]);
    }

    public function create(Request $request)
    {
        try {
            $sql = DB::insert("insert into votante_eleccion (ci,ideleccion,ahvotado) values (?,?,?)", [
                $request->txtci,
                $request->txteleccion,
                $request->txtahvotado,


            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }

        if ($sql == true) {
            return back()->with("correcto", "votante eleccion registrado correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }


    public function update(Request $request)
    {
        try {
            $sql = DB::update("update votante_eleccion set ci=?,ideleccion=? ,ahvotado=? where id=?", [

                $request->txtci,
                $request->txteleccion,
                $request->txtahvotado,
                $request->txtid,

            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
            //echo $th;
        }

        if ($sql == true) {
            return back()->with("correcto", "votanteeleccion actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from votante_eleccion where id=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "votanteeleccion eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
