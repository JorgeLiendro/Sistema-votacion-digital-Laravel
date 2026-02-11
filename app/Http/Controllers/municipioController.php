<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class municipioController extends Controller
{
    //controlador municipio

    public function index()
    {
        $datos=DB::select('select m.idmunicipio,m.nombre, m.idprovincia,p.nombre as nombre_provincia 
                            from municipios m 
                            join provincias p
                            on m.idprovincia=p.idprovincia');
        $provincias=DB::select('select * from provincias');
        return view('admin.municipios')->with([
            'datos'=>$datos,
            'provincias'=>$provincias
        ]);
    }


    public function create(Request $request)
    {
        try {
            $sql=DB::insert('insert into municipios (nombre, idprovincia) values(?,?)',[
                $request->txtnombre,
                $request->txtprovincia,
            ]);
        } catch (\Throwable $th) {
            $sql=0;
        }

        if($sql==true)
        {
            return back()->with("correcto", "Municipio registrada correctamente");
        }
        else{
            return back()->with("incorrecto", "Error al registrar");
        }
    }

    public function update(Request $request)
    {
        try {
            $sql=DB::update('update municipios set nombre=?, idprovincia=? where idmunicipio=?',[
                $request->txtnombre,
                $request->txtprovincia,
                $request->txtidmunicipio
            ]);

            if($sql==0)
            {
                $sql=1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Municipio actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }


    }

    public function delete($id)
    {
        try {
            $sql=DB::delete("delete from municipios where idmunicipio=$id");
        } catch (\Throwable $th) {
            $sql=0;
        }

        if ($sql == true) {
            return back()->with("correcto", "Municipio eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
