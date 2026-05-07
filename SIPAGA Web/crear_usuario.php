<?php
session_start();
require_once 'conexion.php';

// Verificación de sesión y seguridad (Solo Gerencia)
if(!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1){
    header("Location: dashboard.php");
    exit;
}

// --- LÓGICA DE PROCESAMIENTO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $documento = $_POST['documento'];
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $correo = $_POST['correo'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptación de seguridad
        $id_rol = $_POST['id_rol'];
        $estado = 1; // Por defecto se crea activo

        $sql = "INSERT INTO usuarios (documento, nombres, apellidos, correo, password, id_rol, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$documento, $nombres, $apellidos, $correo, $password, $id_rol, $estado]);

        header("Location: directorio.php?msg=Usuario creado exitosamente");
        exit;
    } catch(PDOException $e) {
        $error = "Error al crear usuario: " . $e->getMessage();
    }
}

// Obtener roles para el selector
$roles = $conexion->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Sipaga - Registrar Usuario</title>
</head>
<body class="dashboard-page">

    <?php include 'menu.php'; ?>

    <main class="crear-usuario-layout">
        
        <header class="section-header" style="border-left-color: #1abc9c; width: 100%; max-width: 700px;">
            <h2>Registrar Nuevo Integrante</h2>
            <p style="color: rgba(255,255,255,0.6);">Asegúrate de verificar el documento antes de proceder.</p>
        </header>

        <section class="crear-card">
            <h3><i class="fas fa-user-plus"></i> Formulario de Registro</h3>
            
            <?php if(isset($error)): ?>
                <div class="role-info" style="background: rgba(231, 76, 60, 0.1); border-color: #e74c3c; color: #e74c3c; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Error:</strong> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="crear_usuario.php" class="form-sipaga">
                <div class="input-group" style="grid-column: span 2;">
                    <label>Documento de Identidad</label>
                    <input type="text" name="documento" required placeholder="Ej: 10203040">
                </div>

                <div class="input-group">
                    <label>Nombres</label>
                    <input type="text" name="nombres" required>
                </div>

                <div class="input-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" required>
                </div>

                <div class="input-group" style="grid-column: span 2;">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="correo@ejemplo.com">
                </div>

                <div class="input-group">
                    <label>Contraseña Inicial</label>
                    <input type="password" name="password" required>
                </div>

                <div class="input-group">
                    <label>Asignar Rol / Área</label>
                    <select name="id_rol" required>
                        <option value="">-- Seleccione un Rol --</option>
                        <?php foreach($roles as $r): ?>
                            <option value="<?php echo $r['id_rol']; ?>">
                                <?php echo htmlspecialchars($r['nombre_rol']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-guardar">
                    <i class="fas fa-save"></i> Guardar Usuario
                </button>
            </form>

            <center>
                <a href="directorio.php" class="btn-cancelar">
                    <i class="fas fa-arrow-left"></i> Volver al Directorio
                </a>
            </center>
        </section>
    </main>

</body>
</html>