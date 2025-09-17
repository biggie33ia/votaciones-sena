<?php
require __DIR__ . '/config/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de la votación</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        table {
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 300px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background: #f4f4f4;
        }
        .ganador {
            background: #d4edda;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Resultados en tiempo real</h1>

    <label for="tipo">Ver como:</label>
    <select id="tipo" onchange="cambiarGrafico()">
        <option value="bar">Barras</option>
        <option value="pie">Pastel</option>
    </select>

    <!-- Contenedor del gráfico -->
    <canvas id="grafico" width="600" height="400"></canvas>

    <!-- Tabla de resultados -->
    <h2>Totales por candidato</h2>
    <table id="tabla-resultados">
        <thead>
            <tr>
                <th>Candidato</th>
                <th>Total de votos</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <script>
    const ctx = document.getElementById('grafico').getContext('2d');

    let chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Número de votos',
                data: [],
                backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF']
            }]
        }
    });

    // Función para cargar datos desde resultados_data.php
    async function cargarDatos() {
        const res = await fetch("resultados_data.php");
        return await res.json();
    }

    // Actualizar gráfico y tabla
    async function actualizarGrafico() {
        const datos = await cargarDatos();

        // Actualizar gráfico
        chart.data.labels = datos.labels;
        chart.data.datasets[0].data = datos.data;
        chart.update();

        // Actualizar tabla
        const tbody = document.querySelector("#tabla-resultados tbody");
        tbody.innerHTML = "";

        let maxVotos = Math.max(...datos.data);

        datos.labels.forEach((label, i) => {
            const row = document.createElement("tr");
            if (datos.data[i] === maxVotos && maxVotos > 0) {
                row.classList.add("ganador");
            }
            row.innerHTML = `
                <td>${label}</td>
                <td>${datos.data[i]}</td>
            `;
            tbody.appendChild(row);
        });
    }

    // Cambiar tipo de gráfico
    function cambiarGrafico() {
        const tipo = document.getElementById('tipo').value;
        chart.destroy();
        chart = new Chart(ctx, {
            type: tipo,
            data: chart.data
        });
    }

    // Primera carga
    actualizarGrafico();

    // Actualizar cada 5 segundos
    setInterval(actualizarGrafico, 5000);
    </script>
</body>
</html>
<?php   