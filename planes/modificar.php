<?php
session_start();

$id_Plan = isset($_GET['id']) ? intval($_GET['id']) : 0;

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

<?php
include("../config/conexion.php");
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
    <?php
    if (isset($_POST['BtnMod'])) {
      $Id = $_POST["id"];
      $nombre = $_POST["services"];
      $descripcion = $_POST["descripcion"];
      $precio = $_POST["precio"];

      //update

      $sql = "UPDATE planes_promociones SET Nombre='$nombre',Descripcion='$descripcion',Precio='$precio' WHERE ID = $Id";
      $resultado = mysqli_query($conexion, $sql);

      if ($resultado) {
        echo "<script languaje='JavaScript'>alert('los datos se actualizaron correctamente');window.location.href='planes.php';</script>";
        exit;
      } else {
        echo "<script languaje='JavaScript'>alert('los datos NO se actualizaron');location.assing('servicios.php');</script>";
      }
      mysqli_close($conexion);
    } else {
      $Id = $_GET['id'];
      $sql = "SELECT * FROM planes_promociones WHERE ID=" . $Id;
      $resultadoX = mysqli_query($conexion, $sql);
      $fila = mysqli_fetch_assoc($resultadoX);
      $nombre = $fila["Nombre"];
      $descripcion = $fila["Descripcion"];
      $precio = $fila["Precio"];

      mysqli_close($conexion);
    }
    ?>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
          <div class="card mt-5">
            <div class="card-body">
              <h3 class="card-title text-center mb-4">Modificar Plan</h3>
              <form method="post" action="" autocomplete="off">

                <input type="Hidden" name="id" value="<?php echo $id_Plan ?>">
                <div class="form-group">
                  <label for="service">Nombre del servicio*</label>
                  <input type="text" class="form-control" name="services" placeholder="Nombre del servicio" value="<?php echo $nombre ?>" required>
                </div>
                <div class="form-group">
                  <label for="Descripcion">Descripción*</label>
                  <input type="text" class="form-control" name="descripcion" placeholder="Descripción" value="<?php echo $descripcion ?>" required>
                </div>
                <div class="form-group">
                  <label for="price">Precio*</label>
                  <input type="number" class="form-control" name="precio" placeholder="Precio" value="<?php echo $precio ?>" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block" name="BtnMod">Modificar</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>

  </html>