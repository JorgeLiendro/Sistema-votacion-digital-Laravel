<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class partidoController extends Controller
{
    public function index()
    {
        $datos = DB::select('select * from partidos');
        return view('admin.partidopolitico')->with('datos', $datos);
    }

    public function create(Request $request)
    {
        try {

            //validar sihay archivo cargado
            if($request->hasFile('txtlogo'))
            {
                $file=$request->file('txtlogo');
                $nombreArchivo=time() . '_' .$file->getClientOriginalName();
                $file->move(public_path('logos'),$nombreArchivo);    //carpeta public/logos

                $rutaLogo='logos/' . $nombreArchivo;             
            }
            else{
                $rutaLogo=null;
            }

            $sql = DB::insert('insert into partidos(nombre,sigla,logo,descripcion) values(?,?,?,?)', [
                $request->txtnombre,
                $request->txtsigla,
                $rutaLogo,
                $request->txtdescripcion,


            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Partido registrado correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }

    public function update(Request $request)
    {
        try {
            //verifica si el usuario subio nueva imagen
            if($request->hasFile('txtlogo'))
            {
                $file=$request->file('txtlogo');
                $nombreArchivo=time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('logos'),$nombreArchivo);
                $rutaLogo = 'logos/' . $nombreArchivo;
            }
            else{
                //si no se sube nueva imagen, semantiene la anterior imagen
                $rutaLogo=$request->logo_actual;
            }

            $sql = DB::update('update partidos set nombre=?,sigla=?,logo=?,descripcion=? where idpartido=?', [
               $request->txtnombre,
               $request->txtsigla,
               $rutaLogo,
                $request->txtdescripcion,
                $request->txtidpartido,
            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Partido actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from partidos where idpartido=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Partido eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
