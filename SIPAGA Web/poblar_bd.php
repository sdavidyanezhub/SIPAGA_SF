<?php
/**
 * Script para poblar la base de datos con el organigrama inicial de Sipaga
 * ADVERTENCIA: Ejecutar solo una vez.
 */

require_once 'conexion.php';

try {
    // 1. Insertar Roles
    $roles = [
        [1, 'Gerente General', 1, 'Acceso total al sistema'],
        [2, 'Socio Comercial', 2, 'Supervisión estratégica'],
        [3, 'Recaudador', 3, 'Control financiero y recaudos'],
        [4, 'Administrador / Coordinador', 4, 'Gestión de operaciones y tickets'],
        [5, 'Operario', 5, 'Ejecución de ventas y devoluciones']
    ];

    $stmtRoles = $conexion->prepare("INSERT IGNORE INTO roles (id_rol, nombre_rol, nivel_acceso, descripcion) VALUES (?, ?, ?, ?)");
    foreach ($roles as $rol) {
        $stmtRoles->execute($rol);
    }

    // 2. Insertar Usuarios del Organigrama
    // Contraseña por defecto para todos: 12345 (Encriptada de forma segura)
    $password_hash = password_hash('12345', PASSWORD_DEFAULT);

    $usuarios = [
        // Documento, Nombres, Apellidos, Correo, ID_Rol
        ['1099923651', 'Hermes', 'Hernández', 'gerencia@sipaga.com', 1],
        ['2973429101', 'Javier', 'Cataño', 'javier.catano@sipaga.com', 2],
        ['4353159023', 'Byron', 'Cataño', 'byron.catano@sipaga.com', 2],
        ['2629144673', 'Manuel', 'Cataño', 'manuel.catano@sipaga.com', 2],
        ['3999125600', 'Mauricio', 'Oquendo', 'mauricio.oquendo@sipaga.com', 3],
        ['1222375629', 'Ana María', 'Oquendo', 'anamaria.oquendo@sipaga.com', 3],
        ['4011275382', 'Geraldine', 'Pérez', 'admin@sipaga.com', 4],
        ['9999162733', 'Edgar', 'Martínez', 'coordinador@sipaga.com', 4],
        ['5215548295', 'Esteban', 'Hernández', 'esteban.h@sipaga.com', 5],
        ['5000127435', 'Beatriz', 'Cataño', 'beatriz.c@sipaga.com', 5],
        ['1000284362', 'Ana', 'Marulanga', 'ana.m@sipaga.com', 5],
        ['5728163944', 'Roxana', 'Nova', 'roxana.n@sipaga.com', 5],
        ['1200364718', 'Juan José', 'Rojo', 'juan.r@sipaga.com', 5]
    ];

    $stmtUsuarios = $conexion->prepare("INSERT INTO usuarios (documento, nombres, apellidos, correo, password, id_rol) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($usuarios as $u) {
        // Verificamos que no exista para evitar duplicados si recargas la página
        $check = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE documento = ?");
        $check->execute([$u[0]]);
        if($check->rowCount() == 0){
            $stmtUsuarios->execute([$u[0], $u[1], $u[2], $u[3], $password_hash, $u[4]]);
        }
    }

    echo "<h2 style='color:green; font-family:sans-serif;'>¡Éxito! El organigrama fue cargado en la base de datos.</h2>";
    echo "<p style='font-family:sans-serif;'>Ya puedes borrar o ignorar este archivo y probar el Login.</p>";

} catch (PDOException $e) {
    echo "Error en la inserción: " . $e->getMessage();
}
?>