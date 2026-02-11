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
        <h1>Gestión de Elecciones</h1>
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

    
    <!--modal registro elecciones-->
    <div class="modal fade" id="registrarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">Registrar Elecciones</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('admin.elecciones.create')}}" method="POST">
                    @csrf
                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">Título:</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" name="txttitulo" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">Fecha:</label>
                        <input type="date" class="form-control" id="exampleInputEmail1" name="txtfecha" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">Descripción:</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" name="txtdescripcion" aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3">
                        <label for="estado" class="form-label text-black">Estado</label>
                        <select class="form-select" id="estado" name="txtestado">
                            <option value="">Seleccione</option>
                            <option value="activo" {{ old('txtestado', $item->estado ?? '') == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="inactivo" {{ old('txtestado', $item->estado ?? '') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            <option value="en_proceso" {{ old('txtestado', $item->estado ?? '') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="admin" class="form-label text-black">Tipo Elección</label>
                        <select class="form-select" id="tipoeleccion" name="txttipoeleccion">
                            <option value="">Seleccione: </option>
                            @foreach($tipoeleccion as $tipoe)
                                <option value="{{ $tipoe->idtipoeleccion }}">{{ $tipoe->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">Hora inicio:</label>
                        <input type="time" class="form-control" id="exampleInputEmail1" name="txthorainicio" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3 ">
                        <label for="exampleInputEmail1" class="form-label text-black">Hora fin:</label>
                        <input type="time" class="form-control" id="exampleInputEmail1" name="txthorafin" aria-describedby="emailHelp">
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


      <div style="display: flex; flex-wrap:wrap; gap: 20px">  <!--muestra en horixontal-->
        @foreach($datos as $e)
        <div class="card" style="width: 18rem; margin: 10px;">
          <div class="card-body">
            <h5 class="card-title">{{ $e->titulo }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">{{ $e->tipo_eleccion }}</h6>
            <p class="card-text">
              <strong>Fecha:</strong> {{ $e->fecha }}<br>
              <strong>Hora:</strong> {{ $e->horainicio }} - {{ $e->horafin }}<br>
              <strong>Descripción:</strong> {{ $e->descripcion }}<br>
            </p>
        
            <p class="card-text">
              <strong>Estado:</strong>
              @if($e->estado_calculado == 'En proceso')
                <span class="badge bg-success">{{ $e->estado_calculado }}</span>
              @elseif($e->estado_calculado == 'En espera')
                <span class="badge bg-warning text-dark">{{ $e->estado_calculado }}</span>
              @else
                <span class="badge bg-secondary">{{ $e->estado_calculado }}</span>
              @endif
            </p>
        
            @if($e->tiempo)
              <p class="card-text">
                <strong>
                  {{ $e->estado_calculado == 'En espera' ? 'Empieza en:' : 'Finaliza en:' }}
                </strong>
                {{ $e->tiempo }}
              </p>
            @endif
        
            
          </div>
        </div>
        @endforeach
      </div>

      

    <div class="table-responsive">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#registrarModal">Añadir nueva elección</button>

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                  <th scope="col">Id</th>
                  <th scope="col">Título</th>
                  <th scope="col">Fecha</th>
                  <th scope="col">Descripción</th>
                  <th scope="col">Estado</th>
                  <th scope="col">Tipo elección</th>
                  <th scope="col">Hora inicio</th>
                  <th scope="col">Hora fin</th>
                  <th>Acciones</th>
                  
                </tr>
            </thead>
            <tbody>
                @foreach($datos as $item)
                <tr>
                    <th>{{$item->ideleccion}}</th>
                    <td>{{$item->titulo}}</td>
                    <td>{{$item->fecha}}</td>
                    <td>{{$item->descripcion}}</td>
                    <td>{{$item->estado}}</td>
                    <td>{{$item->tipo_eleccion}}</td>
                    <td>{{$item->horainicio}}</td>
                    <td>{{$item->horafin}}</td>
                    <td>
                        <a href="" data-bs-toggle="modal" data-bs-target="#editarModal{{$item->ideleccion}}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                        <a href="{{route('admin.elecciones.delete',$item->ideleccion)}}" onclick="res(event,'{{route('admin.elecciones.delete',$item->ideleccion)}}')" class="btn btn-danger btn-sm "><i class="fa-solid fa-trash" ></i></a>
                    </td>

                    <!-- Modal modificar dato-->
                    <div class="modal fade" id="editarModal{{$item->ideleccion}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header"> 
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modificar datos de elección:</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('admin.elecciones.update')}}" method="POST">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Id elección:</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txtideleccion" aria-describedby="emailHelp" value="{{$item->ideleccion}}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Título:</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txttitulo" aria-describedby="emailHelp" value="{{$item->titulo}}" >
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Fecha:</label>
                                            <input type="date" class="form-control" id="exampleInputEmail1" name="txtfecha" aria-describedby="emailHelp" value="{{$item->fecha}}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Descripción:</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txtdescripcion" aria-describedby="emailHelp" value="{{$item->descripcion}}">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="estado" class="form-label text-black">Estado</label>
                                            <select class="form-select" id="estado" name="txtestado">
                                                <option value="">Seleccione</option>
                                                <option value="activo" {{ old('txtestado', $item->estado ?? '') == 'activo' ? 'selected' : '' }}>Activo</option>
                                                <option value="inactivo" {{ old('txtestado', $item->estado ?? '') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                                <option value="en_proceso" {{ old('txtestado', $item->estado ?? '') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                                            </select>
                                        </div>
                                        
                                        


                                        <div class="mb-3">
                                            <label for="admin" class="form-label text-black">Tipo elección</label>
                                            <select class="form-select" id="tipoeleccion" name="txttipoeleccion">
                                                <option value="">Seleccione: </option>
                                                @foreach($tipoeleccion as $tipoe)
                                                    <option value="{{ $tipoe->idtipoeleccion }}"
                                                        @selected($tipoe->idtipoeleccion == $item->idtipoeleccion)
                                                        >{{ $tipoe->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Hora inicio</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txthorainicio" aria-describedby="emailHelp" value="{{$item->horainicio}}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label text-black">Hora fin</label>
                                            <input type="text" class="form-control" id="exampleInputEmail1" name="txthorafin" aria-describedby="emailHelp" value="{{$item->horafin}}">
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