<?php

namespace App\Http\Controllers;
 
use App\Models\Votante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VotantesController extends Controller
{
    public function index()
    {
        $datos=DB::select('select v.ci,v.nombrecompleto,v.foto,v.habilitado,v.fechanac,
                            v.idgenero,
                            v.idrecinto,
                            v.idmunicipio,
                            v.idprovincia,
                            v.iddepartamento,
                            v.idmesa,
                            g.descripcion as nombre_genero,
                            r.nombre as nombre_recinto,
                            m.nombre as nombre_municipio,
                            p.nombre as nombre_provincia,
                            d.nombre as nombre_departamento,
                            me.numero as numero_mesa

                            from votantes v 
                            join generos g
                            on v.idgenero=g.idgenero
                            join recintos r 
                            on v.idrecinto=r.idrecinto
                            join municipios m
                            on v.idmunicipio= m.idmunicipio
                            join provincias p
                            on v.idprovincia = p.idprovincia
                            join departamentos d
                            on v.iddepartamento= d.iddepartamento
                            join mesas me 
                            on v.idmesa=me.idmesa');

        $generos=DB::select('select idgenero,descripcion from generos');
        $recintos=DB::select('select idrecinto,nombre from recintos');
        $municipios=DB::select('select idmunicipio,nombre from municipios');
        $provincias=DB::select('select idprovincia,nombre from provincias');
        $departamentos=DB::select('select iddepartamento,nombre from departamentos');
        $mesas=DB::select('select idmesa,numero from mesas');

        return view('admin.votantes')->with([
            'datos'=>$datos,
            'generos'=>$generos,
            'recintos'=>$recintos,
            'municipios'=>$municipios,
            'provincias'=>$provincias,
            'departamentos'=>$departamentos,
            'mesas'=>$mesas,
        ]);

    }


    public function create(Request $request)
    {
        try {
            //validar sihay archivo cargado
            if ($request->hasFile('txtfoto')) {
                $file = $request->file('txtfoto');
                $nombreArchivo = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('fotos'), $nombreArchivo);    //carpeta public/logos

                $rutaFoto = 'fotos/' . $nombreArchivo;
            } else {
                $rutaFoto = null;
            }

            $sql = DB::insert("insert into votantes (ci,nombrecompleto,foto,habilitado,fechanac,idgenero,idrecinto,idmunicipio,idprovincia,iddepartamento,idmesa) values (?,?,?,?,?,?,?,?,?,?,?)", [
                $request->txtci,
                $request->txtnombrecompleto,
                $rutaFoto,
                $request->txthabilitado,
                $request->txtfecnac,
                $request->txtgenero,
                $request->txtrecinto,
                $request->txtdepartamento,
                $request->txtprovincia,
                $request->txtdepartamento,
                $request->txtmesa,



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
            //verifica si el usuario subio nueva imagen
            if ($request->hasFile('txtfoto')) {
                $file = $request->file('txtfoto');
                $nombreArchivo = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('fotos'), $nombreArchivo);
                $rutaFoto = 'fotos/' . $nombreArchivo;
            } else {
                //si no se sube nueva imagen, semantiene la anterior imagen
                $rutaFoto = $request->foto_actual;
            }

            $sql = DB::update("update votantes set nombrecompleto=?,foto=?,habilitado=?,fechanac=?,idgenero=?,idrecinto=?,idmunicipio=?,idprovincia=?,iddepartamento=?,idmesa=? where ci=?", [

                $request->txtnombrecompleto,
                $rutaFoto, 
                $request->txthabilitado,
                $request->txtfechanac,
                $request->txtgenero,
                $request->txtrecinto,
                $request->txtmunicipio,
                $request->txtprovincia,
                $request->txtdepartamento,
                $request->txtmesa,
                $request->txtci,


            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
            //echo $th;
        }

        if ($sql == true) {
            return back()->with("correcto", "votante actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from votantes where ci=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "votante eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }


    
}
