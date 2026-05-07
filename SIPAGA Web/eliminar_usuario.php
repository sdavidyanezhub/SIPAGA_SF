<?php
session_start();
require_once 'conexion.php';

if(isset($_GET['id']) && $_SESSION['id_rol'] == 1){
    $id = $_GET['id'];
    try {
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        header("Location: directorio.php?msg=Usuario eliminado correctamente");
    } catch(PDOException $e) {
        // Esto saltará si el usuario TIENE ventas (por la restricción de llave foránea)
        header("Location: directorio.php?msg=Error: No se puede eliminar un usuario con historial activo.");
    }
}
?>