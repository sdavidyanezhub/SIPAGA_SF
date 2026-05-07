<?php
session_start();
require_once 'conexion.php';

if(!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 4, 5])){
    header("Location: dashboard.php");
    exit;
}

// --- LÓGICA DE PROCESAMIENTO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id_loteria = $_POST['id_loteria'];
        $numero_sorteo = $_POST['numero_sorteo'];
        $cantidad_billetes = $_POST['cantidad_billetes'];
        $valor_total = $_POST['valor_total'];
        $responsable = $_SESSION['nombre_completo'];

        $sql = "INSERT INTO devoluciones_agencia (id_loteria, numero_sorteo, cantidad_billetes, valor_total, responsable, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_loteria, $numero_sorteo, $cantidad_billetes, $valor_total, $responsable]);
        
        $_SESSION['mensaje'] = "Cierre de agencia registrado con éxito.";
        header("Location: devolucion_agencia.php");
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

// Consultas
$loterias = $conexion->query("SELECT * FROM loterias")->fetchAll(PDO::FETCH_ASSOC);
$historico_agencia = $conexion->query("SELECT da.*, l.nombre_loteria 
                                       FROM devoluciones_agencia da 
                                       INNER JOIN loterias l ON da.id_loteria = l.id_loteria 
                                       ORDER BY da.fecha_registro DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Distriloto - Devolución Agencia</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="agencia-layout">
        
        <header class="section-header" style="border-left-color: #3498db;">
            <h2>Cierre de Devolución a Agencia</h2>
            <p style="color: rgba(255,255,255,0.6);">Registro final de boletería devuelta a la central.</p>
        </header>

        <?php if(isset($_SESSION['mensaje'])): ?>
            <div class="role-info" style="background: rgba(52, 152, 219, 0.2); border-color: #3498db; margin-bottom: 20px; color: #fff;">
                <i class="fas fa-info-circle"></i> <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
            </div>
        <?php endif; ?>

        <section class="agencia-card">
            <h3><i class="fas fa-file-export" style="color: #3498db;"></i> Nuevo Reporte para Agencia</h3>
            
            <form method="POST" action="devolucion_agencia.php" class="form-sipaga">
                <div class="input-group">
                    <label>Producto / Lotería</label>
                    <select name="id_loteria" required>
                        <option value="">-- Seleccione --</option>
                        <?php foreach($loterias as $l): ?>
                            <option value="<?php echo $l['id_loteria']; ?>"><?php echo $l['nombre_loteria']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>Número de Sorteo</label>
                    <input type="text" name="numero_sorteo" required placeholder="Ej: Sorteo 4750">
                </div>

                <div class="input-group">
                    <label>Cantidad Billetes Devueltos</label>
                    <input type="number" name="cantidad_billetes" required>
                </div>

                <div class="input-group">
                    <label>Valor Total en Pesos ($)</label>
                    <input type="number" name="valor_total" required>
                </div>

                <div style="display: flex; align-items: flex-end; grid-column: span 2;">
                    <button type="submit" class="btn-agencia">
                        <i class="fas fa-check-double"></i> Registrar Cierre Agencia
                    </button>
                </div>
            </form>
        </section>

        <section class="agencia-card" style="border-top-color: var(--naranja-sipaga);">
            <h3><i class="fas fa-archive" style="color: var(--naranja-sipaga);"></i> Historial de Entregas a Agencia</h3>
            
            <div style="overflow-x: auto;">
                <table class="tabla-agencia">
                    <thead>
                        <tr>
                            <th>Fecha Registro</th>
                            <th>Lotería</th>
                            <th>Sorteo</th>
                            <th>Cantidad</th>
                            <th>Total COP</th>
                            <th>Responsable</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($historico_agencia)): ?>
                            <tr><td colspan="6" style="text-align: center; color: rgba(255,255,255,0.4); padding: 20px;">No hay registros históricos.</td></tr>
                        <?php else: ?>
                            <?php foreach($historico_agencia as $ha): ?>
                            <tr>
                                <td style="font-size: 0.85rem; color: rgba(255,255,255,0.6);"><?php echo date('d/m/Y H:i', strtotime($ha['fecha_registro'])); ?></td>
                                <td><span class="status-badge badge-agencia"><?php echo htmlspecialchars($ha['nombre_loteria']); ?></span></td>
                                <td style="font-weight: bold;"><?php echo htmlspecialchars($ha['numero_sorteo']); ?></td>
                                <td><?php echo $ha['cantidad_billetes']; ?></td>
                                <td style="color: #3498db; font-weight: bold;">$ <?php echo number_format($ha['valor_total'], 0, ',', '.'); ?></td>
                                <td style="font-size: 0.9rem;"><i class="fas fa-user-check" style="font-size: 0.7rem; color: #3498db;"></i> <?php echo htmlspecialchars($ha['responsable']); ?></td>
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
