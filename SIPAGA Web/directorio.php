<?php
session_start();
require_once 'conexion.php';

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit;
}

// --- 1. LÓGICA DE PROCESAMIENTO (DEBE IR ANTES DE LA CONSULTA) ---

// Cambio de estado inmediato
if (isset($_GET['toggle_id'])) {
    try {
        // Usamos una consulta directa que invierte el valor (1->0 / 0->1)
        $stmt = $conexion->prepare("UPDATE usuarios SET estado = CASE WHEN estado = 1 THEN 0 ELSE 1 END WHERE id_usuario = ?");
        $stmt->execute([$_GET['toggle_id']]);
        
        // Redireccionamos para limpiar la URL y forzar recarga limpia
        header("Location: directorio.php?msg=Estado actualizado correctamente");
        exit;
    } catch(PDOException $e) { $error = $e->getMessage(); }
}

// Procesar edición
if (isset($_POST['btn_actualizar'])) {
    try {
        $sqlUpd = "UPDATE usuarios SET documento = ?, nombres = ?, apellidos = ?, correo = ?, id_rol = ? WHERE id_usuario = ?";
        $stmtUpd = $conexion->prepare($sqlUpd);
        $stmtUpd->execute([
            $_POST['documento'], 
            $_POST['nombres'], 
            $_POST['apellidos'], 
            $_POST['correo'], 
            $_POST['id_rol'],
            $_POST['id_usuario']
        ]);
        header("Location: directorio.php?msg=Datos actualizados");
        exit;
    } catch(PDOException $e) { $error = $e->getMessage(); }
}

// --- 2. CONSULTAS PARA LA INTERFAZ ---

$id_rol_sesion = $_SESSION['id_rol'];
$filtro_rol = isset($_GET['filtro_rol']) ? $_GET['filtro_rol'] : '';

