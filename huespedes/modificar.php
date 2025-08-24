<?php
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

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
  <link rel="stylesheet" href="nuevo_huesped.css">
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
 
    <?php 
      if(isset($_POST['BtnMod'])){
        $Id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $telefono = $_POST["tel"];
        $correo = $_POST["correo"];

        //update

        $sql = "UPDATE huesped SET nombre='$nombre',apellido='$apellido',telefono='$telefono',correo='$correo' WHERE Ci = $Id";
        $resultado = mysqli_query($conexion,$sql);

        if($resultado){
          echo "<script languaje='JavaScript'>alert('los datos se actualizaron correctamente');window.location.href='huespedes.php';</script>";
        }else
        {
          echo "<script languaje='JavaScript'>alert('los datos NO se actualizaron');location.assing('servicios.php');</script>";
        }
        mysqli_close($conexion);

      }else{
          $Id=$_GET['id'];
          $sql="SELECT * FROM huesped WHERE Ci=".$Id;
          $resultadoX = mysqli_query($conexion,$sql);
          $fila = mysqli_fetch_assoc($resultadoX);
          $nombre = $fila["nombre"];
          $apellido = $fila["apellido"];
          $telefono = $fila["telefono"];
          $correo = $fila["correo"];


          mysqli_close($conexion);
      }
    ?>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
          <div class="card mt-5">
            <div class="card-body">
              <h3 class="card-title text-center mb-4">Modificar Huesped</h3>
              <form method="post" action="" autocomplete="off">

              <input type="Hidden" name="id" value="<?php echo $id?>">
                <div class="form-group">
                  <label for="service">Nombre*</label>
                  <input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php echo $nombre ?>" required>
                </div>
                <div class="form-group">
                  <label for="Descripcion">Apellido*</label>
                  <input type="text" class="form-control" name="apellido" placeholder="apellido" value="<?php echo $apellido ?>" required>
                </div>
                <div class="form-group">
                  <label for="price">Telefono*</label>
                  <input type="number" class="form-control" name="tel" placeholder="telefono" value="<?php echo $telefono ?>" required>
                </div>
                <div class="form-group">
                  <label for="price">Correo*</label>
                  <input type="email" class="form-control" name="correo" placeholder="correo" value="<?php echo $correo ?>" required>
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