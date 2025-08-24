<?php 
    include("../config/conexion.php");

    if (isset($_POST["BtnCrear"])) {
        if (empty($_POST["Plan"]) || empty($_POST["descripcion"]) || empty($_POST["precio"])) {
            echo '<div class="alert alert-danger">LOS CAMPOS ESTÁN VACÍOS</div>';
        } else {
            $Plan = $_POST["Plan"];
            $descripcion = $_POST["descripcion"];
            $precio = $_POST["precio"];

            $ConsultarNombre = "SELECT COUNT(*) FROM planes_promociones WHERE Nombre = '$Plan'";
            $ResultadoNombre = mysqli_query($conexion, $ConsultarNombre);

            if($ResultadoNombre)
            {
                $fila = mysqli_fetch_array($ResultadoNombre);
                $cantidadNombre = $fila[0];

                if ($cantidadNombre > 0)
                {
                    echo '<div class="alert alert-danger">Ya existe ese Plan.</div>';
                }else{
                    $consultar = "INSERT INTO planes_promociones(Nombre, Descripcion, Precio)
                        VALUES ('$Plan','$descripcion','$precio')";
                    $resultado = mysqli_query($conexion, $consultar);
    
                    if ($resultado) {
                        // Inserción exitosa, redirige al usuario a la página de inicio
                        header("location: planes.php");
                        exit; // Detener la ejecución del script después de la redirección
                    } else {
                    echo '<div class="alert alert-danger">ERROR AL INSERTAR LOS DATOS</div>';
                    }
                }
            }
            
        }
    }
?>