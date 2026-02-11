<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $eleccionId = $request->input('ideleccion');

    // Obtener todas las elecciones para el select
    $elecciones = DB::table('elecciones')->get();

    $totalvotantes = DB::table('votantes')->count();

    $query = DB::table('elecciones');
    if ($eleccionId) {
        $query->where('ideleccion', $eleccionId);
    }

    $eleccionesFiltradas = $query->pluck('ideleccion')->toArray();
    $totalElecciones = $query->count();

        //$totalVotantes = DB::table('votantes')->count();
    if ($eleccionId) {
    // Si hay filtro, contar votantes vinculados a esa eleccionn
    $totalVotantes = DB::table('votante_eleccion')
        ->whereIn('ideleccion', $eleccionesFiltradas)
        ->count();
    } else {
    // Si no hay filtro, mostrar todos los votantes registrados
    $totalVotantes = DB::table('votantes')->count();
    }   

    $totalCandidatos = DB::table('candidatos')
        ->whereIn('ideleccion', $eleccionesFiltradas)
        ->count();

    $totalVotos = DB::table('voto')
        ->whereIn('ideleccion', $eleccionesFiltradas)
        ->count();

    $totalPartidos = DB::table('candidatos')
        ->whereIn('ideleccion', $eleccionesFiltradas)
        ->distinct('idpartido')
        ->count('idpartido');

    return view('admin.dashboard', [
        'elecciones' => $elecciones,
        'eleccionSeleccionada' => $eleccionId,
        'totalElecciones' => $totalElecciones,
        'totalVotantes' => $totalVotantes,
        'totalCandidatos' => $totalCandidatos,
        'totalPartidos' => $totalPartidos,
        'totalVotos' => $totalVotos,
        'totalvotantes'=>$totalvotantes
    ]);
}

}
