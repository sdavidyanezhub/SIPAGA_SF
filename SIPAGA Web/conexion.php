<?php
/**
 * Archivo de conexión a la base de datos sipaga_db
 */

$servidor = "localhost";
$base_de_datos = "sipaga_db";
$usuario = "root";
$password = ""; 

try {
    // Establecer la conexión con codificación UTF-8 para evitar simbolos en nombre
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_de_datos;charset=utf8", $usuario, $password);
    
    // Configurar el modo de error de PDO para que lance excepciones
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si hay un error, se manda mensaje
    die("Error crítico de conexión: " . $e->getMessage());
}
?>