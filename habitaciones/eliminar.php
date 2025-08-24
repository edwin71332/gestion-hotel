<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['username'])) {
    header("Location: ../Acceso/Acceso.php");
    exit();
}

// Conexión a la base de datos
include_once("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Verificar si el ID ha sido pasado por GET
if (isset($_GET['id'])) {
    // Obtener el ID de la habitación a eliminar
    $id = $_GET['id'];

    if (!empty($id)) {
        // Verificar si la habitación está asociada a una reserva
        $verificarSql = "SELECT id_reserva FROM habitacion WHERE ID = ?";
        $stmt = $conexion->prepare($verificarSql);

        if ($stmt === false) {
            die('Error en la preparación de la consulta: ' . $conexion->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        if ($data && $data['id_reserva'] !== null) {
            header("location: habitaciones.php");
        } else {
            // Consulta para eliminar la habitación
            $eliminarSql = "DELETE FROM habitacion WHERE ID = ?";
            $stmt = $conexion->prepare($eliminarSql);

            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conexion->error);
            }

            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                header("location: habitaciones.php");
                exit();
            } else {
                echo 'Error al eliminar la habitación: ' . $stmt->error;
            }
        }
    } else {
        echo 'ID de habitación no proporcionado.';
    }
} else {
    echo 'ID no proporcionado.';
}

// Cerrar la conexión
$conexion->close();
