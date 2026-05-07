<?php
session_start();
require_once 'conexion.php';

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit;
}

$id_usuario_sesion = $_SESSION['id_usuario'];
$id_rol_sesion = $_SESSION['id_rol'];

// --- LÓGICA 1: CREAR TICKET ---
if (isset($_POST['btn_crear'])) {
    try {
        $asunto = $_POST['asunto'];
        $descripcion = $_POST['descripcion'];
        $prioridad = $_POST['prioridad'];

        $sql = "INSERT INTO tickets (id_usuario_creador, asunto, descripcion, prioridad, estado, fecha_creacion) 
                VALUES (?, ?, ?, ?, 'Abierto', NOW())";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_usuario_sesion, $asunto, $descripcion, $prioridad]);
        header("Location: tickets.php?msg=Ticket creado correctamente");
        exit;
    } catch(PDOException $e) { $error = $e->getMessage(); }
}

// --- LÓGICA 2: CERRAR TICKET (Solo Gerencia/Admin) ---
if (isset($_GET['cerrar_id']) && in_array($id_rol_sesion, [1, 4])) {
    try {
        $stmt = $conexion->prepare("UPDATE tickets SET estado = 'Cerrado' WHERE id_ticket = ?");
        $stmt->execute([$_GET['cerrar_id']]);
        header("Location: tickets.php?msg=Ticket finalizado");
        exit;
    } catch(PDOException $e) { $error = $e->getMessage(); }
}

// --- CONSULTA DE TICKETS ---
// Si es Gerencia (1) o Admin (4), ve todos. Si es otro, solo los suyos.
try {
    $sql = "SELECT t.*, u.nombres, u.apellidos 
            FROM tickets t 
            INNER JOIN usuarios u ON t.id_usuario_creador = u.id_usuario";
    
    if (!in_array($id_rol_sesion, [1, 4])) {
        $sql .= " WHERE t.id_usuario_creador = $id_usuario_sesion";
    }
    
    $sql .= " ORDER BY t.fecha_creacion DESC";
    $stmt = $conexion->query($sql);
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) { $error = $e->getMessage(); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Sipaga - Centro de Soporte</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="tickets-layout">
        
        <header class="section-header" style="border-left-color: #9b59b6;">
            <h2>Centro de Solicitudes y Soporte</h2>
            <p style="color: rgba(255,255,255,0.6);">Gestiona reportes técnicos y solicitudes administrativas.</p>
        </header>

        <section class="tickets-card">
            <h3><i class="fas fa-ticket-alt" style="color: #9b59b6;"></i> Crear Nueva Solicitud</h3>
            
            <form method="POST" action="tickets.php" class="form-sipaga">
                <div class="input-group" style="grid-column: span 2;">
                    <label>Asunto / Título</label>
                    <input type="text" name="asunto" placeholder="Resumen del problema" required>
                </div>

                <div class="input-group" style="grid-column: span 2;">
                    <label>Prioridad de Atención</label>
                    <select name="prioridad">
                        <option value="Baja">Baja</option>
                        <option value="Media" selected>Media</option>
                        <option value="Alta">Alta</option>
                    </select>
                </div>

                <div class="input-group" style="grid-column: span 2;">
                    <label>Detalles de la Solicitud</label>
                    <textarea name="descripcion" placeholder="Explica detalladamente lo ocurrido..." required style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: white; padding: 12px; height: 100px; outline: none;"></textarea>
                </div>

                <div style="grid-column: span 2; display: flex; justify-content: flex-end;">
                    <button type="submit" name="btn_crear" class="btn-ticket">
                        <i class="fas fa-paper-plane"></i> Enviar Reporte
                    </button>
                </div>
            </form>
        </section>

        <section class="tickets-card" style="border-top-color: var(--naranja-sipaga);">
            <h3><i class="fas fa-list-check" style="color: var(--naranja-sipaga);"></i> Historial de Solicitudes</h3>
            
            <div style="overflow-x: auto;">
                <table class="tabla-tickets">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Asunto y Detalles</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($tickets as $t): 
                            // Lógica para asignar clase de prioridad
                            $p_class = 'priority-low';
                            if($t['prioridad'] == 'Alta') $p_class = 'priority-high';
                            if($t['prioridad'] == 'Media') $p_class = 'priority-medium';
                        ?>
                        <tr>
                            <td style="font-size: 0.85rem; color: rgba(255,255,255,0.6);">
                                <?php echo date('d/m/Y H:i', strtotime($t['fecha_creacion'])); ?>
                            </td>
                            <td style="font-weight: bold;">
                                <?php echo htmlspecialchars($t['nombres'] . " " . $t['apellidos']); ?>
                            </td>
                            <td>
                                <strong style="color: #9b59b6;"><?php echo htmlspecialchars($t['asunto']); ?></strong><br>
                                <small style="color: rgba(255,255,255,0.5); display: block; margin-top: 4px;">
                                    <?php echo htmlspecialchars($t['descripcion']); ?>
                                </small>
                            </td>
                            <td>
                                <span class="badge-priority <?php echo $p_class; ?>">
                                    <?php echo $t['prioridad']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge" style="background: <?php echo ($t['estado'] == 'Abierto') ? 'rgba(46, 204, 113, 0.1)' : 'rgba(255,255,255,0.05)'; ?>; border: 1px solid <?php echo ($t['estado'] == 'Abierto') ? '#2ecc71' : 'rgba(255,255,255,0.2)'; ?>; color: <?php echo ($t['estado'] == 'Abierto') ? '#2ecc71' : 'rgba(255,255,255,0.5)'; ?>;">
                                    <?php echo strtoupper($t['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if($t['estado'] == 'Abierto' && in_array($id_rol_sesion, [1, 4])): ?>
                                    <a href="tickets.php?cerrar_id=<?php echo $t['id_ticket']; ?>" style="text-decoration: none;">
                                        <button class="btn-ticket" style="font-size: 0.7rem; padding: 8px 12px; background: #2ecc71;">
                                            <i class="fas fa-check"></i> Cerrar
                                        </button>
                                    </a>
                                <?php else: ?>
                                    <i class="fas fa-lock" style="color: rgba(255,255,255,0.2);"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>