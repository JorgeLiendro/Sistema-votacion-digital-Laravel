<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultadosController extends Controller
{
    public function index(Request $request)
    {
        $eleccionId = $request->input('ideleccion');
        $elecciones = DB::table('elecciones')->orderBy('fecha', 'desc')->get();

        $eleccion = $eleccionId
            ? DB::table('elecciones')->where('ideleccion', $eleccionId)->first()
            : DB::table('elecciones')->orderBy('fecha', 'desc')->first();

        if (!$eleccion) {
            return view('admin.resultados', [
                'tituloEleccion' => 'No hay elecciones registradas',
                'resultados' => [],
                'elecciones' => $elecciones,
                'eleccionSeleccionada' => null
            ]);
        }

        $ideleccion = $eleccion->ideleccion;
        $totalVotos = DB::table('voto')->where('ideleccion', $ideleccion)->count();

        $resultadosCandidatos = DB::table('voto as v')
            ->join('candidatos as c', 'v.idcandidato', '=', 'c.idcandidato')
            ->join('partidos as p', 'c.idpartido', '=', 'p.idpartido')
            ->select(
                'c.nombre as candidato',
                'p.nombre as partido',
                DB::raw('COUNT(v.idvoto) as votos')
            )
            ->where('v.ideleccion', $ideleccion)
            ->groupBy('c.nombre', 'p.nombre')
            ->orderByDesc('votos')
            ->get();

        $nulos = DB::table('voto')->where('ideleccion', $ideleccion)->whereNull('idcandidato')->count();
        $blancos = DB::table('voto')->where('ideleccion', $ideleccion)->where('idcandidato', 0)->count();

        $resultados = $resultadosCandidatos->map(function($item) use ($totalVotos) {
            $item->porcentaje = $totalVotos > 0 ? ($item->votos / $totalVotos) * 100 : 0;
            return $item;
        })->toArray();

        if ($nulos > 0) {
            $resultados[] = (object)[
                'candidato' => 'Votos Nulos',
                'partido' => '-',
                'votos' => $nulos,
                'porcentaje' => $totalVotos > 0 ? ($nulos / $totalVotos) * 100 : 0,
            ];
        }
        if ($blancos > 0) {
            $resultados[] = (object)[
                'candidato' => 'Votos en Blanco',
                'partido' => '-',
                'votos' => $blancos,
                'porcentaje' => $totalVotos > 0 ? ($blancos / $totalVotos) * 100 : 0,
            ];
        }

        return view('admin.resultados', [
            'tituloEleccion' => $eleccion->titulo,
            'resultados' => $resultados,
            'elecciones' => $elecciones,
            'eleccionSeleccionada' => $eleccionId
        ]);
    }

    public function datos(Request $request)
{
    $eleccionId = $request->input('ideleccion');

    $eleccion = $eleccionId
        ? DB::table('elecciones')->where('idEleccion', $eleccionId)->first()
        : DB::table('elecciones')->orderBy('fecha', 'desc')->first();

    if (!$eleccion) {
        return response()->json([
            'titulo' => 'Sin resultados',
            'datos' => [],
            'otros' => ['nulo' => 0, 'blanco' => 0]
        ]);
    }

    $ideleccion = $eleccion->idEleccion;
    $totalVotos = DB::table('voto')->where('ideleccion', $ideleccion)->count();

    $resultados = DB::table('voto as v')
        ->join('candidatos as c', 'v.idcandidato', '=', 'c.idcandidato')
        ->leftJoin('partidos as p', 'c.idpartido', '=', 'p.idpartido')
        ->select('c.nombre as candidato', 'p.nombre as partido', DB::raw('COUNT(v.idvoto) as votos'))
        ->where('v.ideleccion', $ideleccion)
        ->groupBy('c.nombre', 'p.nombre')
        ->orderByDesc('votos')
        ->get();

    $nulos = DB::table('voto')->where('ideleccion', $ideleccion)->whereNull('idcandidato')->count();
    $blancos = DB::table('voto')->where('ideleccion', $ideleccion)->where('idcandidato', 0)->count();

    $datos = $resultados->map(function ($item) use ($totalVotos) {
        return [
            'candidato' => $item->candidato,
            'partido' => $item->partido ?? '-',
            'votos' => $item->votos,
            'porcentaje' => $totalVotos > 0 ? round(($item->votos / $totalVotos) * 100, 1) : 0
        ];
    })->toArray();

    // También puedes incluir Nulos y Blancos como candidatos (opcional)
    if ($nulos > 0) {
        $datos[] = [
            'candidato' => 'Votos Nulos',
            'partido' => '-',
            'votos' => $nulos,
            'porcentaje' => $totalVotos > 0 ? round(($nulos / $totalVotos) * 100, 1) : 0
        ];
    }
    if ($blancos > 0) {
        $datos[] = [
            'candidato' => 'Votos en Blanco',
            'partido' => '-',
            'votos' => $blancos,
            'porcentaje' => $totalVotos > 0 ? round(($blancos / $totalVotos) * 100, 1) : 0
        ];
    }

    return response()->json([
        'titulo' => $eleccion->titulo,
        'datos' => $datos,
        'otros' => [
            'nulo' => $nulos,
            'blanco' => $blancos
        ]
    ]);
}



}
