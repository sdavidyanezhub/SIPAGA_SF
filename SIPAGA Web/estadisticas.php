<?php
session_start();
require_once 'conexion.php';

// Seguridad
if(!isset($_SESSION['id_usuario'])){ header("Location: login.php"); exit; }

// --- DATA 1: VENTAS VS RECAUDOS (Últimos 7 días) ---
$query_balance = "
    SELECT 
        fecha,
        SUM(total_ventas) as ventas,
        SUM(total_recaudos) as recaudos
    FROM (
        /* Usamos 'total_venta' que es el nombre real en tu tabla */
        SELECT DATE(fecha_venta) as fecha, SUM(total_venta) as total_ventas, 0 as total_recaudos 
        FROM ventas 
        GROUP BY fecha
        
        UNION ALL
        
        /* En recaudos la columna se llama 'monto' */
        SELECT DATE(fecha_recaudo) as fecha, 0, SUM(monto) 
        FROM recaudos 
        GROUP BY fecha
    ) as balance
    GROUP BY fecha 
    ORDER BY fecha ASC 
    LIMIT 7";

// --- DATA 2: TOP 5 LOTEROS (Más ventas) ---
$query_top = "
    SELECT u.nombres, SUM(v.total_venta) as total 
    FROM ventas v 
    INNER JOIN usuarios u ON v.id_usuario_lotero = u.id_usuario 
    GROUP BY v.id_usuario_lotero 
    ORDER BY total DESC LIMIT 5";

try {
    $res_balance = $conexion->query($query_balance)->fetchAll(PDO::FETCH_ASSOC);
    $res_top = $conexion->query($query_top)->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}

// Preparar los arrays para JS
$fechas = []; $ventas = []; $recaudos = [];
foreach(array_reverse($res_balance) as $row){
    $fechas[] = $row['fecha'];
    $ventas[] = $row['ventas'];
    $recaudos[] = $row['recaudos'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>SIPAGA - Estadísticas en Vivo</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="stats-layout">
        
        <header class="section-header" style="border-left-color: var(--naranja-sipaga);">
            <h2>Panel de Control Estadístico</h2>
            <p style="color: rgba(255,255,255,0.6);">Visualización de rendimiento y salud financiera de Distriloto.</p>
        </header>

        <div class="kpi-row">
            <div class="kpi-box">
                <span>Ventas Totales (Periodo)</span>
                <strong>$ <?php echo number_format(array_sum($ventas), 0, ',', '.'); ?></strong>
            </div>
            <div class="kpi-box" style="border-color: #2ecc71;">
                <span style="color: #2ecc71;">Recaudo Realizado</span>
                <strong>$ <?php echo number_format(array_sum($recaudos), 0, ',', '.'); ?></strong>
            </div>
        </div>

        <div class="stats-grid">
            <div class="chart-card">
                <h3><i class="fas fa-chart-line" style="color: #3498db;"></i> Flujo de Caja (Últimos 7 días)</h3>
                <div class="canvas-container">
                    <canvas id="chartBalance"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h3><i class="fas fa-trophy" style="color: #f1c40f;"></i> Top 5 Loteros (Rendimiento)</h3>
                <div class="canvas-container">
                    <canvas id="chartTop"></canvas>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Configuración global de Chart.js para modo oscuro
        Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

        // Configuración Gráfico 1: Balance
        const ctxBalance = document.getElementById('chartBalance').getContext('2d');
        new Chart(ctxBalance, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($fechas); ?>,
                datasets: [{
                    label: 'Ventas ($)',
                    data: <?php echo json_encode($ventas); ?>,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.2)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Recaudos ($)',
                    data: <?php echo json_encode($recaudos); ?>,
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });

        // Configuración Gráfico 2: Top Loteros (Ahora como tipo Bar/Pie según tu preferencia)
        const ctxTop = document.getElementById('chartTop').getContext('2d');
        new Chart(ctxTop, {
            type: 'pie', // Puedes cambiar a 'pie' si prefieres el pastel aquí
            data: {
                labels: <?php echo json_encode(array_column($res_top, 'nombres')); ?>,
                datasets: [{
                    label: 'Total Vendido',
                    data: <?php echo json_encode(array_column($res_top, 'total')); ?>,
                    backgroundColor: [
                        '#f39c12', '#9b59b6', '#e74c3c', '#1abc9c', '#34495e'
                    ],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true }
                }
            }
        });
    </script>
</body>
</html>