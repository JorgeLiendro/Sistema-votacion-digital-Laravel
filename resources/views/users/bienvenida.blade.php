<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <title>Bienvenido al Sistema de Votación</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgb(8, 118, 151);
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
            position: relative;
        }

        video,
        canvas {
            display: none;
            margin: 10px auto;
            border-radius: 10px;
            max-width: 100%;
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

        button {
            margin: 5px;
        }

        @media (max-width: 500px) {
    .container {
        padding: 20px;
        width: 90%;
        box-sizing: border-box;
    }

    h1 {
        font-size: 20px;
    }

    input[type="text"] {
        width: 100%;
        padding: 8px;
    }

    button {
        width: 100%;
        padding: 10px;
        font-size: 16px;
    }

    select {
        width: 100%;
        padding: 8px;
    }

    video,
    canvas {
        width: 100%;
        height: auto;
    }

    .message {
        font-size: 14px;
    }
}

    </style>
</head>

<body>
    <div class="container"> 
        <img src="{{ asset('img/logoCircular.png') }}" alt="Logo del sistema" style="width: 150px; margin-bottom: 20px;" />
        <h1>Bienvenido al Sistema de Votación Digital</h1>

        <!-- Mensajes -->
        @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
        @endif
        <form action="" method="POST" style="margin-bottom: 15px;">
    @csrf
    <label for="idioma">🌐 Idioma:</label>
    <select name="locale" id="idioma">
        <option value="es" {{ app()->getLocale() === 'es' ? 'selected' : '' }}>Español</option>
        <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
        <option value="de" {{ app()->getLocale() === 'de' ? 'selected' : '' }}>Deutsch</option>
        <option value="qu" {{ app()->getLocale() === 'qu' ? 'selected' : '' }}>Quechua</option>
        <option value="ay" {{ app()->getLocale() === 'ay' ? 'selected' : '' }}>Aymara</option>
    </select>

    <!--<button type="submit" style="margin-left: 10px;">Cambiar idioma</button>-->
</form>
        <!-- Formulario de ingreso tradicional -->
        <form action="/login" method="POST" id="loginForm">
            @csrf
            <label for="ci">Ingrese su carnet de identidad:</label><br />
            <input type="text" id="ci" name="ci" required /><br /><br />
            <button type="submit">Ingresar</button>
        </form>

        <!-- Botón reconocimiento facial -->
        <button id="btnFace">Reconocimiento facial</button>

        <!-- Video para cámara -->
        <video id="video" autoplay></video>
        <!-- Canvas para capturar foto -->
        <canvas id="canvas"></canvas>

        <!-- Formulario oculto para enviar imagen al backend -->
        <form id="faceForm" action="/validar-rostro" method="POST" style="display:none;">
            @csrf
            <input type="hidden" name="imagen_base64" id="imagen_base64" />
        </form>
    </div>

    <script>
        const btnFace = document.getElementById('btnFace');
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const faceForm = document.getElementById('faceForm');
        const inputBase64 = document.getElementById('imagen_base64');

        let stream;

        btnFace.onclick = async () => {
            // Si el video está oculto, abrir cámara
            if (video.style.display === 'none' || video.style.display === '') {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: true
                    });
                    video.srcObject = stream;
                    video.style.display = 'block';
                    btnFace.textContent = 'Tomar Foto';
                } catch (err) {
                    alert('Error al acceder a la cámara: ' + err);
                }
            } else {
                // Tomar foto
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0); 
                const dataURL = canvas.toDataURL('image/jpeg');
                inputBase64.value = dataURL;

                // Parar cámara
                stream.getTracks().forEach(track => track.stop());
                video.style.display = 'none';

                // Enviar el formulario con la imagen capturada
                faceForm.submit();
            }
        };
    </script>
</body>

</html>