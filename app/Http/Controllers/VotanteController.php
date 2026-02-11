<?php
//probar eso de los card aver si da son card para el votante
namespace App\Http\Controllers;

use App\Models\Candidato;
use App\Models\Eleccion;
use App\Models\Votante;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VotanteController extends Controller
{
    // LOGIN DE VOTANTE
    public function login(Request $request)
    {
        $ci = $request->input('ci');

        if (!$ci) {
            return back()->with('error', 'No se recibió ningún CI.');
        }

        $votante = Votante::find($ci);

        if (!$votante) {
            return back()->with('error', 'El CI ingresado no está registrado.');
        }

        // Guardar en sesión
        session(['votante_id' => $ci]);



        return redirect()->route('votante.elecciones');
    }

    // MOSTRAR ELECCIONES DISPONIBLES PARA ESTE VOTANTE
    public function mostrarEleccionesDisponibles()
    {
        $votanteId = session('votante_id');
        $ci=session('ci');
        //dd(session()->all());

        if (!$votanteId) {
            return redirect('/')->with('error', 'Debe ingresar su CI.');
        }
        

        $elecciones = Eleccion::where('estado', 'activo')
            ->whereDate('fecha', now()->toDateString())
            ->whereTime('horainicio', '<=', now()->toTimeString())
            ->whereTime('horafin', '>=', now()->toTimeString())
            ->whereIn('idEleccion', function ($query) use ($votanteId) {
                $query->select('ideleccion')
                    ->from('votante_eleccion')
                    ->where('ci', $votanteId)
                    ->where('ahvotado', false);
            })
            ->get();
        logger("🧠 Votante actual en sesión: $votanteId");

        $eleccionesIds = DB::table('votante_eleccion')
            ->where('ci', $votanteId)
            ->where('ahvotado', false)
            ->pluck('ideleccion');

        logger("🔍 ID de elecciones habilitadas para $votanteId: " . json_encode($eleccionesIds));

        $elecciones = Eleccion::where('estado', 'activo')
            ->whereDate('fecha', now()->toDateString())
            ->whereTime('horainicio', '<=', now()->toTimeString())
            ->whereTime('horafin', '>=', now()->toTimeString())
            // Solo para test
            //->whereTime('horafin', '>=', now()->subMinutes(60)->toTimeString())

            ->whereIn('idEleccion', $eleccionesIds)
            ->get();

        logger("📋 Elecciones encontradas: " . json_encode($elecciones));

        $votante=DB::table('votantes')
        ->where('ci',$votanteId)
        ->select('ci','nombrecompleto','habilitado')
        ->first();

        if (!$votante ||!$votante->habilitado) {
            return redirect('/')->with('error','Usted no esta habilitado para votar');
        }

        return view('users.elecciones', compact('elecciones','votante'));
    }


    // MOSTRAR BOLETA DE CANDIDATOS
    public function mostrarBoleta($idEleccion)
    {
        $ci = session('votante_id');

        if (!$ci) {
            return redirect('/')->with('error', 'Debe ingresar su CI.');
        }

        // Validar si ya votó
        $registro = DB::table('votante_eleccion')
            ->where('ci', $ci)
            ->where('ideleccion', $idEleccion)
            ->first();

        if (!$registro || $registro->ahvotado) {
            return redirect()->route('votante.elecciones')->with('error', 'No tiene autorización o ya votó.');
        }

        // Guardar sesión para la votación
        session(['id_eleccion' => $idEleccion]);

        $candidatos = Candidato::where('ideleccion', $idEleccion)->get();

        return view('users.votar', compact('ci', 'candidatos'));
    }

    // EMITIR VOTO
    public function emitirVoto(Request $request)
    {
        $ci = session('votante_id');
        $idEleccion = session('id_eleccion');
        $idcandidato = $request->input('idcandidato');

        if (!$ci || !$idcandidato || !$idEleccion) {
            return redirect('/')->with('error', 'Información incompleta.');
        }

        // Verifica si ya votó
        $registro = DB::table('votante_eleccion')
            ->where('ci', $ci)
            ->where('ideleccion', $idEleccion)
            ->first();

        if (!$registro || $registro->ahvotado) {
            return redirect('/')->with('error', 'No autorizado o ya votó.');
        }

        // Registrar voto
        DB::table('voto')->insert([
            'ci' => $ci,
            'idcandidato' => $idcandidato,
            'ideleccion' => $idEleccion,
            'fechahora' => now(),
        ]);

        // Marcar como que ya votó
        DB::table('votante_eleccion')
            ->where('ci', $ci)
            ->where('ideleccion', $idEleccion)
            ->update(['ahvotado' => true]);

        
        
        //return view('users.gracias',compact('ci','idEleccion'));
        return redirect()->route('gracias', ['ci' => $ci, 'idEleccion' => $idEleccion])
            ->with('success', 'Tu voto fue registrado con éxito.');
        // Limpiar sesión
        session()->forget(['id_eleccion']);
        //return view('users.elecciones', compact('elecciones'));
    }




    public function generarCarnet(Request $request)
    {
      //  dd($request->all()); // ← prueba temporal
        $ci=$request->input('ci');
        $idEleccion=$request->input('idEleccion');

        // Obtener datos del voto para ese votante y elección
        $voto = DB::table('voto')
            ->join('votantes', 'voto.ci', '=', 'votantes.ci')
            ->join('elecciones', 'voto.ideleccion', '=', 'elecciones.idEleccion')
            ->join('candidatos', 'voto.idcandidato', '=', 'candidatos.idcandidato')
            ->where('voto.ci', $ci)
            ->where('voto.ideleccion', $idEleccion)
            ->orderBy('voto.fechahora', 'desc')
            ->select(
                'votantes.nombrecompleto as nombre_votante',
                'votantes.ci as ci_votante',
                'votantes.foto as foto_votante', 
                'elecciones.descripcion as nombre_eleccion'
                //'candidatos.nombre as nombre_candidato'
            )
            ->first();

        if(!$voto)
        {
            return redirect()->back()->with('error','No se encontró el voto para generar carnet');

        }
        //return $this->generarCarnet($voto);
        return $this->descargarCarnet($voto);
    }

    private function descargarCarnet($voto)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.carnet', [
            'nombre' => $voto->nombre_votante,
            'ci' => $voto->ci_votante,
            'fecha' => now()->format('d/m/Y H:i'),
            'eleccion' => $voto->nombre_eleccion,
            'foto_url'=>public_path($voto->foto_votante)
            //'candidato' => $voto->nombre_candidato,
        ]);

        return $pdf->download('carnet_sufragio_' . $voto->ci_votante . '.pdf');
    }
}