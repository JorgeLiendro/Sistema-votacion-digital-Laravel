<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FaceRecognitionController extends Controller
{
    //controlador para reconocimiento facial

    public function validarRostro(Request  $request)
    {
        $imagenBase64 = $request->input('imagen_base64');

        //enviar a python
        $response = Http::post('http://127.0.0.1:5000/verificar-rostro', ['imagen' => $imagenBase64,]);

        if ($response->successful()) {
            $data = $response->json();

            if ($data['success'] ?? false) {
                //guardar nombre del votante
                session(['votante-nombre' => $data['nombre']]);

                // Redirigir a pantalla de votación
                return redirect('votar')->with('success', 'Rostro reconocido: ' . $data['nombre']);
            } else {
                return redirect()->back()->with('error', 'No se reconoció el rostro.');
            }
        }
        return redirect()->back()->with('error', 'Error en el servicio de reconocimiento facial.');
    }
}
