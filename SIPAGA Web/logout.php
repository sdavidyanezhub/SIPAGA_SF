<?php
// Iniciar la sesión para poder destruirla
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();
session_destroy();

// Redirigir de vuelta al login para ingresar como otro usuario
header("Location: login.php");
exit;
?>