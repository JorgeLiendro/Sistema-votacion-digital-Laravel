<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 0;
        }

        .carnet {
            background-color: #fff;
            border: 1px solid #ccc;
            width: 320px;
            height: 200px;
            padding: 15px;
            display: flex;
            flex-direction: row;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            font-size: 13px;
        }

        .foto {
            width: 100px;
            height:90px;
            margin-right: 15px;
            border-radius: 6px;
            overflow: hidden;
            background-color: #eee;
            flex-shrink: 0;
        }

        .foto img {
            width: 100px;
            height: 90px;
            object-fit: cover;
        }

        .info {
            flex-grow: 1;
        }

        .info p {
            margin: 4px 0;
        }

        .titulo {
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
            color: #2c3e50;
            text-align: center;
        }

        .label {
            font-weight: 600;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="carnet">
        <div class="titulo">Carnet de Sufragio</div>
        <div class="foto">
            @if(!empty($foto_url))
            <img src="{{ $foto_url }}" alt="Foto Votante">
            @else
            <img src="https://via.placeholder.com/90x110?text=Sin+Foto" alt="Sin Foto">
            @endif
        </div>
        <div class="info">
            
            <p><span class="label">Nombre:</span> {{ $nombre }}</p>
            <p><span class="label">C.I:</span> {{ $ci }}</p>
            <p><span class="label">Fecha y hora de votación:</span> {{ $fecha }}</p>
            <p><span class="label">Elección:</span> {{ $eleccion }}</p>
        </div>
    </div>
</body>
</html>
