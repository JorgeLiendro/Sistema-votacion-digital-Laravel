<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido al Sistema de Votación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgb(7, 50, 63);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            text-align: center;
            max-width: 950px;
            width: 100%;
        }

        /* Contenedor para logo + título en línea */
        .header {
            display: flex;
            align-items: center;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .header img {
            width: 80px;
            height: auto;
        }

        .header h1 {
            color: rgb(4, 19, 34);
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        /* Barra de navegación estilo navbar */
        .navegacion-principal {
            display: flex;
            justify-content: center;
            background-color: #3490dc;
            border-radius: 5px;
            padding: 10px 0;
            margin-bottom: 30px;
            gap: 30px;
        }

        .navegacion-principal a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            padding: 5px 10px;
            transition: background-color 0.3s ease;
            border-radius: 4px;
        }

        .navegacion-principal a:hover {
            background-color: #2779bd;
        }

        .message {
            margin: 10px 0;
            font-weight: bold;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        form {
            margin-top: 20px;
        }

        input[type="text"] {
            padding: 10px;
            width: 250px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button[type="submit"] {
            padding: 10px 20px;
            background: #38c172;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button[type="submit"]:hover {
            background: #2d995b;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Header con logo y título en línea -->
        <div class="header">
            <img src="{{ asset('img/logo.jpg') }}" alt="Logo del sistema">
            <h1>Bienvenido al Sistema de Votación Digital</h1>
        </div>

        <!-- Barra de navegación tipo navbar -->
        <nav class="navegacion-principal">
            <a href="/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/resultados"><i class="fas fa-chart-bar"></i> Resultados</a>
            <a href="/votantes"><i class="fas fa-users"></i> Votantes</a>
            <a href="/elecciones"><i class="fas fa-vote-yea"></i> Elecciones</a>
            <a href="/candidatos"><i class="fas fa-user-tie"></i> Candidatos</a>
            <a href="/reportes"><i class="fas fa-file-alt"></i> Reportes</a>
        </nav>

        @if(session('error'))
            <div class="message error">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="message success">{{ session('success') }}</div>
        @endif

        <!-- Formulario de ingreso -->
        <form action="/login" method="POST">
            @csrf
            <label for="ci">Ingrese su carnet de identidad:</label><br>
            <input type="text" id="ci" name="ci" required>
            <br><br>
            <button type="submit">Ingresar</button>
        </form>

    </div>
</body>
</html>
