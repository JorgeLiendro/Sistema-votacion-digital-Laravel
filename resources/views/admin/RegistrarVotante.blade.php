<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido al Sistema de Votación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:rgb(8, 118, 151);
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
            max-width: 400px;
        }

        h1 {
            color:rgb(4, 19, 34);
            margin-bottom: 20px;
        }

        a.button {
            display: inline-block;
            padding: 12px 25px;
            background: #3490dc;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        a.button:hover {
            background: #2779bd;
        }

        img {
            width: 120px; /* Puedes ajustar el tamaño */
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <div class="container">
        <!-- Imagen del logo centrado -->
        <img src="{{ asset('img/logo.jpg') }}" alt="Logo del sistema">
        <h1>Bienvenido al Sistema de Votación Digital</h1>

        <!-- Mensajes -->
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

        <br>
        <!-- Botón de registro -->
        <a href="votar.blade.php" class="button">Registrarse</a>
    </div>
</body>
</html>
