<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Verificar si hay una sesión activa
  if (!isset($_SESSION['username'])) {
    header("Location: ../Acceso/Acceso.php");
    exit();
  }

  include("../config/conexion.php");

  // Recoger los datos del formulario
  $nro = $_POST['nro'];
  $piso = $_POST['piso'];
  $id_tipo_habitacion = $_POST['id_tipo_habitacion'];

  // Verificar si el número de habitación ya existe
  $sql = "SELECT nro FROM habitacion WHERE nro = ?";
  $stmt = $conexion->prepare($sql);

  if ($stmt === false) {
    die('Error en la preparación de la consulta: ' . $conexion->error);
  }

  $stmt->bind_param("i", $nro);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    // El número de habitación ya existe
    echo "<script>alert('El número de habitación ya está registrado.'); window.location.href='../habitaciones/crear_habitacion.php';</script>";
  } else {
    // Insertar el nuevo registro
    $sql = "INSERT INTO habitacion (nro, piso, id_tipo_habitacion) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    if ($stmt === false) {
      die('Error en la preparación de la consulta: ' . $conexion->error);
    }

    $stmt->bind_param("iii", $nro, $piso, $id_tipo_habitacion);
    if ($stmt->execute()) {
      header("location: habitaciones.php");
      echo "<script>alert('Habitación creada exitosamente.'); window.location.href='../habitaciones/habitaciones.php';</script>";
    } else {
      echo "<script>alert('Error al crear la habitación: " . $stmt->error . "'); window.location.href='../habitaciones/crear_habitacion.php';</script>";
    }
  }

  $stmt->close();
  $conexion->close();
}