try {
    // Primero obtenemos los roles para los selectores
    $roles_db = $conexion->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);

    // Consulta principal de usuarios
    $query = "SELECT u.*, r.nombre_rol FROM usuarios u INNER JOIN roles r ON u.id_rol = r.id_rol";
    if ($filtro_rol != '') {
        $query .= " WHERE u.id_rol = " . intval($filtro_rol);
    }
    $query .= " ORDER BY u.apellidos ASC";
    
    $usuarios = $conexion->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) { $error = $e->getMessage(); }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Sipaga - Directorio de Personal</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="directorio-layout">
        
        <header class="section-header" style="border-left-color: #34495e;">
            <h2>Directorio de Personal</h2>
            <p style="color: rgba(255,255,255,0.6);">Administración de usuarios, roles y estados de acceso.</p>
        </header>

        <?php if(isset($_GET['msg'])): ?>
            <div class="role-info" style="background: rgba(52, 152, 219, 0.1); border-color: #3498db; margin-bottom: 20px;">
                <i class="fas fa-info-circle" style="color: #3498db;"></i> <strong>Sistema:</strong> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; flex-wrap: wrap;">
            <form method="GET" action="directorio.php" class="form-sipaga" style="display: flex; gap: 10px; background: transparent; padding: 0; border: none; backdrop-filter: none; flex-grow: 1;">
                <div class="input-group" style="margin-bottom: 0; min-width: 250px;">
                    <select name="filtro_rol" style="margin-top: 0;">
                        <option value="">-- Todas las Áreas --</option>
                        <?php foreach($roles_db as $r): ?>
                            <option value="<?php echo $r['id_rol']; ?>" <?php echo ($filtro_rol == $r['id_rol']) ? 'selected' : ''; ?>>
                                <?php echo $r['nombre_rol']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-directorio" style="padding: 10px 20px;"><i class="fas fa-filter"></i></button>
                <?php if($filtro_rol): ?>
                    <a href="directorio.php" class="btn-directorio" style="background: rgba(255,255,255,0.1);"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </form>

            <a href="crear_usuario.php" style="text-decoration: none;">
                <button class="btn-directorio" style="background: var(--naranja-sipaga); color: #1a2537;">
                    <i class="fas fa-user-plus"></i> Registrar Nuevo Usuario
                </button>
            </a>
        </div>

        <?php if(isset($_GET['edit_id'])): 
            $stmtEdit = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
            $stmtEdit->execute([$_GET['edit_id']]);
            $u_edit = $stmtEdit->fetch();
        ?>
            <section class="directorio-card" style="border-top-color: #f1c40f;">
                <h3><i class="fas fa-user-edit" style="color: #f1c40f;"></i> Modificar Usuario: <?php echo htmlspecialchars($u_edit['nombres']); ?></h3>
                <form method="POST" action="directorio.php" class="form-sipaga">
                    <input type="hidden" name="id_usuario" value="<?php echo $u_edit['id_usuario']; ?>">
                    
                    <div class="input-group">
                        <label>Documento</label>
                        <input type="text" name="documento" value="<?php echo $u_edit['documento']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" value="<?php echo $u_edit['nombres']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="<?php echo $u_edit['apellidos']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Área / Rol</label>
                        <select name="id_rol">
                            <?php foreach($roles_db as $r): ?>
                                <option value="<?php echo $r['id_rol']; ?>" <?php echo ($u_edit['id_rol'] == $r['id_rol']) ? 'selected' : ''; ?>>
                                    <?php echo $r['nombre_rol']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group" style="grid-column: span 2;">
                        <label>Correo Electrónico</label>
                        <input type="email" name="correo" value="<?php echo $u_edit['correo']; ?>" required>
                    </div>

                    <div style="grid-column: span 2; display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="directorio.php" class="btn-directorio" style="background: rgba(255,255,255,0.1);">Cancelar</a>
                        <button type="submit" name="btn_actualizar" class="btn-directorio" style="background: #f1c40f; color: #1a2537;">Guardar Cambios</button>
                    </div>
                </form>
            </section>
        <?php endif; ?>

        <section class="directorio-card">
            <div style="overflow-x: auto;">
                <table class="tabla-directorio">
                    <thead>
                        <tr>
                            <th>Identificación</th>
                            <th>Personal</th>
                            <th>Área</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($usuarios as $u): 
                            $iniciales = strtoupper(substr($u['nombres'], 0, 1) . substr($u['apellidos'], 0, 1));
                        ?>
                        <tr>
                            <td style="color: rgba(255,255,255,0.6); font-family: monospace;"><?php echo htmlspecialchars($u['documento']); ?></td>
                            <td>
                                <div style="display: flex; align-items: center;">
                                    <div class="contact-avatar"><?php echo $iniciales; ?></div>
                                    <div>
                                        <div style="font-weight: bold;"><?php echo htmlspecialchars($u['apellidos'] . " " . $u['nombres']); ?></div>
                                        <div style="font-size: 0.75rem; color: rgba(255,255,255,0.4);"><?php echo htmlspecialchars($u['correo']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2);"><?php echo htmlspecialchars($u['nombre_rol']); ?></span></td>
                            <td>
                                <?php if(isset($u['estado']) && $u['estado'] == 1): ?>
                                    <span style="color: #2ecc71; font-size: 0.8rem;"><i class="fas fa-circle"></i> ACTIVO</span>
                                <?php else: ?>
                                    <span style="color: #e74c3c; font-size: 0.8rem;"><i class="fas fa-circle"></i> INACTIVO</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="directorio.php?edit_id=<?php echo $u['id_usuario']; ?>" title="Editar">
                                        <button class="btn-directorio" style="padding: 6px 10px; background: rgba(255,255,255,0.1);"><i class="fas fa-edit"></i></button>
                                    </a>
                                    
                                    <a href="directorio.php?toggle_id=<?php echo $u['id_usuario']; ?>" title="<?php echo ($u['estado'] == 1) ? 'Desactivar' : 'Activar'; ?>">
                                        <button class="btn-directorio" style="padding: 6px 10px; background: <?php echo ($u['estado'] == 1) ? 'rgba(231, 76, 60, 0.2)' : 'rgba(46, 204, 113, 0.2)'; ?>; color: <?php echo ($u['estado'] == 1) ? '#e74c3c' : '#2ecc71'; ?>;">
                                            <i class="fas <?php echo ($u['estado'] == 1) ? 'fa-user-slash' : 'fa-user-check'; ?>"></i>
                                        </button>
                                    </a>

                                    <a href="eliminar_usuario.php?id=<?php echo $u['id_usuario']; ?>" 
                                       onclick="return confirm('¡ADVERTENCIA DE SEGURIDAD!\n\nEste proceso solo debe realizarse si el usuario no tiene historial.\n\n¿Eliminar permanentemente?');" title="Eliminar">
                                        <button class="btn-directorio" style="padding: 6px 10px; background: rgba(231, 76, 60, 0.1); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.2);">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </a>
                                </div>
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