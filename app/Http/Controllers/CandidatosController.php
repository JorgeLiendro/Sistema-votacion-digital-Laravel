<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CandidatosController extends Controller
{
    public function index()
    {
        $datos = DB::select('select c.idcandidato,c.nombre,c.foto,c.idpartido,p.nombre as nombre_partido, c.ideleccion, e.titulo as nombre_eleccion
                            from candidatos c 
                            join elecciones e
                            on c.ideleccion=e.ideleccion
                            join partidos p 
                            on c.idpartido=p.idpartido');
        $partidos=DB::select('select idpartido, nombre from partidos');
        $elecciones=DB::select('select ideleccion, titulo from elecciones');
        return view('admin.candidatos')->with([
            'datos'=>$datos,
            'partidos'=>$partidos,
            'elecciones'=>$elecciones,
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

            $sql = DB::insert('insert into candidatos(nombre,foto,idpartido,ideleccion) values(?,?,?,?)', [
                $request->txtnombre,
                $rutaFoto,
                $request->txtpartido,
                $request->txteleccion,

            ]);
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Candidato registrado correctamente");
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

            $sql = DB::update('update candidatos set nombre=?,foto=?,idpartido=?,ideleccion=? where idcandidato=?', [
                $request->txtnombre,
                $rutaFoto,
                $request->txtpartido,
                $request->txteleccion,
                $request->txtidcandidato,
            ]);
            if ($sql == 0) {
                $sql = 1;
            }
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Candidato actualizado correctamente");
        } else {
            return back()->with("incorrecto", "Error al actualizar");
        }
    }

    public function delete($id)
    {
        try {
            $sql = DB::delete("delete from candidatos where idcandidato=$id");
        } catch (\Throwable $th) {
            $sql = 0;
        }
        if ($sql == true) {
            return back()->with("correcto", "Candidato eliminado correctamente");
        } else {
            return back()->with("incorrecto", "Error al eliminar");
        }
    }
}
