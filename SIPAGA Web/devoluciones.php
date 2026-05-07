<?php
session_start();
require_once 'conexion.php';

// Verificación de sesión y seguridad (Roles 1, 4 y 5)
if(!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 4, 5])){
    header("Location: dashboard.php");
    exit;
}

// --- LÓGICA DE PROCESAMIENTO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $cedula_lotero = $_POST['cedula_lotero'];
        $id_loteria = $_POST['id_loteria'];
        $cantidad_devuelta = $_POST['cantidad_devuelta'];
        $valor_devolucion = $_POST['valor_devolucion'];
        $motivo = $_POST['motivo'] ?? 'Devolución ordinaria';

        // Primero buscamos al lotero por cédula para obtener su ID
        $stmtL = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE documento = ?");
        $stmtL->execute([$cedula_lotero]);
        $lotero = $stmtL->fetch();

        if ($lotero) {
            $sql = "INSERT INTO devoluciones (id_usuario_lotero, id_loteria, cantidad_devuelta, valor_devolucion, motivo, fecha_devolucion) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$lotero['id_usuario'], $id_loteria, $cantidad_devuelta, $valor_devolucion, $motivo]);
            
            $_SESSION['mensaje'] = "Devolución registrada correctamente.";
        } else {
            $_SESSION['error'] = "Error: No se encontró un lotero con esa cédula.";
        }
        
        header("Location: devoluciones.php");
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error técnico: " . $e->getMessage();
    }
}

// Consultas para la interfaz
$loterias = $conexion->query("SELECT * FROM loterias")->fetchAll(PDO::FETCH_ASSOC);
$ultimas_devoluciones = $conexion->query("SELECT d.*, u.nombres, u.apellidos, l.nombre_loteria 
                                          FROM devoluciones d 
                                          INNER JOIN usuarios u ON d.id_usuario_lotero = u.id_usuario 
                                          INNER JOIN loterias l ON d.id_loteria = l.id_loteria 
                                          ORDER BY d.fecha_devolucion DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Distriloto - Devoluciones Loteros</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="devoluciones-layout">
        
        <header class="section-header">
            <h2>Módulo de Devoluciones</h2>
            <p style="color: rgba(255,255,255,0.6);">Gestión de retorno de productos y descargue de valores.</p>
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

        <section class="devoluciones-card">
            <h3><i class="fas fa-undo-alt" style="color: #e74c3c;"></i> Registrar Devolución</h3>
            
            <form method="POST" action="devoluciones.php" class="form-sipaga">
                <div class="input-group">
                    <label>Cédula del Lotero</label>
                    <input type="text" name="cedula_lotero" required placeholder="Ingrese documento">
                </div>

                <div class="input-group">
                    <label>Lotería / Producto</label>
                    <select name="id_loteria" required>
                        <option value="">-- Seleccione --</option>
                        <?php 
                        $productos_fijos = [
                            1 => "Lotería de Medellín",
                            2 => "Baloto / Revancha",
                            3 => "Chance Físico"
                        ];
                        
                        foreach($productos_fijos as $id => $nombre): ?>
                            <option value="<?php echo $id; ?>"><?php echo $nombre; ?></option>
                        <?php endforeach; ?>

                        <?php foreach($loterias as $l): ?>
                            <?php if(!array_key_exists($l['id_loteria'], $productos_fijos)): ?>
                                <option value="<?php echo $l['id_loteria']; ?>">
                                    <?php echo htmlspecialchars($l['nombre_loteria']); ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>Cantidad (Billetes/Fracciones)</label>
                    <input type="number" name="cantidad_devuelta" required min="1">
                </div>

                <div class="input-group">
                    <label>Valor a descargar ($ COP)</label>
                    <input type="number" name="valor_devolucion" required min="1">
                </div>

                <div class="input-group" style="grid-column: span 2;">
                    <label>Motivo / Observación</label>
                    <textarea name="motivo" rows="2" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: white; padding: 10px; outline: none;"></textarea>
                </div>

                <div style="display: flex; align-items: flex-end; grid-column: span 2;">
                    <button type="submit" class="btn-devolver">
                        <i class="fas fa-arrow-circle-down"></i> Procesar Devolución
                    </button>
                </div>
            </form>
        </section>

        <section class="devoluciones-card" style="border-top: 3px solid var(--naranja-sipaga);">
            <h3><i class="fas fa-history" style="color: var(--naranja-sipaga);"></i> Historial de Devoluciones (Recientes)</h3>
            
            <div style="overflow-x: auto;">
                <table class="tabla-devoluciones">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Lotero</th>
                            <th>Producto</th>
                            <th>Cant.</th>
                            <th>Valor Devuelto</th>
                            <th>Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($ultimas_devoluciones)): ?>
                            <tr><td colspan="6" style="text-align: center; color: rgba(255,255,255,0.4); padding: 20px;">No hay devoluciones registradas hoy.</td></tr>
                        <?php else: ?>
                            <?php foreach($ultimas_devoluciones as $d): ?>
                            <tr>
                                <td style="font-size: 0.85rem; color: rgba(255,255,255,0.6);"><?php echo date('d/m/Y H:i', strtotime($d['fecha_devolucion'])); ?></td>
                                <td style="font-weight: bold;"><?php echo htmlspecialchars($d['nombres'] . " " . $d['apellidos']); ?></td>
                                <td><span class="status-badge badge-devolucion"><?php echo htmlspecialchars($d['nombre_loteria']); ?></span></td>
                                <td><?php echo $d['cantidad_devuelta']; ?></td>
                                <td style="color: #e74c3c; font-weight: bold;">$ <?php echo number_format($d['valor_devolucion'], 0, ',', '.'); ?></td>
                                <td style="font-style: italic; font-size: 0.9rem;"><?php echo htmlspecialchars($d['motivo']); ?></td>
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