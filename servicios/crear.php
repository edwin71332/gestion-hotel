<?php
session_start();

$nombre = "";
$esEmpleado = false;
$esHuesped = false;

// Verificar si hay una sesión activa y el usuario está autenticado
if (isset($_SESSION['username'])) {
  // Si el usuario está autenticado, obtener su información (nombre, etc.)
  include("../config/conexion.php");

  $user = $_SESSION['username'];

  // Consulta SQL corregida
  $sql = "SELECT username, nivel FROM usuario WHERE username=?";
  $stmt = $conexion->prepare($sql);

  // Verificar si la preparación de la consulta fue exitosa
  if ($stmt === false) {
    die('Error en la preparación de la consulta: ' . $conexion->error);
  }

  $stmt->bind_param("s", $user);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    // Si se encuentra el usuario, obtener los datos
    $data = $result->fetch_assoc();
    $nombre = htmlspecialchars($data['username']); // Evitar XSS
    // Verificar el nivel del usuario
    if ($data['nivel'] == 'empleado') {
      $esEmpleado = true;
    }
    if ($data['nivel'] == 'huesped') {
      $esHuesped = true;
    }
  } else {
    // Manejar el caso en el que no se encuentra el usuario
    $nombre = "";
  }
}

// Establecer la conexión usando mysqli
include_once("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Consulta para la tabla reserva usando mysqli
$Consulta = "SELECT id, nombre, descripcion, tipo, precio FROM servicios";


if ($resultado = $conexion->query($Consulta)) {
  $servicios = $resultado->fetch_all(MYSQLI_ASSOC);
  $resultado->free();
} else {
  die('Error al obtener los datos: ' . $conexion->error);
}

// Cerrar la conexión
$conexion->close();
?>


<!DOCTYPE html>
<html>

<head>
  <title>Servicios</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="servicios.css">
  <script src="servicios.js"></script>
</head>

<body>
  <!-- barra de navegacion -->
  <div class="navbar">
    <a href="../inicio/inicio.php">INICIO</a>
    <?php if ($esEmpleado) : ?>
      <!-- Mostrar opción de "MOSTRAR HUESPEDES" solo si el usuario tiene rol de "empleado" -->
      <a href="../huespedes/huespedes.php">HUESPEDES</a>
    <?php endif; ?>

    <?php if ($esHuesped) : ?>
      <!-- Mostrar opción de "RESERVAS" solo si el usuario tiene rol de "huesped" -->
      <a href="../reserva/reseva.php">RESERVAS</a>
    <?php endif; ?>


    <?php if ($esEmpleado) : ?>
      <!-- Mostrar opción de "GESTIONAR RESERVA" solo si el usuario tiene rol de "empleado" -->
      <a href="../reserva/gestion-reserva.php">GESTIONAR RESERVA</a>
    <?php endif; ?>
    <?php if ($esEmpleado) : ?>
      <!-- Mostrar opción de "SERVICIOS" solo si el usuario tiene rol de "empleado" -->
      <a href="../servicios/servicios.php">SERVICIOS</a>
    <?php endif; ?>

    <?php if ($esEmpleado) : ?>
      <!-- Mostrar opción de "HABITACIONES" solo si el usuario tiene rol de "empleado" -->
      <a href="../habitaciones/habitaciones.php">HABITACIONES</a>
    <?php endif; ?>
    <?php if ($esEmpleado) : ?>
      <!-- Mostrar opción de "HABITACIONES" solo si el usuario tiene rol de "empleado" -->
      <a href="../Tipo_habitacion/Tipos.php">TIPO DE HABITACIONES</a>
    <?php endif; ?>
    <a href="../planes/planes.php">PLANES Y PROMOCIONES</a>
    <a href="#">CONTÁCTANOS</a>
    <?php if (isset($_SESSION['username'])) : ?>
      <!-- Mostrar opciones adicionales si el usuario está autenticado -->
      <a href="../Acceso/logout.php">CERRAR SESION</a>
    <?php else : ?>
      <!-- Mostrar opción de login si no está autenticado -->
      <a href="../Acceso/Acceso.php">ACCEDER</a>
    <?php endif; ?>
  </div>
  <!DOCTYPE html>
  <html>

  <head>
    <title>Nuevo Servicio</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="crear.css">
  </head>

  <body>

    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
          <div class="card mt-5">
            <div class="card-body">
              <h3 class="card-title text-center mb-4">Nuevo Servicio</h3>
              <?php
              include("CrearServicio.php");
              ?>
              <form method="post" action="" autocomplete="off">
                <div class="form-group">
                  <label for="service">Nombre del servicio*</label>
                  <input type="text" class="form-control" name="services" placeholder="Nombre del servicio" required>
                </div>
                <div class="form-group">
                  <label for="Descripcion">Descripción*</label>
                  <input type="text" class="form-control" name="descripcion" placeholder="Descripción" required>
                </div>
                <div class="form-group">
                  <label for="type">Tipo*</label>
                  <input type="text" class="form-control" name="tipo" placeholder="Tipo" required>
                </div>
                <div class="form-group">
                  <label for="price">Precio*</label>
                  <input type="number" class="form-control" name="precio" placeholder="Precio" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block" name="BtnCrear">CREAR</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>

  </html>