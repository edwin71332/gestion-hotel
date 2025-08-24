<?php
include("../config/conexion.php");

// Verificar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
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

    // Obtener el id_huesped del usuario en sesión
    session_start();
    $username = $_SESSION['username'];
    $sql_huesped = "SELECT id_huesped FROM usuario WHERE username = ?";
    $stmt_huesped = $conexion->prepare($sql_huesped);
    $stmt_huesped->bind_param("s", $username);
    $stmt_huesped->execute();
    $result_huesped = $stmt_huesped->get_result();

    if ($result_huesped->num_rows > 0) {
        $data_huesped = $result_huesped->fetch_assoc();
        $id_huesped = $data_huesped['id_huesped'];
    } else {
        echo "No se encontró el ID del huésped para el usuario en sesión.";
        exit();
    }

    // Iniciar una transacción
    $conexion->begin_transaction();

    try {
        // Insertar datos en la tabla reserva
        $sql_reserva = "INSERT INTO reserva (Fecha_llegada, Fecha_salida, nro_adultos, nro_niños, estado, total_habitaciones, id_huesped) VALUES (?, ?, ?, ?, 'procesada', ?, ?)";
        $stmt_reserva = $conexion->prepare($sql_reserva);
        if (!$stmt_reserva) {
            throw new Exception("Error en la preparación de la consulta de reserva: " . $conexion->error);
        }
        $total_habitaciones = count($habitaciones_seleccionadas);
        $stmt_reserva->bind_param("ssiiis", $fecha_llegada, $fecha_salida, $num_adultos, $num_ninos, $total_habitaciones, $id_huesped);
        $stmt_reserva->execute();
        $id_reserva = $stmt_reserva->insert_id;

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

        // Insertar datos en la tabla reserva_servicios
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

        // Calcular el monto total (esto puede depender de la lógica específica de tu sistema)
        $monto_total = calcularMontoTotal($conexion, $habitaciones_seleccionadas, $servicios_seleccionados);

        // Insertar datos en la tabla pago
        $sql_pago = "INSERT INTO pago (id_reserva, metodo_pago, monto_total) VALUES (?, ?, ?)";
        $stmt_pago = $conexion->prepare($sql_pago);
        if (!$stmt_pago) {
            throw new Exception("Error en la preparación de la consulta de pago: " . $conexion->error);
        }
        $stmt_pago->bind_param("isd", $id_reserva, $metodo_pago, $monto_total);
        $stmt_pago->execute();

        // Confirmar la transacción
        $conexion->commit();

        // Redirigir a mensaje.php
        header("Location: mensaje.php");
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
