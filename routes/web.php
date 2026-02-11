<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResultadosController;
use App\Http\Controllers\VotantesController;
use App\Http\Controllers\EleccionesController;
use App\Http\Controllers\CandidatosController;
use App\Http\Controllers\departamentoController;
use App\Http\Controllers\ReportessController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\generoController;
use App\Http\Controllers\mesaController;
use App\Http\Controllers\municipioController;
use App\Http\Controllers\partidoController;
use App\Http\Controllers\provinciaController;
use App\Http\Controllers\recintoController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\tipoeleccionController;
use App\Http\Controllers\VotanteController;
use App\Http\Controllers\votanteeleccionController;
use App\Models\Candidato;
use FontLib\Table\Type\name;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;    
// Este archivo define las rutas web de la aplicación Laravel.
// Aquí se definen las rutas que responden a las solicitudes HTTP y se vinculan a controladores o vistas.

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/resultados', [ResultadosController::class, 'index']);
Route::get('/resultados/datos', [ResultadosController::class, 'datos']);

//rutas administadores
Route::get('/Admin/login', [AdminController::class, 'mostraLogin'])->name('admin.login.form');
Route::post('/Admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::get('/Admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/Admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::get('/Admin/elecciones', [AdminController::class, 'gestionarElecciones'])->name(('admin.elecciones'));

Route::get('/eleccionesA', [AdminController::class, 'dashboardElecciones'])->name('admin.elecciones');

//de aqui para abajo arreglado, de aqui para arriba ver

//cuando alguien visite la raíz (/), muestre la vista llamada bienvenida.
Route::get('/', function () {
    return view('users.Bienvenida'); //modificado
});



Route::post('/login', [VotanteController::class,'login']);
//Route::get('/elecciones',[VotanteController::class, 'mostrarEleccionesDisponibles'])->name('votante.elecciones');
//ruta para la votación
//Route::get('/votar',[VotanteController::class,'mostrarBoleta']);
Route::get('/votar/{idEleccion}', [VotanteController::class, 'mostrarBoleta'])->name('votar.mostrar');

//ruta para emitir voto, se dirigira cuando el usuario emita el voto
Route::post('/emitir-voto',[VotanteController::class,'emitirVoto'])->name('votar.emitir');


//ruta de gracias
/*Route::get('/gracias',function(){
    return view('users.gracias');
});*/

Route::get('/gracias/{ci}/{idEleccion}', function ($ci, $idEleccion) {
    return view('users.gracias', compact('ci', 'idEleccion'));
})->name('gracias');

//rutas para crud de administrador

Route::get('/departamentos',function(){
    return view('admin.departamentos');
})->name('admin.departamento');

Route::get('/tipo-eleccion',function(){
    return view('admin.tipoeleccion');
})->name('admin.tipoeleccion');

Route::get('/provincias',function(){
    return view('admin.provincias');
})->name('admin.provincias');

Route::get('/municipios',function(){
    return view('admin.municipios');
})->name('admin.municipios');

Route::get('/recintos',function(){
    return view('admin.recintos');
})->name('admin.recintos');

Route::get('/mesas',function(){
    return view('admin.mesas');
})->name('admin.mesas');

Route::get('/partidos-politicos',function(){
    return view('admin.partidopolitico');
})->name('admin.partidopolitico');

Route::get('/generos',function(){
    return view('admin.genero');
})->name('admin.genero');

Route::get('/votante-elecciones',function(){
    return view('admin.votanteeleccion');
})->name('admin.votanteeleccion');

//rutas para tipoeleccion
Route::get('/tipo-eleccion',[tipoeleccionController::class,'index'])->name('admin.tipoeleccion');
Route::post('/tipo-eleccion',[tipoeleccionController::class,'create'])->name('admin.tipoeleccion.create');
Route::post('/modificar-tipo-eleccion', [tipoeleccionController::class, 'update'])->name('admin.tipoeleccion.update');
Route::get('/eliminar-tipo-eleccion/{id}', [tipoeleccionController::class, 'delete'])->name('admin.tipoeleccion.delete');


//rutas para departamentos
Route::get('/departamentos',[departamentoController::class,'index'])->name('admin.departamentos');
Route::post('/departamentos',[departamentoController::class,'create'])->name('admin.departamentos.create');
Route::post('/modificar-departamento',[departamentoController::class,'update'])->name('admin.departamentos.update');
Route::get('/eliminar-departamento/{id}',[departamentoController::class,'delete'])->name('admin.departamentos.delete');

//rutas para provincias
Route::get('/provincias',[provinciaController::class,'index'])->name('admin.provincias');
Route::post('/provincias',[provinciaController::class,'create'])->name('admin.provincias.create');
Route::post('/modificar-provincia',[provinciaController::class,'update'])->name('admin.provincias.update');
Route::get('/eliminar-provincia/{id}',[provinciaController::class,'delete'])->name('admin.provincias.delete');

//rutas para municipios
Route::get('/municipios',[municipioController::class,'index'])->name('admin.municipios');
Route::post('/municipios',[municipioController::class,'create'])->name('admin.municipios.create');
Route::post('/modificar-municipio',[municipioController::class,'update'])->name('admin.municipios.update');
Route::get('/eliminar-municipio/{id}',[municipioController::class,'delete'])->name('admin.municipios.delete');

//ruta para recintos
Route::get('/recintos',[recintoController::class,'index'])->name('admin.recintos');
Route::post('/recintos',[recintoController::class,'create'])->name('admin.recintos.create');
Route::post('modificar-recinto',[recintoController::class,'update'])->name('admin.recintos.update');
Route::get('eliminar-recinto/{id}',[recintoController::class,'delete'])->name('admin.recintos.delete');

//rutas para mesas
Route::get('/mesas', [mesaController::class, 'index'])->name('admin.mesas');
Route::post('/mesas', [mesaController::class, 'create'])->name('admin.mesas.create');
Route::post('modificar-mesa', [mesaController::class, 'update'])->name('admin.mesas.update');
Route::get('eliminar-mesa/{id}', [mesaController::class, 'delete'])->name('admin.mesas.delete');

//rutas para generos
Route::get('/generos', [generoController::class, 'index'])->name('admin.genero');
Route::post('/generos', [generoController::class, 'create'])->name('admin.genero.create');
Route::post('modificar-genero', [generoController::class, 'update'])->name('admin.genero.update');
Route::get('eliminar-genero/{id}', [generoController::class, 'delete'])->name('admin.genero.delete');

//rutas para partido
Route::get('/partidos', [partidoController::class, 'index'])->name('admin.partidopolitico');
Route::post('/partidos', [partidoController::class, 'create'])->name('admin.partidopolitico.create');
Route::post('modificar-partido', [partidoController::class, 'update'])->name('admin.partidopolitico.update');
Route::get('eliminar-partido/{id}', [partidoController::class, 'delete'])->name('admin.partidopolitico.delete');

//ruta para votanteleccion

Route::get('/votanteeleccion', [votanteeleccionController::class, 'index'])->name('admin.votanteeleccion');
Route::post('/votanteeleccion', [votanteeleccionController::class, 'create'])->name('admin.votanteeleccion.create');
Route::post('modificar-votanteeleccion', [votanteeleccionController::class, 'update'])->name('admin.votanteeleccion.update');
Route::get('eliminar-votanteeleccion/{id}', [votanteeleccionController::class, 'delete'])->name('admin.votanteeleccion.delete');

//ruta para votantes

Route::get('/votantes', [VotantesController::class, 'index'])->name('admin.votantes');
Route::post('/votantes', [VotantesController::class, 'create'])->name('admin.votantes.create');
Route::post('/modificar-votantes', [VotantesController::class, 'update'])->name('admin.votantes.update');
Route::get('/eliminar-votantes/{ci}', [VotantesController::class, 'delete'])->name('admin.votantes.delete');

//elecciones
Route::get('/eleccionesA', [EleccionesController::class, 'index'])->name('admin.elecciones');
Route::post('/eleccionesA', [EleccionesController::class, 'create'])->name('admin.elecciones.create');
Route::post('/modificar-eleccionesA', [EleccionesController::class, 'update'])->name('admin.elecciones.update');
Route::get('/eliminar-eleccionesA/{id}', [EleccionesController::class, 'delete'])->name('admin.elecciones.delete');

//candidatos
Route::get('/candidatos', [CandidatosController::class, 'index'])->name('admin.candidatos');
Route::post('/candidatos', [CandidatosController::class, 'create'])->name('admin.candidatos.create');
Route::post('/modificar-candidato',[CandidatosController::class,'update'])->name('admin.candidatos.update');
Route::get('/eliminar-candidato/{id}', [CandidatosController::class, 'delete'])->name('admin.candidatos.delete');

//rutas de validacion facial
Route::post('/validar-rostro', [FaceRecognitionController::class, 'validarRostro']);

Route::get('/elecciones', [VotanteController::class, 'mostrarEleccionesDisponibles'])->name('votante.elecciones');


//ruta de generar carnet

Route::post('/votante/generar-carnet',[VotanteController::class, 'generarCarnet'])->name('votante.generarcarnet');

//reportes
Route::get('/reportes', [ReportesController::class, 'index']);
Route::get('/reportes/votantes', [ReportesController::class, 'votantesPDF'])->name('reportes.votantes');




//1/10/25
//http://127.0.0.1:8000/Admin/login    : ruta para admin, email:martin@gmail.com, contraseña:123