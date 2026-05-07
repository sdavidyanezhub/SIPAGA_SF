<?php
session_start();
require_once 'conexion.php';

// Seguridad: Solo Gerencia y Administrador
if(!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 4])){
    header("Location: dashboard.php");
    exit;
}

// --- LÓGICA: REGISTRAR NOVEDAD O DOCUMENTO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_rrhh'])) {
    try {
        $id_empleado = $_POST['id_empleado'];
        $tipo_novedad = $_POST['tipo_novedad'];
        $descripcion = $_POST['descripcion'];
        $fecha_evento = $_POST['fecha_evento'];
        $autorizado_por = $_SESSION['nombre_completo'];

        $sql = "INSERT INTO rrhh_novedades (id_usuario_empleado, tipo_novedad, descripcion, fecha_evento, autorizado_por, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_empleado, $tipo_novedad, $descripcion, $fecha_evento, $autorizado_por]);
        
        header("Location: rrhh.php?msg=Registro administrativo guardado");
        exit;
    } catch(PDOException $e) { $error = $e->getMessage(); }
}

// Consultas
$empleados = $conexion->query("SELECT id_usuario, nombres, apellidos FROM usuarios WHERE estado = 1 ORDER BY nombres ASC")->fetchAll(PDO::FETCH_ASSOC);
// --- LÓGICA DE FILTRADO ---
$where_clauses = [];
$params = [];

if (!empty($_GET['f_empleado'])) {
    $where_clauses[] = "n.id_usuario_empleado = ?";
    $params[] = $_GET['f_empleado'];
}

if (!empty($_GET['f_tipo'])) {
    $where_clauses[] = "n.tipo_novedad = ?";
    $params[] = $_GET['f_tipo'];
}

$sql_base = "SELECT n.*, u.nombres, u.apellidos 
             FROM rrhh_novedades n 
             INNER JOIN usuarios u ON n.id_usuario_empleado = u.id_usuario";

if (count($where_clauses) > 0) {
    $sql_base .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql_base .= " ORDER BY n.fecha_registro DESC LIMIT 50";

$stmt_nov = $conexion->prepare($sql_base);
$stmt_nov->execute($params);
$novedades = $stmt_nov->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>SIPAGA - Recursos Humanos</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="rrhh-layout">
        
        <header class="section-header" style="border-left-color: #e67e22;">
            <h2>Gestión de Recursos Humanos</h2>
            <p style="color: rgba(255,255,255,0.6);">Control de novedades, permisos y hojas de vida del personal.</p>
        </header>

        <section class="rrhh-card">
            <h3><i class="fas fa-user-tie" style="color: #e67e22;"></i> Registrar Novedad Administrativa</h3>
            
            <form method="POST" action="rrhh.php" class="form-sipaga">
                <div class="input-group">
                    <label>Seleccionar Empleado/Lotero</label>
                    <select name="id_empleado" required>
                        <option value="">-- Seleccione un colaborador --</option>
                        <?php foreach($empleados as $emp): ?>
                            <option value="<?php echo $emp['id_usuario']; ?>">
                                <?php echo htmlspecialchars($emp['nombres'] . " " . $emp['apellidos']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <label>Tipo de Registro</label>
                    <select name="tipo_novedad">
                        <option value="Incapacidad">Incapacidad</option>
                        <option value="Permiso">Permiso / Vacaciones</option>
                        <option value="Llamado de Atención">Llamado de Atención</option>
                        <option value="Documentación">Actualización de Documentos</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Fecha del Suceso</label>
                    <input type="date" name="fecha_evento" required style="color-scheme: dark;">
                </div>

                <div class="input-group" style="grid-column: span 1;">
                    <label>Descripción / Detalles</label>
                    <textarea name="descripcion" placeholder="Detalla la novedad aquí..." required style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: white; padding: 10px; height: 45px; outline: none;"></textarea>
                </div>

                <div style="display: flex; align-items: flex-end; grid-column: span 2;">
                    <button type="submit" name="btn_rrhh" class="btn-rrhh">
                        <i class="fas fa-file-medical"></i> Guardar en Hoja de Vida
                    </button>
                </div>
            </form>
        </section>

        <section class="rrhh-card" style="border-top-color: rgba(255,255,255,0.2); padding: 15px;">
            <form method="GET" action="rrhh.php" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                <span style="font-size: 0.9rem; color: #e67e22; font-weight: bold;"><i class="fas fa-filter"></i> FILTRAR HISTORIAL:</span>
                
                <select name="f_empleado" style="background: #1a2537; color: white; border: 1px solid rgba(255,255,255,0.2); padding: 8px; border-radius: 5px;">
                    <option value="">-- Todos los empleados --</option>
                    <?php foreach($empleados as $emp): ?>
                        <option value="<?php echo $emp['id_usuario']; ?>" <?php echo (isset($_GET['f_empleado']) && $_GET['f_empleado'] == $emp['id_usuario']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($emp['nombres'] . " " . $emp['apellidos']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="f_tipo" style="background: #1a2537; color: white; border: 1px solid rgba(255,255,255,0.2); padding: 8px; border-radius: 5px;">
                    <option value="">-- Todos los tipos --</option>
                    <option value="Incapacidad">Incapacidad</option>
                    <option value="Permiso">Permiso / Vacaciones</option>
                    <option value="Llamado de Atención">Llamado de Atención</option>
                    <option value="Documentación">Documentación</option>
                </select>

                <button type="submit" class="btn-rrhh" style="padding: 8px 15px; font-size: 0.8rem;">Aplicar</button>
                <a href="rrhh.php" style="color: rgba(255,255,255,0.5); font-size: 0.8rem; text-decoration: none;">Limpiar filtros</a>
            </form>
        </section>

        <section class="rrhh-card" style="border-top-color: var(--naranja-sipaga);">
            <h3><i class="fas fa-history" style="color: var(--naranja-sipaga);"></i> Historial Reciente de Novedades</h3>
            
            <div style="overflow-x: auto;">
                <table class="tabla-rrhh">
                    <thead>
                        <tr>
                            <th>Fecha Registro</th>
                            <th>Empleado</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Fecha Suceso</th>
                            <th>Autorizado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($novedades as $n): ?>
                        <tr>
                            <td style="font-size: 0.85rem; color: rgba(255,255,255,0.5);"><?php echo date('d/m/Y H:i', strtotime($n['fecha_registro'])); ?></td>
                            <td style="font-weight: bold;"><?php echo htmlspecialchars($n['nombres'] . " " . $n['apellidos']); ?></td>
                            <td><span class="status-badge badge-rrhh"><?php echo $n['tipo_novedad']; ?></span></td>
                            <td style="font-size: 0.9rem; max-width: 300px;"><?php echo htmlspecialchars($n['descripcion']); ?></td>
                            <td class="rrhh-highlight"><?php echo date('d/m/Y', strtotime($n['fecha_evento'])); ?></td>
                            <td style="font-size: 0.85rem;"><i class="fas fa-user-check" style="color: #e67e22; font-size: 0.7rem;"></i> <?php echo htmlspecialchars($n['autorizado_por']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

</body>
</html>