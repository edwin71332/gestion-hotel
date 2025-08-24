<?php
include("../config/conexion.php");

if (isset($_POST["BtnCrear"])) {
    if (empty($_POST["tipo"]) || empty($_POST["precio"]) || empty($_POST["descripcion"])) {
        echo '<div class="alert alert-danger">LOS CAMPOS ESTÁN VACÍOS</div>';
    } else {

        $tipo = $_POST["tipo"];
        $precio = $_POST["precio"];
        $descripcion = $_POST["descripcion"];

        $ConsultarNombre = "SELECT COUNT(*) FROM tipo_habitacion WHERE tipo ='$tipo'";
        $ResultadoNombre = mysqli_query($conexion, $ConsultarNombre);

        if ($ResultadoNombre) {
            $fila = mysqli_fetch_array($ResultadoNombre);
            $cantidadNombre = $fila[0];

            if ($cantidadNombre > 0) {
                echo '<div class="alert alert-danger">Ya existe ese tipo de habitacion.</div>';
            } else {
                $consultar = "INSERT INTO tipo_habitacion(tipo, precio, descripcion) 
                    VALUES ('$tipo','$precio','$descripcion')";
                $resultado = mysqli_query($conexion, $consultar);

                if ($resultado) {
                    header("location: tipos.php");
                    exit;
                } else {
                    echo '<div class="alert alert-danger">ERROR AL INSERTAR LOS DATOS</div>';
                }
            }
        }
    }
}
