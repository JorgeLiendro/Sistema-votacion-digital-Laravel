<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class mesaController extends Controller
{
    //controlador mesa
    public function index()
    {
        $datos = DB::select('select m.idmesa,m.numero,m.idrecinto,r.nombre as nombre_recinto 
                            from mesas m 
                            join recintos r
                            on m.idrecinto=r.idrecinto');
        $recintos = DB::select('select * from recintos');
        return view('admin.mesas')->with([
            'datos' => $datos,
            'recintos' => $recintos,
        ]);
    }


    public function create(Request $request)
    {
        try {
            $sql = DB::insert('insert into mesas (numero,idrecinto) values(?,?)', [
                $request->txtnumero,
                $request->txtrecinto,
            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }

        if ($sql == true) {
            return back()->with("correcto", "Mesa registrada correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }

    public function update(Request $request)
    {
        try {
            $sql = DB::update('update mesas set numero=?, idrecinto=? where idmesa=?', [
                $request->txtnumero,
                $request->txtrecinto,
                $request->txtidmesa
            ]);

            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Mesa actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from mesas where idmesa=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }

        if ($sql == true) {
            return back()->with("correcto", "Mesa eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
