<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class departamentoController extends Controller
{
    //controlador departamento

    public function index()
    {
        $datos=DB::select('select * from departamentos');
        return view('admin.departamentos')->with('datos',$datos);
    }

    public function create(Request $request)
    {
        try {
            $sql = DB::insert('insert into departamentos(nombre) values(?)', [
                $request->txtnombre,
                
            ]);
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql==true) {
            return back()->with("correcto", "Departamento registrado correctamente");
        }
        else{
            return back()->with("incorrecto", "Error al registrar");
        }
    }

    public function update(Request $request)
    {
        try {
            $sql = DB::update('update departamentos set nombre=? where iddepartamento=?', [
                $request->txtnombre,
                $request->txtiddepartamento,
            ]);
            if($sql==0)
            {
                $sql=1;
            }
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql == true) {
            return back()->with("correcto", "departamento actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql=DB::delete("delete from departamentos where iddepartamento=$id");
        } catch (\Throwable $th) {
            $sql=0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Departamento eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
