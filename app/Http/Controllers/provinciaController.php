<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class provinciaController extends Controller
{
    //controlador provincia

    public function index(){
        $datos=DB::select('select p.idprovincia, p.nombre,p.iddepartamento,d.nombre as nombre_departamento
                            from provincias p
                            join departamentos d
                            on p.iddepartamento=d.iddepartamento');
        $departamentos=DB::select('select * from departamentos');
        return view('admin.provincias')->with([
            'datos'=>$datos,
            'departamentos'=>$departamentos
        ]);
    }

    public function create(Request $request)
    {
        try {
            $sql=DB::insert('insert into provincias(nombre,iddepartamento) values(?,?)',[
                $request->txtnombre,
                $request->txtdepartamento,
            ]);
        } catch (\Throwable $th) {
            $sql=0;
        }

        if($sql==true){
            return back()->with("correcto", "Provincia registrada correctamente");
        }
        else{
            return back()->with("incorrecto", "Error al registrar");
        }
    }

    public function update(Request $request){
        try {
            $sql=DB::update('update provincias set nombre=?, iddepartamento=? where idprovincia=? ',[
                $request->txtnombre,
                $request->txtdepartamento,
                $request->txtidprovincia
            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Provincia actualizada correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }


    }


    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from provincias where idprovincia=$id");
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Provincia eliminada correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }

    }
}
