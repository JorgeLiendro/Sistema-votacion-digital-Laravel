{{-- resources/views/admin/resultados.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Votación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgb(7, 50, 63);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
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
        }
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
        

        #graficoTortas {
            display: flex;
            justify-content: space-between; /* Espacio entre los gráficos */
            margin-top: 30px;
        }
        #graficoTorta, #graficoTortaExtra {
            width: 48%; /* Ajusta el ancho para que quepan uno al lado del otro */
            height: 400px; /* Mantén la altura */
        }

    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="{{ asset('img/logo.jpg') }}" alt="Logo del sistema">
        <h1>Resultados de Votación</h1>
    </div>
        <nav class="navegacion-principal">
            <a href="/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/resultados"><i class="fas fa-chart-bar"></i> Resultados</a>
            <a href="/votantes"><i class="fas fa-users"></i> Votantes</a>
            <a href="/eleccionesA"><i class="fas fa-vote-yea"></i> Elecciones</a>
            <a href="/candidatos"><i class="fas fa-user-tie"></i> Candidatos</a>
            <a href="/reportes"><i class="fas fa-file-alt"></i> Reportes</a>
        </nav>

    <form id="filtroForm">
        <label for="ideleccion">Filtrar por elección:</label>
        <select name="ideleccion" id="ideleccion">
            <option value="">-- Última --</option>
            @foreach($elecciones as $eleccion)
                <option value="{{ $eleccion->ideleccion }}" {{ (string)$eleccionSeleccionada === (string)$eleccion->ideleccion ? 'selected' : '' }}>
                    {{ $eleccion->titulo }} ({{ \Carbon\Carbon::parse($eleccion->fecha)->format('d/m/Y') }})
                </option>
            @endforeach
        </select>
    </form>

    <h2 id="tituloEleccion">{{ $tituloEleccion }}</h2>

    <canvas id="graficoBarras" width="200" height="80"></canvas>
    <div id="graficoTortas">
        <canvas id="graficoTorta"></canvas>
        <canvas id="graficoTortaExtra"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    let graficoBar = null;
    let graficoPie = null;
    let graficoPieExtra = null;

    const cargarGraficos = (eleccionId = '') => {
        fetch(`/resultados/datos?ideleccion=${eleccionId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('tituloEleccion').innerText = data.titulo;

                const labels = data.datos.map(d => d.candidato);
                const votos = data.datos.map(d => d.votos);
                const colores = labels.map((_, i) => {
                    const palette = ['#3490dc', '#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff', '#f67019', '#00a65a', '#f39c12'];
                    return palette[i % palette.length];
                });

                if (graficoBar) graficoBar.destroy();
                if (graficoPie) graficoPie.destroy();
                if (graficoPieExtra) graficoPieExtra.destroy();

                graficoBar = new Chart(document.getElementById('graficoBarras').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Cantidad de votos',
                            data: votos,
                            backgroundColor: colores
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: { display: true, text: 'Distribución de Votos' },
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, precision: 0 }
                        }
                    }
                });

                graficoPie = new Chart(document.getElementById('graficoTorta').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: votos,
                            backgroundColor: colores
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Porcentaje de Votos',
                                font: { size: 40 }
                            },
                            legend: {
                                labels: { font: { size: 20 } }
                            },
                            tooltip: {
                                bodyFont: { size: 14 },
                                titleFont: { size: 16 }
                            },
                            datalabels: {
                                formatter: (value, context) => {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const porcentaje = ((value / total) * 100).toFixed(1);
                                    return `${porcentaje}%`;
                                },
                                color: '#fff',
                                font: {
                                    weight: 'bold',
                                    size: 16
                                }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });

                // Gráfico de Votos Nulos y Blancos
                const votosOtrosLabels = ['Votos Nulos', 'Votos en Blanco'];
                const votosOtrosData = [
                    data.otros?.nulo ?? 0,
                    data.otros?.blanco ?? 0
                ];
                const coloresOtros = ['#dc3545', '#6c757d'];

                graficoPieExtra = new Chart(document.getElementById('graficoTortaExtra').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: votosOtrosLabels,
                        datasets: [{
                            data: votosOtrosData,
                            backgroundColor: coloresOtros
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Votos Nulos y Blancos',
                                font: { size: 24 }
                            },
                            legend: {
                                labels: { font: { size: 16 } }
                            },
                            datalabels: {
                                formatter: (value, context) => {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const porcentaje = ((value / total) * 100).toFixed(1);
                                    return `${porcentaje}%`;
                                },
                                color: '#fff',
                                font: {
                                    weight: 'bold',
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            });
    };

    document.getElementById('ideleccion').addEventListener('change', function () {
        cargarGraficos(this.value);
    });

    window.addEventListener('DOMContentLoaded', () => {
        cargarGraficos(document.getElementById('ideleccion').value);
    });
</script>

</body>
</html>
