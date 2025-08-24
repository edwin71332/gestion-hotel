<?php
 include("../config/conexion.php");

if (isset($_POST["BtnLogin"])) {
    if (empty($_POST["username"]) || empty($_POST["password"])) {
        echo '<div class="alert alert-danger">LOS CAMPOS ESTÁN VACÍOS</div>';
    } else {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $_SESSION['username'] =$username;

        // Consulta para verificar las credenciales del usuario
        $consultausername = "SELECT * FROM usuario WHERE username = '$username' AND pass = '$password'";
        $resultadousername = mysqli_query($conexion, $consultausername);

        if ($datos = mysqli_fetch_object($resultadousername)) {
            // Inicio de sesión exitoso, redirige al usuario a la página de inicio
            header("location: ../inicio/Inicio.php");

            exit; // Importante: detener la ejecución del script después de la redirección
        } else {
            echo '<div class="alert alert-danger">ACCESO DENEGADO</div>';
        }
    }
}
?>