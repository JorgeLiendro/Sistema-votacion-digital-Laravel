<style>
    .titulo {
        color: rgb(55, 135, 233);
    }

    .container {
        max-width: 960px;
        margin: 40px auto;
        padding: 0 15px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
        font-weight: 700;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .col-md-4 {
        flex: 1 1 300px;
        max-width: 300px;
    }

    .card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        padding: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .card-title {
        font-size: 20px;
        font-weight: 700;
        color: rgb(55, 135, 233);
        margin-bottom: 12px;
    }

    .card-text {
        font-size: 18px;
        color: #34495e;
        margin-bottom: 15px;
        min-height: 60px;
    }

    .card p {
        font-size: 14px;
        color: #555;
        margin-bottom: 8px;
    }

    .btn-primary {
        background-color: rgb(55, 135, 233);
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        color: #fff;
        cursor: pointer;
        text-align: center;
        transition: background-color 0.3s ease;
        width: auto;
        margin-top: auto;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary:hover {
        background-color: rgb(55, 135, 233);
    }
</style>

<div class="container">
    <h2 class="titulo">Elecciones Disponibles para este votante:</h2>
    @if($votante)
        <div  class="card-text" style="text-align: center; ">
            <p><strong style="color: dodgerblue">Ci:</strong>{{$votante->ci}}</p>
            <p><strong style="color: dodgerblue">Nombre completo:</strong>{{$votante->nombrecompleto}}</p>
        </div>
        
    @endif

    @if($elecciones->isEmpty())
    <p>No hay elecciones disponibles o ya ha votado en todas.</p>
    @else
    <div class="row">
        @foreach($elecciones as $eleccion)
        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $eleccion->titulo }}</h5>
                    <p class="card-text">{{ $eleccion->descripcion }}</p>
                    <p><strong>Fecha:</strong> {{ $eleccion->fecha }}</p>
                    <p><strong>Hora:</strong> {{ $eleccion->horainicio }} - {{ $eleccion->horafin }}</p>
                    <a href="{{ route('votar.mostrar', $eleccion->ideleccion) }}" class="btn btn-primary">Votar</a>
                </div>
            </div>
        </div> 
        @endforeach
    </div>
    @endif
</div>