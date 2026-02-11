<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Boleta de Votación</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 900px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px #ccc;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .bienvenida {
            text-align: center;
            font-size: 18px;
            margin-bottom: 30px;
            color: #555;
        }

        .boleta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
            border: 1.5px dashed #3490dc;
            border-radius: 8px;
            margin-bottom: 20px;
        }


        .candidato-card {
            border: 2px solid #3490dc;
            border-radius: 10px;
            background: #ecf5ff;
            padding: 15px 15px 40px 15px;
            text-align: center;
            position: relative;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .candidato-card:hover {
            background: #dceeff;
        }

        /* Radio button en esquina */
        .candidato-card input[type="radio"] {
            position: absolute;
            top: 10px;
            right: 12px;
            transform: scale(1.3);
            cursor: pointer;
        }

        /* Simulación foto con círculo azul */
        .foto-candidato {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #3490dc;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #3490dc;
            padding: 10px;
            box-sizing: border-box;
            line-height: 1.2;
        }

        .candidato-nombre {
            font-weight: bold;
            font-size: 17px;
            color: #333;
            margin-bottom: 6px;
        }

        .candidato-partido {
            font-size: 13px;
            color: #555;
        }

        /* Contenedor para votos especiales */
        .votos-especiales {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .voto-blanco, .voto-nulo {
            border: 2px solid #d9534f;
            background: #f9e6e6;
            padding: 15px 20px;
            border-radius: 8px;
            cursor: pointer;
            flex: 1 1 150px;
            text-align: center;
            position: relative;
            transition: background 0.3s ease;
            user-select: none;
        }

        .voto-blanco:hover, .voto-nulo:hover {
            background: #f4cccc;
        }

        /* Radio button en votos especiales */
        .voto-blanco input[type="radio"], .voto-nulo input[type="radio"] {
            position: absolute;
            top: 12px;
            right: 12px;
            transform: scale(1.4);
            cursor: pointer;
        }

        /* Iconos de voto */
        .icono {
            font-weight: bold;
            font-size: 25px;
            color: #d9534f;
            margin-bottom: 6px;
        }

        .texto-voto {
            font-weight: bold;
            font-size: 14px;
            color: #d9534f;
        }

        /* Botón votar */
        .btn-votar {
            display: block;
            margin: 0 auto;
            padding: 12px 30px;
            font-size: 16px;
            background-color: #38c172;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 150px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        .btn-votar:hover {
            background-color: #2d995b;
        }
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .candidato-card {
                padding: 10px 10px 30px 10px;
            }

            .btn-votar {
                width: 100%;
                font-size: 18px;
            }

            .votos-especiales {
                flex-direction: column;
                gap: 15px;
            }
        }

    </style>
</head>
<body> 
    <div class="container">
        <h1>Boleta de Votación</h1>
        <p class="bienvenida">Bienvenido votante con CI: <strong>{{ $ci }}</strong></p>

        <form action="/emitir-voto" method="POST">
            @csrf
            <div class="boleta">
                @foreach($candidatos as $candidato)
                    <label class="candidato-card" for="candidato-{{ $candidato->idcandidato }}">
                        <input type="radio" id="candidato-{{ $candidato->idcandidato }}" name="idcandidato" value="{{ $candidato->idcandidato }}" required>
                        <div class="foto-candidato">
                            <img src="{{asset($candidato->foto)}}" 
                                alt="Foto de {{ $candidato->nombre }}" 
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        </div>
                        <div class="candidato-nombre">{{ $candidato->nombre }}</div>
                        <div class="candidato-partido">
                            {{ $candidato->partido ? $candidato->partido->nombre : 'Partido no registrado' }}<br>
                            <br>{{ $candidato->partido ? $candidato->partido->sigla : 'Partido no registrado' }}
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="votos-especiales">
                <label class="voto-blanco" for="voto-blanco">
                    <input type="radio" id="voto-blanco" name="idcandidato" value="blanco" required>
                    <div class="icono">✕</div>
                    <div class="texto-voto">Voto en Blanco</div>
                </label>

                <label class="voto-nulo" for="voto-nulo">
                    <input type="radio" id="voto-nulo" name="idcandidato" value="nulo" required>
                    <div class="icono">☒</div>
                    <div class="texto-voto">Voto Nulo</div>
                </label>
            </div>

            <button class="btn-votar" type="submit">Emitir Voto</button>
        </form>
    </div>
</body>
</html>
