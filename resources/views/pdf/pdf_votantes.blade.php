<!-- resources/views/pdf/pdf_votantes.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de votantes</title>
    <style>
        /* --------- Estilos generales ---------- */
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 100px 40px 80px 40px; /* espacio para header y footer */
        }

        header {
            position: fixed;
            top: 0px;
            left: 0px;
            right: 0px;
            height: 80px;
            background-color: #f2f2f2;
            text-align: center;
            padding-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        footer {
            position: fixed;
            bottom: 0px;
            left: 0px;
            right: 0px;
            height: 50px;
            background-color: #f2f2f2;
            text-align: center;
            line-height: 35px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        .titulo {
            text-align: center;
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    Sistema de Votación - REPORTE DE VOTANTES
</header>

<footer>
    Página <script>document.write('{{ $page ?? '' }}');</script> - © {{ date('Y') }}
</footer>

<h3 class="titulo">Lista de votantes habilitados</h3>

<table>
    <thead>
        <tr>
            <th>CI</th>
            <th>Nombre completo</th>
            <th>Habilitado</th>
        </tr>
    </thead>
    <tbody>
        @foreach($votantes as $v)
            <tr>
                <td>{{ $v->ci }}</td>
                <td>{{ $v->nombrecompleto }}</td>
                <td>{{ $v->habilitado ? 'Sí' : 'No' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
