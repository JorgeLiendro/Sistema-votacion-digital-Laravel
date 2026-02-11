<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class tipoeleccionController extends Controller
{
    //controlador tipoeleccion

    public function index()
    {
        //$datos=DB::select("select * from tipoeleccion");
        $datos=DB::select('select tp.idtipoeleccion,tp.nombre, tp.idadministrador, a.nombre as nombre_admin
                from tipoeleccion tp
                join administradores a
                on tp.idadministrador=a.idadministrador');
        $admins=DB::select('select * from administradores');
        return view('admin.tipoeleccion')->with([
            'datos'=>$datos,
            'admins'=>$admins
        ]);

    }

    public function create(Request $request)
    {
        try {
            $sql = DB::insert("insert into tipoeleccion (nombre,idadministrador) values (?,?)", [
                $request->txtnombre,
                $request->txtadmin,
                

            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }

        if ($sql == true) {
            return back()->with("correcto", "tipoeleccion registrado correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }


    public function update(Request $request)
    {
        try {
            $sql = DB::update("update tipoeleccion set nombre=?,idadministrador=? where idtipoeleccion=?", [

                $request->txtnombre,
                $request->txtadmin,
                $request->txtidtipoeleccion

            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
            //echo $th;
        }

        if ($sql == true) {
            return back()->with("correcto", "tipoeleccion actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from tipoeleccion where idtipoeleccion=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "tipoeleccion eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }


}
