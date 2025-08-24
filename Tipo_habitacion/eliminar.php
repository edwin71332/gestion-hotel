<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['username'])) {
    die('Acceso no autorizado');
}

// Verificar si se ha pasado un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID inválido');
}

$id_tipo_habitacion = (int)$_GET['id'];

// Conectar a la base de datos
include("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Iniciar una transacción
$conexion->begin_transaction();

try {
    // Verificar si existe alguna habitación del tipo con reserva
    $sql = "SELECT COUNT(*) AS count_reservas FROM habitacion WHERE id_tipo_habitacion=? AND id_reserva IS NOT NULL";
    $stmt = $conexion->prepare($sql);
    if ($stmt === false) {
        throw new Exception('Error en la preparación de la consulta: ' . $conexion->error);
    }
    $stmt->bind_param("i", $id_tipo_habitacion);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();

    if ($data['count_reservas'] > 0) {
        throw new Exception('No se pueden eliminar habitaciones porque al menos tiene una reserva.');
    }

    // Si no hay reservas, eliminar las habitaciones del tipo
    $delete_habitaciones_sql = "DELETE FROM habitacion WHERE id_tipo_habitacion=?";
    $stmt = $conexion->prepare($delete_habitaciones_sql);
    if ($stmt === false) {
        throw new Exception('Error en la preparación de la consulta: ' . $conexion->error);
    }
    $stmt->bind_param("i", $id_tipo_habitacion);
    if ($stmt->execute() === false) {
        throw new Exception('Error al eliminar habitaciones: ' . $stmt->error);
    }
    $stmt->close();

    // Eliminar el tipo de habitación
    $delete_tipo_habitacion_sql = "DELETE FROM tipo_habitacion WHERE id=?";
    $stmt = $conexion->prepare($delete_tipo_habitacion_sql);
    if ($stmt === false) {
        throw new Exception('Error en la preparación de la consulta: ' . $conexion->error);
    }
    $stmt->bind_param("i", $id_tipo_habitacion);
    if ($stmt->execute() === false) {
        throw new Exception('Error al eliminar tipo de habitación: ' . $stmt->error);
    }
    $stmt->close();

    // Confirmar la transacción
    $conexion->commit();
    // Redirigir con mensaje de éxito
    header("location: tipos.php");
} catch (Exception $e) {
    // Deshacer la transacción en caso de error
    $conexion->rollback();
    // Redirigir con mensaje de error
    echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.location.href='tipos.php';</script>";
}

// Cerrar la conexión
$conexion->close();
