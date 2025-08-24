<?php
include("../config/conexion.php");

$nivel = "huesped";

// Verifica si los campos no están vacíos
if (isset($_POST["Reg_btn"])) {
    if (
        strlen($_POST['nombre']) >= 1 &&
        strlen($_POST['Apellido']) >= 1 &&
        strlen($_POST['cedula']) >= 1 &&
        strlen($_POST['telefono']) >= 1 &&
        strlen($_POST['email']) >= 1 &&
        strlen($_POST['username']) >= 1 &&
        strlen($_POST['password']) >= 1 &&
        strlen($_POST['confirmPassword']) >= 1
    ) {
        $nombre = trim($_POST['nombre']);
        $Apellido = trim($_POST['Apellido']);
        $cedula = trim($_POST['cedula']);
        $telefono = trim($_POST['telefono']);
        $email = trim($_POST['email']);
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $confirmPassword = trim($_POST['confirmPassword']);

        // Consulta para verificar si la cédula ya existe en la base de datos
        $consultaCedula = "SELECT COUNT(*) FROM huesped WHERE CI = '$cedula'";
        $resultadoCedula = mysqli_query($conexion, $consultaCedula);

        if ($resultadoCedula) {
            $fila = mysqli_fetch_array($resultadoCedula);
            $cantidadRegistrosCedula = $fila[0];

            // Consulta para verificar si el teléfono ya está registrado
            $consultaTelefono = "SELECT COUNT(*) FROM huesped WHERE telefono = '$telefono'";
            $resultadoTelefono = mysqli_query($conexion, $consultaTelefono);
            $filaTelefono = mysqli_fetch_array($resultadoTelefono);
            $cantidadRegistrosTelefono = $filaTelefono[0];

            // Consulta para verificar si el correo electrónico ya está registrado
            $consultaEmail = "SELECT COUNT(*) FROM usuario WHERE correo = '$email'";
            $resultadoEmail = mysqli_query($conexion, $consultaEmail);
            $filaEmail = mysqli_fetch_array($resultadoEmail);
            $cantidadRegistrosEmail = $filaEmail[0];

            // Consulta para verificar si el username ya está registrado
            $consultausername = "SELECT COUNT(*) FROM usuario WHERE username = '$username'";
            $resultadousername = mysqli_query($conexion, $consultausername);
            $filausername = mysqli_fetch_array($resultadousername);
            $cantidadRegistrosusername = $filausername[0];

            if ($cantidadRegistrosCedula > 0) {
                echo '<div class="alert alert-danger">La cédula ya está registrada. Por favor, utiliza otra.</div>';
            } elseif ($cantidadRegistrosTelefono > 0) {
                echo '<div class="alert alert-danger">El teléfono ya está registrado. Por favor, utiliza otro.</div>';
            } elseif ($cantidadRegistrosEmail > 0) {
                echo '<div class="alert alert-danger">El correo electrónico ya está registrado. Por favor, utiliza otro.</div>';
            } elseif ($cantidadRegistrosusername > 0) {
                echo '<div class="alert alert-danger">El nombre de usuario ya está registrado. Por favor, utiliza otro.</div>';
            } else {
                if ($password === $confirmPassword) {
                    // Inicia la transacción
                    mysqli_begin_transaction($conexion);

                    // Consulta para insertar en la tabla de usuario
                    $consultausuario = "INSERT INTO usuario(username, pass, correo, nivel,id_huesped) 
                                         VALUES ('$username', '$password', '$email', '$nivel','$cedula')";
                    $resultadousuario = mysqli_query($conexion, $consultausuario);

                    // Consulta para insertar en la tabla de huespedes
                    $consultaHuesped = "INSERT INTO huesped(nombre, Apellido, CI, telefono, correo) 
                                        VALUES ('$nombre', '$Apellido', '$cedula', '$telefono', '$email')";
                    $resultadoHuesped = mysqli_query($conexion, $consultaHuesped);

                    // Verifica si ambas consultas fueron exitosas
                    if ($resultadousuario && $resultadoHuesped) {
                        // Confirma la transacción
                        mysqli_commit($conexion);
                        header("Location: huespedes.php");
                        exit();
                    } else {
                        // Revierte la transacción
                        mysqli_rollback($conexion);
                        echo '<div class="alert alert-danger">Hubo un error al registrar el usuario. Por favor, inténtalo de nuevo.</div>';
                    }
                } else {
                    echo '<div class="alert alert-danger">Las contraseñas no son iguales. Por favor, inténtalo de nuevo.</div>';
                }
            }
        } else {
            echo '<div class="alert alert-danger">Error en la consulta de cédula. Por favor, inténtalo de nuevo.</div>';
        }
    } else {
        echo '<div class="alert alert-danger">Los campos están vacíos.</div>';
    }
}
