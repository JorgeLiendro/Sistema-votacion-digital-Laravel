<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Votación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #3490dc;
            --secondary-color: #2779bd;
            --background-dark: #07323f;
            --background-light: #f8f9fa;
        }

        body {
            font-family: Arial, sans-serif;
            background: rgb(7, 50, 63);
            margin: 0;
        }

        .container {
            background: white;
            margin: 50px auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            max-width: 1300px;
        }

        .header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .header img {
            width: 80px;
            height: auto;
        }

        .header h1 {
            color: rgb(4, 19, 34);
            font-size: 24px;
            margin: 0;
        }

        .navegacion-principal {
            background-color: #3490dc;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            padding: 12px 0;
            border-radius: 5px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .navegacion-principal a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background 0.3s;
        }

        .navegacion-principal a:hover {
            background-color: #2779bd;
        }

        .form-label {
            color: white;
            margin-bottom: 0;
        }

        .form-select {
            width: auto;
            min-width: 150px;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 14px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(52, 144, 220, 0.1);
            border-radius: 50%;
            color: var(--primary-color);
            font-size: 30px;
        }

        .card-value {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 10px 0;
        }

        .card-label {
            font-size: 16px;
            color: #666;
            font-weight: 500;
        }

        .chart-container {
            position: relative;
            height: 120px;
            margin: 20px auto;
            width: 120px;
        }

        .card a { 
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1;
            opacity: 0;
        }

        img.foto-votante{
            width: 40px;
            height: 40px;
            object-fit: cover;
            
        }
        

        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Encabezado -->
    <div class="header">
        
        <img src="{{ asset('img/logoCircular.png') }}" alt="Logo del sistema">
        <h1>Empadronamiento de votantes</h1>
        
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </div>

    <!-- Navegación -->
    <nav class="navegacion-principal">
        <a href="/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="/resultados"><i class="fas fa-chart-bar"></i> Resultados</a>
        <a href="/votantes"><i class="fas fa-users"></i> Votantes</a>
        <a href="/eleccionesA"><i class="fas fa-vote-yea"></i> Elecciones</a>
        <a href="/candidatos"><i class="fas fa-user-tie"></i> Candidatos</a>
        <a href="/reportes"><i class="fas fa-file-alt"></i> Reportes</a>
        <div style="display: flex; align-items: center; gap: 10px;">
            <label for="mas" class="form-label">Sigue gestionando:</label>
            <select class="form-select" id="mas" name="mas" onchange="redireccionar()">
                <option value="">Seleccione</option>
                <option value="tipoeleccion">Tipo elección</option>
                <option value="departamento">Departamentos</option>
                <option value="provincia">Provincias</option>
                <option value="municipio">Municipios</option>
                <option value="recinto">Recintos</option>
                <option value="mesa">Mesas</option>
                <option value="partidopolitico">Partidos políticos</option>
                <option value="genero">Géneros</option>
                <option value="votanteeleccion">votanteelección</option>
            </select>
        </div>
    </nav>

    @if(session("correcto"))
    
    <script>
        Swal.fire({
        icon: "success",
        title: "¡Éxito!",
        text: "{{session('correcto')}}",
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Aceptar'
        });
    </script>

    @endif

    @if(session("incorrecto"))
    <script>
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: '{{ session("incorrecto") }}',
            confirmButtonColor: '#d33',
            confirmButtonText: 'Reintentar'
        });
    </script>

    @endif
    <!--aviso de eliminar-->
    <script>
        function res(e, url) {
            e.preventDefault(); // evita que el enlace se abra inmediatamente
    
            Swal.fire({
                title: '¿Estás seguro de eliminar?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>
    <!--modal registro empadronamiento-->
    <div class="modal fade" id="registrarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">Empadronar votantes</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('admin.votantes.create')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">CI:</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" name="txtci" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">Nombre completo:</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" name="txtnombrecompleto" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">foto:</label>
                        <input type="file" class="form-control" id="exampleInputEmail1" name="txtfoto" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3">
                        <label for="habilitado" class="form-label text-black">Habilitado?</label>
                        <select class="form-select" id="habilitado" name="txthabilitado" required>
                            <option value="">Seleccione:</option>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    

                    <div class="mb-3 ">
                      <label for="exampleInputEmail1" class="form-label text-black">FechaNacimiento:</label>
                      <input type="date" class="form-control" id="exampleInputEmail1" name="txtfecnac" aria-describedby="emailHelp">
                  </div>

                  <div class="mb-3">
                    <label for="admin" class="form-label text-black">Género</label>
                    <select class="form-select" id="genero" name="txtgenero">
                        <option value="">Seleccione: </option>
                        @foreach($generos as $genero)
                            <option value="{{ $genero->idgenero }}">{{ $genero->descripcion }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="admin" class="form-label text-black">Recinto</label>
                    <select class="form-select" id="recinto" name="txtrecinto">
                      <option value="">Seleccione: </option>
                        @foreach($recintos as $recinto)
                          <option value="{{ $recinto->idrecinto }}">{{ $recinto->nombre }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="admin" class="form-label text-black">Municipio:</label>
                    <select class="form-select" id="municipio" name="txtdepartamento">
                      <option value="">Seleccione: </option>
                      @foreach($municipios as $municipio)
                        <option value="{{ $municipio->idmunicipio }}">{{ $municipio->nombre }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="admin" class="form-label text-black">Provincia</label>
                    <select class="form-select" id="provincia" name="txtprovincia">
                        <option value="">Seleccione: </option>
                        @foreach($provincias as $provincia)
                            <option value="{{ $provincia->idprovincia }}">{{ $provincia->nombre }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="admin" class="form-label text-black">Departamento</label>
                    <select class="form-select" id="departamento" name="txtdepartamento">
                        <option value="">Seleccione: </option>
                        @foreach($departamentos as $departamento)
                            <option value="{{ $departamento->iddepartamento }}">{{ $departamento->nombre }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="mb-3">
                    <label for="admin" class="form-label text-black">Mesa</label>
                    <select class="form-select" id="mesa" name="txtmesa">
                        <option value="">Seleccione: </option>
                        @foreach($mesas as $mesa)
                            <option value="{{ $mesa->idmesa }}">{{ $mesa->numero }}</option>
                        @endforeach
                    </select>
                  </div>
                    
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Registrar</button>
                      </div>

                  </form>

            </div>
            
          </div>
        </div>
      </div>

    <div class="table-responsive">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#registrarModal">Añadir nuevo votante</button>

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                  <th scope="col">CI</th>
                  <th class="col">Nombre completo</th>
                  <th class="col">Foto</th>
                  <th class="col">Habilitado</th>
                  <th class="col">Fecha de nacimiento</th>
                  <th class="col">Género</th>
                  <th class="col">Recinto</th>
                  <th class="col">Municipio</th>
                  <th class="col">Provincia</th>
                  <th class="col">Departamento</th>
                  <th class="col">Mesa</th>
                  
                  <th>Acciones</th>
                  
                  
                </tr>
            </thead>
            <tbody>
                @foreach($datos as $item)
                <tr>
                    <th>{{$item->ci}}</th>
                    <td>{{$item->nombrecompleto}}</td>
                    <td>
                        @if($item->foto)
                            <img src="{{ asset($item->foto) }}" class="foto-votante">

                        @else
                        Sin foto
                        @endif
                    </td>
                    <td>{{ $item->habilitado == 1 ? 'Sí' : 'No' }}</td>
                    <td>{{$item->fechanac}}</td>
                    <td>{{$item->nombre_genero}}</td>
                    <td>{{$item->nombre_recinto}}</td>
                    <td>{{$item->nombre_municipio}}</td>
                    <td>{{$item->nombre_provincia}}</td>
                    <td>{{$item->nombre_departamento}}</td>
                    <td>{{$item->numero_mesa}}</td>
                    

                    
                    <td>
                        <a href="" data-bs-toggle="modal" data-bs-target="#editarModal{{$item->ci}}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                        <a href="{{route('admin.votantes.delete',$item->ci)}}" onclick="res(event,'{{route('admin.votantes.delete',$item->ci)}}')" class="btn btn-danger btn-sm "><i class="fa-solid fa-trash" ></i></a>
                    </td>

                    <!-- Modal modificar dato-->
                    <div class="modal fade" id="editarModal{{$item->ci}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modificar datos de votante:</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                  <div class="modal-body">
                                    <form action="{{route('admin.votantes.update')}}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">CI:</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txtci" aria-describedby="emailHelp" value="{{$item->ci}}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Nombre completo:</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txtnombrecompleto" aria-describedby="emailHelp" value="{{$item->nombrecompleto}}">
                                        </div>
                                        <div class="mb-3">
                                          <label for="exampleInputEmail1" class="form-label text-black">Foto:</label>
                                          <input type="file" class="form-control" id="exampleInputEmail1" name="txtfoto" aria-describedby="emailHelp" value="{{$item->foto}}">
                                          <input type="hidden" name="foto_actual" value="{{ $item->foto }}">
                                        </div> 

                                        <div class="mb-3">
                                            <label for="habilitado-{{ $item->ci }}" class="form-label text-black">Habilitado?</label>
                                            <select class="form-select" id="habilitado-{{ $item->ci }}" name="txthabilitado" required>
                                                <option value="">Seleccione:</option>
                                                <option value="1" @selected($item->habilitado == 1)>Sí</option>
                                                <option value="0" @selected($item->habilitado == 0)>No</option>
                                            </select>
                                        </div>

                                        
                                        <div class="mb-3">
                                          <label for="exampleInputEmail1" class="form-label text-black">Fecha nacimiento:</label>
                                          <input type="date" class="form-control" id="exampleInputEmail1" name="txtfechanac" aria-describedby="emailHelp" value="{{$item->fechanac}}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="admin" class="form-label text-black">Género:</label>
                                            <select class="form-select" id="genero" name="txtgenero">
                                              <option value="">Seleccione: </option>
                                                @foreach($generos as $genero)
                                                  <option value="{{$genero->idgenero}}"
                                                    @selected($genero->idgenero == $item->idgenero)
                                                    >{{ $genero->descripcion }}</option>
                                                @endforeach
                                            </select>
                                          </div>

                                        <div class="mb-3">
                                          <label for="admin" class="form-label text-black">Recinto:</label>
                                          <select class="form-select" id="recinto" name="txtrecinto">
                                            <option value="">Seleccione: </option>
                                              @foreach($recintos as $recinto)
                                                <option value="{{ $recinto->idrecinto }}"
                                                    @selected($recinto->idrecinto == $item->idrecinto)
                                                    >{{ $recinto->nombre }}</option>
                                              @endforeach
                                          </select>
                                        </div>

                                        <div class="mb-3">
                                          <label for="admin" class="form-label text-black">Municipio</label>
                                          <select class="form-select" id="municipio" name="txtmunicipio">
                                              <option value="">Seleccione: </option>
                                              @foreach($municipios as $municipio)
                                                  <option value="{{ $municipio->idmunicipio }}"
                                                      @selected($municipio->idmunicipio == $item->idmunicipio)
                                                  >{{ $municipio->nombre }}</option>
                                              @endforeach
                                          </select>
                                        </div>

                                        <div class="mb-3">
                                          <label for="admin" class="form-label text-black">Provincia</label>
                                          <select class="form-select" id="provincia" name="txtprovincia">
                                              <option value="">Seleccione: </option>
                                              @foreach($provincias as $provincia)
                                                  <option value="{{ $provincia->idprovincia }}"
                                                @selected($provincia->idprovincia == $item->idprovincia)
                                                >{{ $provincia->nombre }}</option>
                                              @endforeach
                                          </select>
                                        </div>

                                        <div class="mb-3">
                                          <label for="admin" class="form-label text-black">Departamento</label>
                                          <select class="form-select" id="departamento" name="txtdepartamento">
                                              <option value="">Seleccione: </option>
                                              @foreach($departamentos as $departamento)
                                                  <option value="{{ $departamento->iddepartamento }}"
                                                      @selected($departamento->iddepartamento == $item->iddepartamento)
                                                      >{{ $departamento->nombre }}</option>
                                              @endforeach
                                          </select>
                                        </div>

                                        <div class="mb-3">
                                          <label for="admin" class="form-label text-black">Mesa</label>
                                          <select class="form-select" id="mesa" name="txtmesa">
                                              <option value="">Seleccione: </option>
                                              @foreach($mesas as $mesa)
                                                  <option value="{{ $mesa->idmesa }}"
                                                      @selected($mesa->idmesa == $item->idmesa)
                                                      >{{ $mesa->numero }}</option>
                                              @endforeach
                                          </select>
                                        </div>

                                        <div class="modal-footer"> 
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            <button type="submit" class="btn btn-primary">Modificar</button>
                                        </div>
                                    </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                </tr>


                @endforeach
                
                
              </tbody>
         </table>
    </div>
    
</div>

<script>
    function redireccionar() {
        const seleccion = document.getElementById("mas").value;

        if (seleccion === "tipoeleccion") {
            window.location.href = "{{ route('admin.tipoeleccion') }}"
        } else if (seleccion === "departamento") {
            window.location.href = "{{ route('admin.departamentos') }}"
        } else if (seleccion === "provincia") {
            window.location.href = "{{ route('admin.provincias') }}"
        } else if (seleccion === "municipio") {
            window.location.href = "{{ route('admin.municipios') }}"
        } else if (seleccion === "recinto") {
            window.location.href = "{{ route('admin.recintos') }}"
        } else if (seleccion === "mesa") {
            window.location.href = "{{ route('admin.mesas') }}"
        } else if (seleccion === "partidopolitico") {
            window.location.href = "{{ route('admin.partidopolitico') }}"
        } else if (seleccion === "genero") {
            window.location.href = "{{ route('admin.genero') }}"
        } else if (seleccion === "votanteeleccion") {
            window.location.href = "{{ route('admin.votanteeleccion') }}"
        }
    }

</script>

<script src="https://kit.fontawesome.com/ae4eb16273.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>

