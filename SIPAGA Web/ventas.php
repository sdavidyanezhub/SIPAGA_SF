<?php
session_start();
require_once 'conexion.php';

// Verificación de sesión
if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit;
}

$id_rol = $_SESSION['id_rol'];

// Seguridad: Solo permitimos el acceso a los roles 1, 4 y 5
if(!in_array($id_rol, [1, 4, 5])){
    header("Location: dashboard.php");
    exit;
}

// --- CONSULTA PARA MOSTRAR EL HISTORIAL DE VENTAS ---
$ultimas_ventas = [];
try {
    $sqlVentas = "SELECT v.*, u.nombres, u.apellidos, l.nombre_loteria 
                  FROM ventas v
                  LEFT JOIN usuarios u ON v.id_usuario_lotero = u.id_usuario
                  LEFT JOIN loterias l ON v.id_loteria = l.id_loteria
                  ORDER BY v.fecha_venta DESC LIMIT 15";
    $stmtV = $conexion->query($sqlVentas);
    $ultimas_ventas = $stmtV->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Si la tabla falla, dejamos el arreglo vacío para no romper la vista
    $ultimas_ventas = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Distriloto - Módulo de Ventas</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="ventas-layout">
        
        <header class="section-header">
            <h2>Gestión de Ventas</h2>
            <p style="color: rgba(255,255,255,0.6);">Operativo: <strong><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></strong></p>
        </header>

        <?php if(isset($_SESSION['mensaje'])): ?>
            <div class="role-info" style="background: rgba(46, 204, 113, 0.2); border-color: #2ecc71; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="role-info" style="background: rgba(231, 76, 60, 0.2); border-color: #e74c3c; margin-bottom: 20px;">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <section class="ventas-card">
            <h3><i class="fas fa-plus-circle" style="color: var(--naranja-sipaga);"></i> Registrar Nueva Venta a Lotero</h3>
            
            <form action="procesar_venta.php" method="POST" class="form-sipaga">
                <div class="input-group">
                    <label>Cédula del Lotero</label>
                    <input type="text" name="cedula_lotero" placeholder="Ej: 1020..." required>
                </div>

                <div class="input-group">
                    <label>Nombre del Lotero</label>
                    <input type="text" name="nombre_lotero" placeholder="Nombre completo" required>
                </div>

                <div class="input-group">
                    <label>Lotería</label>
                    <select name="lotería" required>
                        <option value="">Seleccione...</option>
                        <option value="Medellín">Lotería de Medellín</option>
                        <option value="Baloto">Baloto / Revancha</option>
                        <option value="Chance">Chance Físico</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Cant. Billetes / Fracciones</label>
                    <input type="number" name="cantidad" required min="1">
                </div>

                <div class="input-group">
                    <label>Total a Pagar (COP)</label>
                    <input type="number" name="total_venta" placeholder="Ej: 50000" required min="1">
                </div>

                <div style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn-vender" style="width: 100%;">
                        <i class="fas fa-save"></i> Guardar Venta
                    </button>
                </div>
            </form>
        </section>

        <section class="ventas-card">
            <h3><i class="fas fa-history" style="color: var(--naranja-sipaga);"></i> Historial de Asignaciones Recientes</h3>
            
            <div style="overflow-x: auto;">
                <table class="tabla-sipaga">
                    <thead>
                        <tr>
                            <th>Lotero</th>
                            <th>Lotería</th>
                            <th>Cantidad</th>
                            <th>Total (COP)</th>
                            <th>Fecha de Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($ultimas_ventas)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 30px; color: rgba(255,255,255,0.4);">
                                    No hay ventas registradas en el sistema.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($ultimas_ventas as $v): ?>
                            <tr>
                                <td style="font-weight: bold;"><?php echo htmlspecialchars($v['nombres'] . ' ' . $v['apellidos']); ?></td>
                                <td><span class="role-info" style="font-size: 0.7rem;"><?php echo htmlspecialchars($v['nombre_loteria'] ?? 'No registrada'); ?></span></td>
                                <td><?php echo $v['cantidad_billetes']; ?></td>
                                <td style="color: #2ecc71; font-weight: bold;">$ <?php echo number_format($v['total_venta'], 0, ',', '.'); ?></td>
                                <td style="font-size: 0.85rem; color: rgba(255,255,255,0.6);">
                                    <?php echo date('d/m/Y H:i', strtotime($v['fecha_venta'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>