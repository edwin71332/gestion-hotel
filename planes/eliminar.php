<?php 
    include("../config/conexion.php");

    $conexion->query("SET FOREIGN_KEY_CHECKS=0");

    $Id = intval($_GET['id']);

    $sqlReserva = "DELETE FROM `planes_promociones` WHERE ID = $Id";
    $queryReserva = mysqli_query($conexion, $sqlReserva);

    if ($queryReserva === true) {

        header("location: planes.php");
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }   


    $conexion->query("SET FOREIGN_KEY_CHECKS=1");
?>