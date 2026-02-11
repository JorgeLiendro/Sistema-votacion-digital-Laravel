<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class EleccionesController extends Controller
{
    public function index()
    {
        
        $datos = DB::select('select e.ideleccion,e.titulo,e.fecha,e.descripcion,e.estado,e.idtipoeleccion,e.horainicio,e.horafin,tp.nombre      as                   tipo_eleccion  
                        from elecciones e 
                        join tipoeleccion tp
                        on e.idtipoeleccion=tp.idtipoeleccion');
        
        //calcular estado dinamico basado en fechay hora actual
        foreach ($datos as $e) {
            $inicio=Carbon::parse($e->fecha . ' ' . $e->horainicio);
            $fin=Carbon::parse($e->fecha . ' ' . $e->horafin);
            $ahora=Carbon::now();

            if ($ahora->lt($inicio)) {
                $e->estado_calculado='En espera';
                $e->tiempo=$ahora->diffForHumans($inicio,true);
            }
            elseif($ahora->between($inicio,$fin))
            {
                $e->estado_calculado='En proceso';
                $e->tiempo=$ahora->diffForHumans($fin,true);
            }
            else{
                $e->estado_calculado='Finalizada';
                $e->tiempo=null;
            }
                
            
        }

        $tipoeleccion = DB::select('select idtipoeleccion,nombre from tipoeleccion');
        return view('admin.eleccionesA')->with([
            'datos' => $datos,
            'tipoeleccion' => $tipoeleccion
        ]);
    }

    public function create(Request $request)
    {
        try {
            $sql = DB::insert("insert into elecciones (titulo,fecha,descripcion,estado,idtipoeleccion,horainicio,horafin) values (?,?,?,?,?,?,?)", [
                $request->txttitulo,
                $request->txtfecha,
                $request->txtdescripcion,
                $request->txtestado,
                $request->txttipoeleccion,
                $request->txthorainicio,
                $request->txthorafin,

            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }

        if ($sql == true) {
            return back()->with("correcto", "Elección registrada correctamente");
        } else {
            return back()->with("incorrecto", "Error al registrar");
        }
    }


    public function update(Request $request)
    {
        try {
            $sql = DB::update("update elecciones set titulo=?,fecha=?,descripcion=?,estado=?,idtipoeleccion=?,horainicio=?,horafin=? where ideleccion=?", [

                $request->txttitulo,
                $request->txtfecha,
                $request->txtdescripcion,
                $request->txtestado,
                $request->txttipoeleccion,
                $request->txthorainicio,
                $request->txthorafin,
                $request->txtideleccion,

            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
            //echo $th;
        }
 
        if ($sql == true) {
            return back()->with("correcto", "Elección actualizada correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from elecciones where ideleccion=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Elección eliminada correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
