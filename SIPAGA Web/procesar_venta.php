<?php
session_start();
require_once 'conexion.php';

if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $cedula = trim($_POST['cedula_lotero']);
    $nombre_loteria = $_POST['lotería']; // Ej: "Medellín"
    $cantidad_billetes = $_POST['cantidad'];
    $total_venta = $_POST['total_venta'];

    try {
        //  Buscar el ID real del lotero usando la cédula que escribieron en el formulario
        $stmtUser = $conexion->prepare("SELECT id_usuario, nombres, apellidos FROM usuarios WHERE documento = ?");
        $stmtUser->execute([$cedula]);
        $lotero = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if(!$lotero){
            $_SESSION['error'] = "Error: La cédula $cedula no pertenece a ningún usuario/lotero registrado.";
            header("Location: dashboard.php?panel=ventas");
            exit;
        }
        $id_usuario_lotero = $lotero['id_usuario'];
        $nombre_real = $lotero['nombres'] . ' ' . $lotero['apellidos'];

        // Buscar el ID de la lotería en la base de datos
        $stmtLot = $conexion->prepare("SELECT id_loteria FROM loterias WHERE nombre_loteria = ?");
        $stmtLot->execute([$nombre_loteria]);
        $loteria_db = $stmtLot->fetch(PDO::FETCH_ASSOC);

        // Si la lotería no existe aún en la tabla 'loterias', la creamos automáticamente para evitar el error
        if(!$loteria_db){
            $stmtInsertLot = $conexion->prepare("INSERT INTO loterias (nombre_loteria, precio_billete, dia_juego) VALUES (?, 0, 'Por definir')");
            $stmtInsertLot->execute([$nombre_loteria]);
            $id_loteria = $conexion->lastInsertId(); // Tomamos el ID recién creado
        } else {
            $id_loteria = $loteria_db['id_loteria'];
        }

        // Solo los campos requeridos, sin id_venta ni fecha
        $stmtVenta = $conexion->prepare("INSERT INTO ventas (id_usuario_lotero, id_loteria, cantidad_billetes, total_venta) VALUES (?, ?, ?, ?)");
        $stmtVenta->execute([$id_usuario_lotero, $id_loteria, $cantidad_billetes, $total_venta]);
        
        $_SESSION['mensaje'] = "Venta registrada correctamente para el lotero $nombre_real ($cedula).";
        header("Location: ventas.php");
        exit;

    } catch(PDOException $e){
        $_SESSION['error'] = "Error al guardar la venta: " . $e->getMessage();
        header("Location: ventas.php");
    exit;
    }
}

header("Location: dashboard.php?panel=ventas");
exit;
?>