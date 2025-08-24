<?php 
    include("../config/conexion.php");

    $conexion->query("SET FOREIGN_KEY_CHECKS=0");

    $Id = intval($_GET['id']);

    $sqlReserva = "DELETE FROM servicios WHERE id = $Id";
    $queryReserva = mysqli_query($conexion, $sqlReserva);

    if ($queryReserva === true) {
        header("location: servicios.php");

     } else {
        echo "Error al eliminar la reserva: " . mysqli_error($conexion);
    }   


    $conexion->query("SET FOREIGN_KEY_CHECKS=1");
?>