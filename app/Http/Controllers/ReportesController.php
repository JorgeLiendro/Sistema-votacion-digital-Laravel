<?php

namespace App\Http\Controllers;

//use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\PDF;


class ReportesController extends Controller
{

    public function index()
    {
        return view('admin.reportes');
    }

    public function votantesPDF()
    {
        $votantes=DB::select('select ci, nombrecompleto,habilitado from votantes');
        $pdf=PDF::loadView('pdf.pdf_votantes', ['votantes'=>$votantes]);
        return $pdf->download('votantes.pdf');
    }
}
 