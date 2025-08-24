<?php
session_start();

$nombre = "";
$esEmpleado = false;
$esHuesped = false;

// Verificar si hay una sesión activa y el usuario está autenticado
if (isset($_SESSION['username'])) {
  // Si el usuario está autenticado, obtener su información (nombre, etc.)
  include("../config/conexion.php");

  $username = $_SESSION['username'];

  // Obtener el id_huesped a partir del username
  $sql_id_huesped = "SELECT id_huesped FROM usuario WHERE username = ?";
  $stmt_id_huesped = $conexion->prepare($sql_id_huesped);
  $stmt_id_huesped->bind_param("s", $username);
  $stmt_id_huesped->execute();
  $resultado_id_huesped = $stmt_id_huesped->get_result();

  if ($resultado_id_huesped->num_rows > 0) {
    $data_id_huesped = $resultado_id_huesped->fetch_assoc();
    $id_huesped = $data_id_huesped['id_huesped'];

    // Obtener el nombre del huesped desde la tabla huesped
    $sql_nombre = "SELECT nombre FROM huesped WHERE ci = ?";
    $stmt_nombre = $conexion->prepare($sql_nombre);
    $stmt_nombre->bind_param("s", $id_huesped);
    $stmt_nombre->execute();
    $resultado_nombre = $stmt_nombre->get_result();

    if ($resultado_nombre->num_rows > 0) {
      $data_nombre = $resultado_nombre->fetch_assoc();
      $nombre = $data_nombre['nombre'];
    } else {
      // Manejar el caso en el que no se encuentra el huesped
      $nombre = "";
    }

    // Verificar el rol del usuario (empleado o huésped)
    $sql_usuario = "SELECT nivel FROM usuario WHERE username = ?";
    $stmt_usuario = $conexion->prepare($sql_usuario);
    $stmt_usuario->bind_param("s", $username);
    $stmt_usuario->execute();
    $resultado_usuario = $stmt_usuario->get_result();
    if ($resultado_usuario->num_rows > 0) {
      $data_usuario = $resultado_usuario->fetch_assoc();
      if ($data_usuario['nivel'] == 'empleado') {
        $esEmpleado = true;
      }
      if ($data_usuario['nivel'] == 'huesped') {
        $esHuesped = true;
      }
    }
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Registro</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="nuevo_huesped.css">
</head>

<body>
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
    <a href="#">PLANES Y PROMOCIONES</a>
    <a href="#">CONTÁCTANOS</a>
    <?php if (isset($_SESSION['username'])) : ?>
      <!-- Mostrar opciones adicionales si el usuario está autenticado -->
      <a href="../Acceso/logout.php">CERRAR SESION</a>
    <?php else : ?>
      <!-- Mostrar opción de login si no está autenticado -->
      <a href="../Acceso/Acceso.php">ACCEDER</a>
    <?php endif; ?>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-4">
        <div class="card mt-5">
          <div class="card-body">
            <h3 class="card-title text-center mb-4">Registrar Nuevo Huesped</h3>
            <?php
            include("nuevo_huesped_conex.php");
            ?>
            <form method="post" action="" autocomplete="off">
              <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" title="El nombre no puede contener números ni caracteres especiales." placeholder="Nombre" required>

              </div>

              <div class="form-group">
                <label for="Apellido">Apellido</label>
                <input type="text" class="form-control" id="Apellido" name="Apellido" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" title="El nombre no puede contener números ni caracteres especiales." placeholder="Apellido">
              </div>

              <div class="form-group">
                <label for="cedula">Cédula o Documento de Identidad</label>
                <input type="number" class="form-control" id="cedula" name="cedula" placeholder="Ingresa su documento de Identidad">
              </div>

              <div class="form-group">
                <label for="Telefono">Teléfono</label>
                <input type="tel" class="form-control" id="Telefono" name="telefono" placeholder="Ingresa su Teléfono">
              </div>

              <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Ingresa tu correo electrónico">
              </div>

              <div class="form-group">
                <label for="username">Nombre de Usuario</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Username">
              </div>

              <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Ingresa una contraseña">
              </div>

              <div class="form-group">
                <label for="confirmPassword">Confirmar Contraseña</label>
                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirma tu contraseña">
              </div>

              <button type="submit" class="btn btn-primary btn-block" name="Reg_btn">Enviar</button>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


</body>

</html>