<?php
session_start();
require_once 'conexion.php';

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit;
}

$id_rol = $_SESSION['id_rol'];
$nombre_usuario = $_SESSION['nombre_completo'];

$nombres_roles = [
    1 => 'Gerencia General', 2 => 'Socio Comercial', 3 => 'Recaudador', 
    4 => 'Administrador / Coordinador', 5 => 'Operario'
];
$nombre_cargo = $nombres_roles[$id_rol] ?? 'Empleado';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="img/logo.jpg">
    <title>Distriloto dashboard</title>
</head>
<body class="dashboard-page con-ruleta">


    <div class="dashboard-container">
        
        <div class="welcome-section">
            <h1>Bienvenido, <span><?php echo $_SESSION['nombre_completo']; ?></span></h1>
            <div class="role-info">
                <?php echo $nombre_cargo; ?>   
            </div>
        </div>

        <div class="dashboard-actions">
        <a href="menu.php" class="btn-empezar">
           <i class="fas fa-search"></i> EMPEZAR A NAVEGAR
        </a>
</div>

        <div class="logout-section">
            <a href="logout.php" class="btn-logout-minimal">Cerrar Sesión</a>
        </div>

    </div>
</body>
</html>