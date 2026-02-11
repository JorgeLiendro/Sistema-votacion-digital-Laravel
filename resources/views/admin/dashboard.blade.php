<!-- resources/views/admin/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Votación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            max-width: 1200px;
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
        /*
        .navegacion-principal {
            background-color: #3490dc;
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 12px 0;
            border-radius: 5px;
            margin-bottom: 30px;
        }*/
        .navegacion-principal {
    background-color: #3490dc;
    display: flex;
    justify-content: center;
    align-items: center; /* Alinea verticalmente */
    gap: 20px;
    padding: 12px 0;
    border-radius: 5px;
    margin-bottom: 30px;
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

        /* Filtro */
        form {
            margin-bottom: 30px;
            text-align: center;
        }

        label {
            color: #333;
            font-weight: bold;
        }

        select {
            padding: 5px 10px;
            margin-left: 10px;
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

        .usuario-info {
        position: absolute;
        top: 90px;
        right: 150px;
        background-color: #f0f0f0;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 14px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
        z-index: 1000;
        }

        .logout-link {
        margin-left: 10px;
        color: #d9534f;
        text-decoration: none;
        font-weight: bold;
        }

        .logout-link:hover {
        text-decoration: underline;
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
        .card {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Encabezado -->
        <div class="header">
            @php
                $admin = \App\Models\Administrador::find(session('admin_id'));
            @endphp

           
        <img src="{{ asset('img/logoCircular.png') }}" alt="Logo del sistema">
            <h1>Bienvenido al Sistema de Votación Digital</h1>
            <div class="usuario-info">Usuario:<strong>{{$admin->usuario}}</strong>
                <a href="{{route('admin.logout')}}" class="logout-link">Cerrar sesión</a>
            </div>
            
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
                <label for="mas" class="form-label text-white mb-0" style="color: white">Sigue gestionando:</label>
                <select class="form-select" id="mas" name="mas" onchange="redireccionar()" style="width: 100px;">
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


              <script>
                function redireccionar() {
                    const seleccion = document.getElementById("mas").value;
                    
                    if(seleccion==="tipoeleccion"){
                        window.location.href="{{route('admin.tipoeleccion')}}"
                    }
                    else if (seleccion === "departamento") {
                        window.location.href = "{{ route('admin.departamentos')}}"
                    
                    }
                    else if(seleccion==="provincia"){
                        window.location.href="{{route('admin.provincias')}}"
                    }
                    else if(seleccion==="municipio")
                    {
                        window.location.href="{{route('admin.municipios')}}"
                    }
                    else if(seleccion==="recinto"){
                        window.location.href="{{route('admin.recintos')}}"
                    }
                    else if(seleccion==="mesa"){
                        window.location.href="{{route('admin.mesas')}}"
                    }
                    else if(seleccion==="partidopolitico"){
                        window.location.href="{{route('admin.partidopolitico')}}"
                    }
                    else if(seleccion==="genero"){
                        window.location.href="{{route('admin.genero')}}"
                    }
                    else if(seleccion==="votanteeleccion"){
                        window.location.href="{{route('admin.votanteeleccion')}}"
                    }
                    
                    
                }
                </script>
              
            
            
        </nav>

        <!-- Filtro por elección -->
        <form method="GET" action="{{ url('/dashboard') }}">
            <label for="ideleccion">Filtrar por elección:</label>
            <select name="ideleccion" id="ideleccion" onchange="this.form.submit()">
                <option value="">-- Todas --</option>
                @foreach($elecciones as $eleccion)
                    <option value="{{ $eleccion->ideleccion }}" {{ (string)$eleccionSeleccionada === (string)$eleccion->ideleccion ? 'selected' : '' }}>
                        {{ $eleccion->titulo }} ({{ \Carbon\Carbon::parse($eleccion->fecha)->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
        </form>


        <!-- Panel de métricas -->
        <div class="dashboard-cards">
            <!-- Elecciones -->
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <div class="card-value">{{ $totalElecciones }}</div>
                <div class="card-label">Elecciones</div>
                <div class="chart-container">
                    <canvas id="eleccionesChart"></canvas>
                </div>
            </div>

            <!-- Votantes -->
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-value">{{ number_format($totalVotantes) }}</div>
                <div class="card-label">Votantes</div>
                <div class="chart-container">
                    <canvas id="votantesChart"></canvas>
                </div>
            </div>

            <!-- Candidatos -->
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="card-value">{{ $totalCandidatos }}</div>
                <div class="card-label">Candidatos</div>
                <div class="chart-container">
                    <canvas id="candidatosChart"></canvas>
                </div>
            </div>

            <!-- Partidos -->
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-flag"></i>
                </div>
                <div class="card-value">{{ $totalPartidos }}</div>
                <div class="card-label">Partidos</div>
                <div class="chart-container">
                    <canvas id="partidosChart"></canvas>
                </div>
            </div>

            <!-- Votos -->
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-vote-yea"></i>
                </div>
                <div class="card-value">{{ $totalVotos }}</div>
                <div class="card-label">Votos Emitidos</div>
                <div class="chart-container">
                    <canvas id="votosChart"></canvas>
                </div>
            </div>

            <!-- Participación -->
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="card-value">
                    {{ $totalVotantes > 0 ? round(($totalVotos / $totalVotantes) * 100) : 0 }}%
                </div>
                <div class="card-label">Participación</div>
                <div class="chart-container">
                    <canvas id="participacionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <script>
            const dashboardData = {
                elecciones: {{ $totalElecciones }},
                votantes: {{ $totalVotantes }},
                candidatos: {{ $totalCandidatos }},
                partidos: {{ $totalPartidos }},
                votos: {{ $totalVotos }},
                participacion: {{ $totalVotantes > 0 ? round(($totalVotos / $totalVotantes) * 100) : 0 }}
            };
            
        document.addEventListener('DOMContentLoaded', function() {
            // Configuración común para los gráficos
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: false
                    }
                },
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            };

            // Colores para los gráficos
            const colors = {
                primary: 'rgba(52, 144, 220, 0.8)',
                secondary: 'rgba(247, 247, 247, 0.8)'
            };

            // Gráfico de Elecciones
            const ctxElecciones = document.getElementById('eleccionesChart').getContext('2d');
            new Chart(ctxElecciones, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [15, 5],
                        backgroundColor: [colors.primary, colors.secondary],
                        borderWidth: 0
                    }]
                },
                options: chartOptions
            });

            // Gráfico de Votantes
            const ctxVotantes = document.getElementById('votantesChart').getContext('2d');
            new Chart(ctxVotantes, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [1248, 300],
                        backgroundColor: [colors.primary, colors.secondary],
                        borderWidth: 0
                    }]
                },
                options: chartOptions
            });

            // Gráfico de Candidatos
            const ctxCandidatos = document.getElementById('candidatosChart').getContext('2d');
            new Chart(ctxCandidatos, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [72, 10],
                        backgroundColor: [colors.primary, colors.secondary],
                        borderWidth: 0
                    }]
                },
                options: chartOptions
            });

            // Gráfico de Partidos
            const ctxPartidos = document.getElementById('partidosChart').getContext('2d');
            new Chart(ctxPartidos, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [8, 2],
                        backgroundColor: [colors.primary, colors.secondary],
                        borderWidth: 0
                    }]
                },
                options: chartOptions
            });

            // Gráfico de Votos
            const ctxVotos = document.getElementById('votosChart').getContext('2d');
            new Chart(ctxVotos, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [895, 353],
                        backgroundColor: [colors.primary, colors.secondary],
                        borderWidth: 0
                    }]
                },
                options: chartOptions
            });

            // Gráfico de Participación
            const ctxParticipacion = document.getElementById('participacionChart').getContext('2d');
            new Chart(ctxParticipacion, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [71, 29],
                        backgroundColor: [colors.primary, colors.secondary],
                        borderWidth: 0
                    }]
                },
                options: chartOptions
            });

            // Efecto hover en las cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    const canvas = this.querySelector('canvas');
                    if (canvas) {
                        const chart = Chart.getChart(canvas);
                        if (chart) {
                            chart.options.animation.duration = 1000;
                            chart.update();
                        }
                    }
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
