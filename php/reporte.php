<?php

include("conexion_bd.php");
$query = "CALL sp_reporte_ventas()";
$result = mysqli_query($conexion, $query);
$fechas = [];
$totales = [];
while ($row = mysqli_fetch_assoc($result)) {
    $fechas[] = $row['fecha'];  
    $totales[] = $row['total_ventas'];  
}
$fechas_json = json_encode($fechas);
$totales_json = json_encode($totales);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/reporte.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <style>
        .titulo {
        color: #004085;
        background-color: rgb(247, 249, 250);
        padding: 10px 15px;
        border-left: 5px solid #17a2b8;
        border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="container py-5">
        <div class="mb-4 titulo ">
        <h4><i class="fas fa-chart-line" style="color: #17a2b8;"></i> Reportes de Gestión</h4>
        </div>
        <p class="lead" style="color: #343a40; padding-bottom: 15px;"> Consulta y analiza la información clave de la ferretería.</p>
        <div class="row g-4">
            <!-- Reporte de Productos -->
            <div class="col-md-12 mb-4">
                <div class="card fondos border-0 ">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-box-open text-warning"></i> Productos</h5>
                        <p class="lead" style="color: #343a40; padding-bottom: 15px;">Revisa todos los productos registrados, stock disponible y movimientos recientes.</p>
                        <a href="reporte_productos.php" class="btn btn-warning text-white">Ver Reporte</a>
                    </div>
                </div>
            </div>

            <!-- Reporte de Empleados -->
            <div class="col-md-12 mb-4">
                <div class="card  fondos border-0 ">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-user-tie text-success"></i> Empleados</h5>
                        <p class="lead" style="color: #343a40; padding-bottom: 15px;">Consulta información detallada sobre los empleados registrados en el sistema.</p>
                        <a href="reporte_empleados.php" class="btn btn-success">Ver Reporte</a>
                    </div>
                </div>
            </div>

            <!-- Reporte de Proveedores -->
            <div class="col-md-12 mb-4">
                <div class="card  fondos border-0 ">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-truck text-info"></i> Proveedores</h5>
                        <p class="lead" style="color: #343a40; padding-bottom: 15px;">Accede al listado y estado de todos los proveedores asociados a la ferretería.</p>
                        <a href="reporte_proveedores.php" class="btn btn-info text-white">Ver Reporte</a>
                    </div>
                </div>
            </div>

            <!-- Reporte de Ventas -->
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-md-12 mb-4">
                        <div class="card fondos border-0">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-cash-register text-danger"></i> Ventas</h5>
                                <p class="lead" style="color: #343a40; padding-bottom: 15px;">Visualiza las ventas realizadas, ingresos y rendimiento por periodo.</p>
                                <div style="width: 80%; margin: auto;">
                                    <canvas id="ventasChart"></canvas>
                                </div>
                                <?php
                                    include("conexion_bd.php");

                                    // Ejecutar el procedimiento almacenado
                                    $query = "CALL sp_reporte_ventas()";
                                    $result = mysqli_query($conexion, $query);

                                    $fechas = [];
                                    $totales = [];

                                    // Procesar los resultados de la consulta
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $fechas[] = $row['fecha'];  // Fecha de la venta
                                        $totales[] = $row['total_ventas'];  // Total de ventas por fecha
                                    }

                                    // Convertir las fechas y totales a formato JSON para JavaScript
                                    $fechas_json = json_encode($fechas);
                                    $totales_json = json_encode($totales);
                                    ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
// Obtener los datos PHP para usarlos en JavaScript
var fechas = <?php echo $fechas_json; ?>;
var totales = <?php echo $totales_json; ?>;

var ctx = document.getElementById('ventasChart').getContext('2d');

var ventasChart = new Chart(ctx, {
    type: 'line', // Tipo de gráfico
    data: {
        labels: fechas, // Etiquetas para el eje X (fechas)
        datasets: [{
            label: 'Ventas Totales',
            data: totales, // Datos para el eje Y (ventas totales)
            borderColor: '#ff5733', // Color de la línea
            backgroundColor: 'rgba(255, 87, 51, 0.2)', // Color de fondo de la línea
            fill: true, // Llenar debajo de la línea
            tension: 0.4 // Curvatura de la línea
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(tooltipItem) {
                        return 'Total: $' + tooltipItem.raw.toFixed(2); // Formatear el tooltip
                    }
                }
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Fecha'
                }
            },
            y: {
                title: {
                    display: true,
                    text: 'Ventas Totales ($)'
                }
            }
        }
    }
});
</script>

</body>
</html>