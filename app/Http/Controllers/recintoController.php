<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\FuncCall;

class recintoController extends Controller
{
    //controlador recinto

    public function index()
    {
        $datos=DB::select('select r.idrecinto,r.nombre,r.direccion,r.idmunicipio,m.nombre as nombre_municipio 
                            from recintos r 
                            join municipios m
                            on r.idmunicipio=m.idmunicipio ');
        $municipios=DB::select('select * from municipios');
        return view('admin.recintos')->with([
            'datos'=>$datos,
            'municipios'=>$municipios,
        ]);

    }

    public function create(Request $request)
    {
        try {
            $sql=DB::insert('insert into recintos(nombre,direccion,idmunicipio)values(?,?,?)',[
                $request->txtnombre,
                $request->txtdireccion,
                $request->txtmunicipio
            ]);
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Recinto registrado correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }


    public function update(Request $request)
    {
        try {
            $sql=DB::update('update recintos set nombre=?, direccion=?,idmunicipio=? where idrecinto=?',[
                $request->txtnombre,
                $request->txtdireccion,
                $request->txtmunicipio,
                $request->txtidrecinto

            ]);

            if($sql==0)
            {
                $sql=1;
            }
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Recinto actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql=DB::delete("delete from recintos where idrecinto=$id");
        } catch (\Throwable $th) {
            $sql=0;
        }

        if ($sql == true) {
            return back()->with("correcto", "Recinto eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
