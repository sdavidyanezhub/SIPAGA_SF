<?php
session_start();
require_once 'conexion.php';

// Si ya tiene sesión, mandarlo al dashboard
if(isset($_SESSION['id_usuario'])){
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Capturamos los datos del formulario
    $documento = $_POST['documento'] ?? '';
    $password_ingresado = $_POST['password'] ?? '';

    if (!empty($documento) && !empty($password_ingresado)) {
        try {
            // 2. Buscamos por DOCUMENTO (como pediste) y que esté ACTIVO
            $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE documento = ? AND estado = 1");
            $stmt->execute([$documento]);
            $usuario = $stmt->fetch();

            // 3. Verificamos el Hash de la contraseña
            if ($usuario && password_verify($password_ingresado, $usuario['password'])) {
                // SESIÓN EXITOSA
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['id_rol'] = $usuario['id_rol'];
                $_SESSION['nombre_completo'] = $usuario['nombres'] . " " . $usuario['apellidos'];
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Documento o contraseña incorrectos (o usuario inactivo).";
            }
        } catch (PDOException $e) {
            $error = "Error técnico: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, complete todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>SIPAGA - Login</title>
</head>
<body class="login-page">
    <div class="money-rain-layer-3"></div> <div class="login-container">
         <div class="login-box">
            <img src="img/logo.jpg" alt="Logo SíPaga" class="logo-login">
            
            <h2>Ingreso SIPAGA</h2>
            
            <?php if(!empty($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="Login.php">
                <div class="form-group">
                    <label>Documento de Identidad:</label>
                    <input type="text" name="documento" placeholder="Ingrese su documento" required>
                </div>
                
                <div class="form-group">
                    <label>Contraseña:</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>