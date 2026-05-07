<?php
session_start();
require_once 'conexion.php';

// Verificación de seguridad radical: Solo la Gerencia General puede procesar usuarios
if(!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1){
    die("Acceso denegado. No tienes permisos para realizar esta acción.");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $accion = $_POST['accion'];

    // Lógica para Crear Usuario
    if($accion == 'crear'){
        $documento = $_POST['documento'];
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $correo = $_POST['correo'];
        $id_rol = $_POST['id_rol'];
        
        // Encriptar contraseña por defecto
        $password = password_hash('12345', PASSWORD_DEFAULT);

        try {
            $stmt = $conexion->prepare("INSERT INTO usuarios (documento, nombres, apellidos, correo, password, id_rol) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$documento, $nombres, $apellidos, $correo, $password, $id_rol]);
            
            $_SESSION['mensaje'] = "Usuario $nombres $apellidos registrado exitosamente.";
        } catch(PDOException $e){
            // Error 23000 es cuando un campo UNIQUE (como el documento o correo) ya existe
            if($e->getCode() == 23000) {
                $_SESSION['error'] = "Error: El documento o correo ya está registrado en el sistema.";
            } else {
                $_SESSION['error'] = "Error de base de datos: " . $e->getMessage();
            }
        }
    } 
    // Lógica para Suspender o Reactivar Usuario
    elseif($accion == 'cambiar_estado'){
        $id_usuario = $_POST['id_usuario'];
        $nuevo_estado = $_POST['nuevo_estado'];
        
        // Evitar que el Gerente se desactive a sí mismo por accidente
        if($id_usuario == $_SESSION['id_usuario']){
            $_SESSION['error'] = "Acción bloqueada: No puedes suspender tu propia cuenta activa.";
        } else {
            try {
                $stmt = $conexion->prepare("UPDATE usuarios SET estado = ? WHERE id_usuario = ?");
                $stmt->execute([$nuevo_estado, $id_usuario]);
                $_SESSION['mensaje'] = "El estado del empleado ha sido actualizado a: $nuevo_estado.";
            } catch(PDOException $e){
                $_SESSION['error'] = "Error al actualizar estado: " . $e->getMessage();
            }
        }
    }
}

//... Eliminar usuario con advertencia ...
    elseif($accion == 'eliminar'){
        $id_usuario = $_POST['id_usuario'];
        
        if($id_usuario == $_SESSION['id_usuario']){
            $_SESSION['error'] = "No puedes eliminar tu propia cuenta de administrador.";
        } else {
            try {
                $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
                $stmt->execute([$id_usuario]);
                $_SESSION['mensaje'] = "Usuario eliminado permanentemente de la base de datos.";
            } catch(PDOException $e){
                // Si el usuario ya tiene ventas o tickets, MySQL lanzará un error de integridad
                $_SESSION['error'] = "No se puede eliminar: El usuario tiene registros vinculados (ventas o tickets). Inactívelo en su lugar.";
            }
        }
    }


// Redirigir siempre de vuelta al Dashboard, abriendo específicamente el panel del directorio
header("Location: dashboard.php?panel=directorio");
exit;
?>