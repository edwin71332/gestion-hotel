<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['username'])) {
    header("Location: ../Acceso/Acceso.php");
    exit();
}

include_once("../config/Conex_obj.php");

// Verificar si se ha recibido un ID de huésped
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $idHuesped = intval($_GET['id']); // Obtener el ID y asegurarse de que es un número entero

    // Establecer la conexión usando mysqli
    $objeto = new Conexion();
    $conexion = $objeto->Conectar();

    // Iniciar transacción
    $conexion->begin_transaction();

    try {
        // Preparar la consulta para eliminar el usuario asociado al huésped
        $sqlUsuario = "DELETE FROM usuario WHERE id_huesped = ?";
        $stmtUsuario = $conexion->prepare($sqlUsuario);

        if ($stmtUsuario === false) {
            throw new Exception('Error en la preparación de la consulta de usuario: ' . $conexion->error);
        }

        $stmtUsuario->bind_param("i", $idHuesped);
        $stmtUsuario->execute();

        // Preparar la consulta para eliminar el huésped
        $sqlHuesped = "DELETE FROM huesped WHERE Ci = ?";
        $stmtHuesped = $conexion->prepare($sqlHuesped);

        if ($stmtHuesped === false) {
            throw new Exception('Error en la preparación de la consulta de huesped: ' . $conexion->error);
        }

        $stmtHuesped->bind_param("i", $idHuesped);
        $stmtHuesped->execute();

        // Verificar si se eliminaron registros en ambas tablas
        if ($stmtUsuario->affected_rows > 0 || $stmtHuesped->affected_rows > 0) {
            // Confirmar la transacción
            $conexion->commit();
            header("location: huespedes.php");

         } else {
            // Revertir la transacción
            $conexion->rollback();
            header("Location: huespedes.php?mensaje=Error al eliminar huésped o usuario");
        }

        $stmtUsuario->close();
        $stmtHuesped->close();
    } catch (Exception $e) {
        // En caso de error, revertir la transacción
        $conexion->rollback();
        echo 'Error: ' . $e->getMessage();
    }

    $conexion->close();
} else {
    // Redirigir con error si no se ha proporcionado un ID
    header("Location: huespedes.php?mensaje=ID de huésped no válido");
}
?>
