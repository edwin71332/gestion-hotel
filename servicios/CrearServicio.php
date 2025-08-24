<?php 
    include("../config/conexion.php");

    if (isset($_POST["BtnCrear"])) {
        if (empty($_POST["services"]) || empty($_POST["descripcion"]) || empty($_POST["tipo"]) || empty($_POST["precio"])) {
            echo '<div class="alert alert-danger">LOS CAMPOS ESTÁN VACÍOS</div>';
        } else {
            $servicio = $_POST["services"];
            $descripcion = $_POST["descripcion"];
            $tipo = $_POST["tipo"];
            $precio = $_POST["precio"];

            $ConsultarNombre = "SELECT COUNT(*) FROM servicios WHERE nombre = '$servicio'";
            $ResultadoNombre = mysqli_query($conexion, $ConsultarNombre);

            if($ResultadoNombre)
            {
                $fila = mysqli_fetch_array($ResultadoNombre);
                $cantidadNombre = $fila[0];

                if ($cantidadNombre > 0)
                {
                    echo '<div class="alert alert-danger">Ya existe ese servicio.</div>';
                }else{
                    $consultar = "INSERT INTO servicios(nombre, descripcion, tipo, precio)
                        VALUES ('$servicio','$descripcion','$tipo','$precio')";
                    $resultado = mysqli_query($conexion, $consultar);
    
                    if ($resultado) {
                        // Inserción exitosa, redirige al usuario a la página de inicio
                        header("location: ../servicios/servicios.php");
                        exit; // Detener la ejecución del script después de la redirección
                    } else {
                    echo '<div class="alert alert-danger">ERROR AL INSERTAR LOS DATOS</div>';
                    }
                }
            }
            
        }
    }
?>