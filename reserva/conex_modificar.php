<?php
include("../config/conexion.php");

// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $id_reserva = isset($_POST['id_reserva']) ? intval($_POST['id_reserva']) : 0;
    $fecha_llegada = isset($_POST['fecha-llegada']) ? $_POST['fecha-llegada'] : '';
    $fecha_salida = isset($_POST['fecha-salida']) ? $_POST['fecha-salida'] : '';
    $num_adultos = isset($_POST['num-adultos']) ? intval($_POST['num-adultos']) : 0;
    $num_ninos = isset($_POST['num-ninos']) ? intval($_POST['num-ninos']) : 0;
    $metodo_pago = isset($_POST['metodo-pago']) ? $_POST['metodo-pago'] : '';
    $habitaciones_seleccionadas = isset($_POST['habitaciones']) ? $_POST['habitaciones'] : [];
    $servicios_seleccionados = isset($_POST['servicios']) ? $_POST['servicios'] : [];

    // Verificar si se seleccionó al menos una habitación
    if (empty($habitaciones_seleccionadas)) {
        echo "Debes seleccionar al menos una habitación.";
        exit();
    }

    // Iniciar una transacción
    $conexion->begin_transaction();

    try {
        // Actualizar los datos en la tabla reserva
        $sql_reserva = "UPDATE reserva SET Fecha_llegada = ?, Fecha_salida = ?, nro_adultos = ?, nro_niños = ?, total_habitaciones = ? WHERE ID = ?";
        $stmt_reserva = $conexion->prepare($sql_reserva);
        if (!$stmt_reserva) {
            throw new Exception("Error en la preparación de la consulta de actualización de reserva: " . $conexion->error);
        }
        $total_habitaciones = count($habitaciones_seleccionadas);
        $stmt_reserva->bind_param("ssiiii", $fecha_llegada, $fecha_salida, $num_adultos, $num_ninos, $total_habitaciones, $id_reserva);
        $stmt_reserva->execute();

        // Eliminar la asignación de habitaciones anteriores
        $sql_delete_habitaciones = "UPDATE habitacion SET estado = 'libre', id_reserva = NULL WHERE id_reserva = ?";
        $stmt_delete_habitaciones = $conexion->prepare($sql_delete_habitaciones);
        if (!$stmt_delete_habitaciones) {
            throw new Exception("Error en la preparación de la consulta de eliminación de asignación de habitaciones: " . $conexion->error);
        }
        $stmt_delete_habitaciones->bind_param("i", $id_reserva);
        $stmt_delete_habitaciones->execute();

        // Actualizar las habitaciones seleccionadas en la tabla habitacion
        $sql_update_habitacion = "UPDATE habitacion SET estado = 'ocupada', id_reserva = ? WHERE nro = ?";
        $stmt_update_habitacion = $conexion->prepare($sql_update_habitacion);
        if (!$stmt_update_habitacion) {
            throw new Exception("Error en la preparación de la consulta de actualización de habitación: " . $conexion->error);
        }
        foreach ($habitaciones_seleccionadas as $nro_habitacion) {
            $nro_habitacion = intval($nro_habitacion);
            $stmt_update_habitacion->bind_param("ii", $id_reserva, $nro_habitacion);
            $stmt_update_habitacion->execute();
        }

        // Actualizar los servicios asociados a la reserva
        $sql_delete_servicios = "DELETE FROM reservaservicio WHERE id_reserva = ?";
        $stmt_delete_servicios = $conexion->prepare($sql_delete_servicios);
        if (!$stmt_delete_servicios) {
            throw new Exception("Error en la preparación de la consulta de eliminación de servicios: " . $conexion->error);
        }
        $stmt_delete_servicios->bind_param("i", $id_reserva);
        $stmt_delete_servicios->execute();

        if (!empty($servicios_seleccionados)) {
            $sql_reserva_servicio = "INSERT INTO reservaservicio (id_reserva, id_servicio) VALUES (?, ?)";
            $stmt_reserva_servicio = $conexion->prepare($sql_reserva_servicio);
            if (!$stmt_reserva_servicio) {
                throw new Exception("Error en la preparación de la consulta de reserva_servicio: " . $conexion->error);
            }
            foreach ($servicios_seleccionados as $id_servicio) {
                $id_servicio = intval($id_servicio);
                $stmt_reserva_servicio->bind_param("ii", $id_reserva, $id_servicio);
                $stmt_reserva_servicio->execute();
            }
        }

        // Calcular el monto total
        $monto_total = calcularMontoTotal($conexion, $habitaciones_seleccionadas, $servicios_seleccionados);

        // Actualizar el monto total en la tabla pago
        $sql_pago = "UPDATE pago SET metodo_pago = ?, monto_total = ? WHERE id_reserva = ?";
        $stmt_pago = $conexion->prepare($sql_pago);
        if (!$stmt_pago) {
            throw new Exception("Error en la preparación de la consulta de actualización de pago: " . $conexion->error);
        }
        $stmt_pago->bind_param("sdi", $metodo_pago, $monto_total, $id_reserva);
        $stmt_pago->execute();

        // Confirmar la transacción
        $conexion->commit();

        // Redirigir a gestionar-reserva.php
        header("Location: gestion-reserva.php");
        exit();
    } catch (Exception $e) {
        // Deshacer la transacción en caso de error
        $conexion->rollback();
        echo "Error en la reserva: " . $e->getMessage();
    }
}

/**
 * Función para calcular el monto total de la reserva.
 */
function calcularMontoTotal($conexion, $habitaciones, $servicios)
{
    $monto_total = 0;

    // Calcular el total de las habitaciones
    if (!empty($habitaciones)) {
        $in_clause = implode(',', array_fill(0, count($habitaciones), '?'));
        $sql_habitaciones = "SELECT SUM(th.precio) as total FROM habitacion h
                             JOIN tipo_habitacion th ON h.id_tipo_habitacion = th.id 
                             WHERE h.nro IN ($in_clause)";
        $stmt_habitaciones = $conexion->prepare($sql_habitaciones);
        $stmt_habitaciones->bind_param(str_repeat('i', count($habitaciones)), ...$habitaciones);
        $stmt_habitaciones->execute();
        $result_habitaciones = $stmt_habitaciones->get_result();
        $row_habitaciones = $result_habitaciones->fetch_assoc();
        $monto_total += $row_habitaciones['total'];
    }

    // Calcular el total de los servicios
    if (!empty($servicios)) {
        $in_clause = implode(',', array_fill(0, count($servicios), '?'));
        $sql_servicios = "SELECT SUM(precio) as total FROM servicios WHERE id IN ($in_clause)";
        $stmt_servicios = $conexion->prepare($sql_servicios);
        $stmt_servicios->bind_param(str_repeat('i', count($servicios)), ...$servicios);
        $stmt_servicios->execute();
        $result_servicios = $stmt_servicios->get_result();
        $row_servicios = $result_servicios->fetch_assoc();
        $monto_total += $row_servicios['total'];
    }

    return $monto_total;
}
?>
