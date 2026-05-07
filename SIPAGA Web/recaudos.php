<?php
session_start();
require_once 'conexion.php';

// Seguridad: Solo Gerencia, Administrador y Operario
if(!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 4, 5])){
    header("Location: dashboard.php");
    exit;
}

// --- LÓGICA DE PROCESAMIENTO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $documento_lotero = $_POST['documento_lotero'];
        $monto = $_POST['monto'];
        $metodo_pago = $_POST['metodo_pago']; // Efectivo, Transferencia, etc.
        $observaciones = $_POST['observaciones'] ?? '';
        $registrado_por = $_SESSION['id_usuario'];

        // Buscar ID del lotero
        $stmtL = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE documento = ?");
        $stmtL->execute([$documento_lotero]);
        $lotero = $stmtL->fetch();

        if ($lotero) {
            $sql = "INSERT INTO recaudos (id_usuario_lotero, monto, metodo_pago, observaciones, registrado_por, fecha_recaudo) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$lotero['id_usuario'], $monto, $metodo_pago, $observaciones, $registrado_por]);
            
            header("Location: recaudos.php?msg=Recaudo de $" . number_format($monto, 0) . " registrado");
            exit;
        } else {
            $error = "No se encontró ningún lotero con el documento: " . htmlspecialchars($documento_lotero);
        }
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Consulta de historial de hoy (24h)
$recaudos_hoy = $conexion->query("SELECT r.*, u.nombres, u.apellidos, adm.nombres as admin_n 
                                  FROM recaudos r 
                                  INNER JOIN usuarios u ON r.id_usuario_lotero = u.id_usuario 
                                  INNER JOIN usuarios adm ON r.registrado_por = adm.id_usuario
                                  WHERE DATE(r.fecha_recaudo) = CURDATE()
                                  ORDER BY r.fecha_recaudo DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>SIPAGA - Gestión de Recaudos</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="recaudos-layout">
        
        <header class="section-header" style="border-left-color: #2ecc71;">
            <h2>Gestión de Recaudos</h2>
            <p style="color: rgba(255,255,255,0.6);">Registro de ingresos y control de pagos de loteros.</p>
        </header>

        <?php if(isset($_GET['msg'])): ?>
            <div class="role-info" style="background: rgba(46, 204, 113, 0.2); border-color: #2ecc71; margin-bottom: 20px;">
                <i class="fas fa-money-bill-wave"></i> <strong>Exitoso:</strong> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="role-info" style="background: rgba(231, 76, 60, 0.2); border-color: #e74c3c; margin-bottom: 20px;">
                <i class="fas fa-times-circle"></i> <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <section class="recaudos-card">
            <h3><i class="fas fa-hand-holding-usd" style="color: #2ecc71;"></i> Registrar Entrega de Dinero</h3>
            
            <form method="POST" action="recaudos.php" class="form-sipaga">
                <div class="input-group">
                    <label>Documento del Lotero</label>
                    <input type="text" name="documento_lotero" placeholder="Cédula del lotero" required>
                </div>

                <div class="input-group">
                    <label>Monto Recibido ($)</label>
                    <input type="number" name="monto" class="input-money" required min="50" placeholder="0.00">
                </div>

                <div class="input-group">
                    <label>Método de Pago</label>
                    <select name="metodo_pago">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Transferencia">Transferencia (Bancolombia/Nequi)</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>

                <div class="input-group" style="grid-column: span 1;">
                    <label>Observaciones</label>
                    <textarea name="observaciones" placeholder="Ej: Pago parcial semana 18" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: white; padding: 10px; outline: none; height: 45px;"></textarea>
                </div>

                <div style="display: flex; align-items: flex-end; grid-column: span 2;">
                    <button type="submit" class="btn-recaudo">
                        <i class="fas fa-save"></i> Guardar Recaudo
                    </button>
                </div>
            </form>
        </section>

        <section class="recaudos-card" style="border-top-color: var(--naranja-sipaga);">
            <h3><i class="fas fa-list-ul" style="color: var(--naranja-sipaga);"></i> Recaudos Obtenidos (Hoy)</h3>
            
            <div style="overflow-x: auto;">
                <table class="tabla-recaudos">
                    <thead>
                        <tr>
                            <th>Fecha y Hora</th>
                            <th>Lotero</th>
                            <th>Monto</th>
                            <th>Método</th>
                            <th>Observaciones</th>
                            <th>Recibido por</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($recaudos_hoy)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: rgba(255,255,255,0.4); padding: 20px;">No hay recaudos registrados el día de hoy.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($recaudos_hoy as $r): ?>
                            <tr>
                                <td style="font-size: 0.85rem; color: rgba(255,255,255,0.6);"><?php echo date('d/m/Y H:i', strtotime($r['fecha_recaudo'])); ?></td>
                                <td style="font-weight: bold;"><?php echo htmlspecialchars($r['nombres'] . " " . $r['apellidos']); ?></td>
                                <td class="total-highlight">$ <?php echo number_format($r['monto'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge badge-recaudo"><?php echo htmlspecialchars($r['metodo_pago']); ?></span></td>
                                <td style="font-size: 0.9rem; font-style: italic;"><?php echo htmlspecialchars($r['observaciones']); ?></td>
                                <td style="font-size: 0.9rem;"><i class="fas fa-user-shield" style="font-size: 0.7rem; color: #2ecc71;"></i> <?php echo htmlspecialchars($r['admin_n']); ?></td>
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