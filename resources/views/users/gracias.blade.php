<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Voto Registrado</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #e9ecef;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .container {
            background: white;
            max-width: 500px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 2.5em;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            font-size: 16px;
            background-color: #38c172;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #2d995b;
            transform: translateY(-3px);
        }

        .success-message {
            color: green;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>✅ ¡Gracias por votar!</h1>
        <form action="{{ route('votante.generarcarnet') }}" method="POST">
            @csrf
            <input type="hidden" name="ci" value="{{ $ci }}">
            <input type="hidden" name="idEleccion" value="{{ $idEleccion }}">
            <button type="submit" class="btn">Generar carnet</button>
        </form>
        @if(session('success'))
        <p class="success-message">
            {{ session('success') }}
        </p>
        @endif
    </div>
</body>

</html>
