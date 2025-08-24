<?php
include("../config/conexion.php");

// Desactivar la comprobación de claves foráneas para permitir las eliminaciones
$conexion->query("SET FOREIGN_KEY_CHECKS=0");

// Obtener el ID de la reserva desde la URL
$Id = intval($_GET['id']);

// Inicializar los statements
$stmtReservaservicio = null;
$stmtPago = null;
$stmtReserva = null;
$stmtEliminarCantHabit = null;
$stmtActualizarHabitaciones = null;

// Primero, eliminar los registros en la tabla reservaservicio
$sqlReservaservicio = "DELETE FROM reservaservicio WHERE id_reserva = ?";
if ($stmtReservaservicio = $conexion->prepare($sqlReservaservicio)) {
    $stmtReservaservicio->bind_param("i", $Id);
    $stmtReservaservicio->execute();

    if ($stmtReservaservicio->affected_rows === 0 && $stmtReservaservicio->errno !== 0) {
        echo "Error al eliminar los servicios de la reserva: " . $conexion->error;
        $conexion->query("SET FOREIGN_KEY_CHECKS=1");
        exit();
    }
}

// Luego, eliminar el registro en la tabla pago
$sqlPago = "DELETE FROM pago WHERE id_reserva = ?";
if ($stmtPago = $conexion->prepare($sqlPago)) {
    $stmtPago->bind_param("i", $Id);
    $stmtPago->execute();

    if ($stmtPago->affected_rows === 0 && $stmtPago->errno !== 0) {
        echo "Error al eliminar el pago de la reserva: " . $conexion->error;
        $conexion->query("SET FOREIGN_KEY_CHECKS=1");
        exit();
    }
}

// Finalmente, eliminar el registro en la tabla reserva
$sqlReserva = "DELETE FROM reserva WHERE ID = ?";
if ($stmtReserva = $conexion->prepare($sqlReserva)) {
    $stmtReserva->bind_param("i", $Id);
    $stmtReserva->execute();

    if ($stmtReserva->affected_rows === 0 && $stmtReserva->errno !== 0) {
        echo "Error al eliminar la reserva: " . $conexion->error;
        $conexion->query("SET FOREIGN_KEY_CHECKS=1");
        exit();
    }
}

// Eliminar los datos asociados en la tabla cant_habit
$sqlEliminarCantHabit = "DELETE FROM cant_habit WHERE id_reserva = ?";
if ($stmtEliminarCantHabit = $conexion->prepare($sqlEliminarCantHabit)) {
    $stmtEliminarCantHabit->bind_param("i", $Id);
    $stmtEliminarCantHabit->execute();

    if ($stmtEliminarCantHabit->affected_rows === 0 && $stmtEliminarCantHabit->errno !== 0) {
        echo "Error al eliminar los datos en la tabla cant_habit: " . $conexion->error;
    }
}

// Actualizar el estado de las habitaciones asociadas a la reserva
$sqlActualizarHabitaciones = "UPDATE habitacion SET id_reserva = NULL, estado = 'libre' WHERE id_reserva = ?";
if ($stmtActualizarHabitaciones = $conexion->prepare($sqlActualizarHabitaciones)) {
    $stmtActualizarHabitaciones->bind_param("i", $Id);
    $stmtActualizarHabitaciones->execute();

    if ($stmtActualizarHabitaciones->affected_rows === 0 && $stmtActualizarHabitaciones->errno !== 0) {
        echo "Error al actualizar el estado de las habitaciones: " . $conexion->error;
    }
}

// Volver a activar la comprobación de claves foráneas
$conexion->query("SET FOREIGN_KEY_CHECKS=1");

header("location: gestion-reserva.php");

exit();

// Cerrar las conexiones y liberar recursos
if (isset($stmtReservaservicio)) {
    $stmtReservaservicio->close();
}
if (isset($stmtPago)) {
    $stmtPago->close();
}
if (isset($stmtReserva)) {
    $stmtReserva->close();
}
if (isset($stmtEliminarCantHabit)) {
    $stmtEliminarCantHabit->close();
}
if (isset($stmtActualizarHabitaciones)) {
    $stmtActualizarHabitaciones->close();
}
$conexion->close();
