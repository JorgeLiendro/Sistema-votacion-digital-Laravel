<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Models\Eleccion;
use App\Models\TipoEleccion;
use App\Models\Votante;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //admin controller

    public function mostraLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $admin = Administrador::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'credenciales inválidas');
        }
        session(['admin_id' => $admin->idadministrador]);
        return redirect()->route('admin.dashboard');
    }

    public function dashboard()
    {
        if (!session('admin_id')) {
            return redirect()->route('admin.login.form')->with('error', 'Debes iniciar sesión');
        }
        $admin = Administrador::find(session('admin_id'));
        //$elecciones=Eleccion::all();
        //$eleccionSeleccionada=$request->input('ideleccion');
        //$totalElecciones = Eleccion::count();
        //$totalVotantes = Votante::count();
        //return view('admin.dashboard', compact('admin','elecciones','eleccionSeleccionada','totalElecciones','totalVotantes'));
        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->forget('admin_id');
        return redirect()->route('admin.login.form');
    }

    public function gestionarElecciones()
    {
        //dd('Entrando al método gestionarElecciones');
        if (!session('admin_id')) {
            return redirect()->route('admin.login.form')->with('error', 'Debe iniciar sesión');
        }
        return view('admin.elecciones.index');
    }


    public function dashboardElecciones()
    {
        $elecciones = Eleccion::all();
        $tipos = TipoEleccion::all();

        // Para cada elección, calculamos el tiempo restante para iniciar o finalizar
        foreach ($elecciones as $eleccion) {
            $fechaHoraInicio = Carbon::parse($eleccion->fecha->format('Y-m-d') . ' ' . $eleccion->horainicio);
            $fechaHoraFin = Carbon::parse($eleccion->fecha->format('Y-m-d') . ' ' . $eleccion->horafin);
            $now = Carbon::now();

            if ($now->lessThan($fechaHoraInicio)) {
                $eleccion->tiempo_para_inicio = $now->diffForHumans($fechaHoraInicio, ['short' => true, 'parts' => 2]);
                $eleccion->tiempo_para_fin = null;
            } elseif ($now->between($fechaHoraInicio, $fechaHoraFin)) {
                $eleccion->tiempo_para_inicio = null;
                $eleccion->tiempo_para_fin = $now->diffForHumans($fechaHoraFin, ['short' => true, 'parts' => 2]);
            } else {
                $eleccion->tiempo_para_inicio = null;
                $eleccion->tiempo_para_fin = null;
            }
        }

        //return view('admin.elecciones_dashboard', compact('elecciones','tipos'));
        return view('admin.eleccionesA', compact('elecciones', 'tipos'));
    }
}