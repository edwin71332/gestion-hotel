<?php
// Inicializar sesión y variables
session_start();
$nombre = "";
$esEmpleado = false;
$esHuesped = false;
$Id = intval($_GET['id']);

// Verificar sesión activa y usuario autenticado
if (isset($_SESSION['username'])) {
  include("../config/conexion.php");
  $user = $_SESSION['username'];
  $sql = "SELECT username, nivel FROM usuario WHERE username=?";
  $stmt = $conexion->prepare($sql);
  if ($stmt === false) {
    die('Error en la preparación de la consulta: ' . $conexion->error);
  }
  $stmt->bind_param("s", $user);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    $nombre = htmlspecialchars($data['username']); // Evitar XSS
    if ($data['nivel'] == 'empleado') {
      $esEmpleado = true;
    }
    if ($data['nivel'] == 'huesped') {
      $esHuesped = true;
    }
  } else {
    $nombre = "";
  }
}

// Establecer conexión
include_once("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Consulta para la tabla reserva
$Consulta = "SELECT ID, reserva.Fecha_llegada, reserva.Fecha_salida, 
       reserva.nro_adultos, reserva.nro_niños, reserva.total_habitaciones,
       reserva.estado, reserva.id_huesped, reserva.id_plan,
       huesped.nombre, huesped.apellido, huesped.telefono, huesped.correo,
       pago.metodo_pago, pago.monto_total   
FROM reserva
LEFT JOIN huesped ON reserva.id_huesped = huesped.Ci
LEFT JOIN pago ON reserva.id = pago.id_reserva
WHERE reserva.ID = ?";

$stmt = $conexion->prepare($Consulta);
if ($stmt === false) {
  die('Error en la preparación de la consulta de reserva: ' . $conexion->error);
}
$stmt->bind_param("i", $Id);
$stmt->execute();
$result = $stmt->get_result();

$reservas = [];
if ($result->num_rows > 0) {
  while ($data = $result->fetch_assoc()) {
    $reservas[] = $data;
  }
}

$stmt->free_result();
$stmt->close();

// Consulta para obtener habitaciones asociadas a la reserva
$Consulta2 = "SELECT h.nro, h.piso, t.tipo AS tipo_habitacion, h.id_reserva, h.estado,
                t.precio
             FROM habitacion h 
             JOIN tipo_habitacion t ON h.id_tipo_habitacion = t.id
             WHERE h.id_reserva = ?";

$stmt = $conexion->prepare($Consulta2);
if ($stmt === false) {
  die('Error en la preparación de la consulta de habitaciones: ' . $conexion->error);
}
$stmt->bind_param("i", $Id);
$stmt->execute();
$result = $stmt->get_result();

$habitaciones = [];
if ($result->num_rows > 0) {
  while ($data = $result->fetch_assoc()) {
    $habitaciones[] = $data;
  }
}

$stmt->free_result();
$stmt->close();

// Consulta para obtener servicios asociados a la reserva
$Consulta3 = "SELECT s.id, s.nombre, s.descripcion, s.precio
             FROM servicios s
             JOIN reservaservicio rs ON s.id = rs.id_servicio
             WHERE rs.id_reserva = ?";

$stmt = $conexion->prepare($Consulta3);
if ($stmt === false) {
  die('Error en la preparación de la consulta de servicios: ' . $conexion->error);
}
$stmt->bind_param("i", $Id);
$stmt->execute();
$result = $stmt->get_result();

$servicios = [];
if ($result->num_rows > 0) {
  while ($data = $result->fetch_assoc()) {
    $servicios[] = $data;
  }
}

$stmt->free_result();
$stmt->close();

// Consulta para obtener el plan de promoción asociado a la reserva
$Consulta4 = "SELECT p.ID, p.Nombre, p.Descripcion, p.Precio
             FROM planes_promociones p
             WHERE p.ID = (
                 SELECT reserva.id_plan
                 FROM reserva
                 WHERE reserva.ID = ?
             )";

$stmt = $conexion->prepare($Consulta4);
if ($stmt === false) {
  die('Error en la preparación de la consulta de planes promocionales: ' . $conexion->error);
}
$stmt->bind_param("i", $Id);
$stmt->execute();
$result = $stmt->get_result();

// Inicializar la variable para el plan de promoción
$planPromocion = [];

// Si hay resultados, almacenar en la variable
if ($result->num_rows > 0) {
  $planPromocion = $result->fetch_assoc();
}

$stmt->free_result();
$stmt->close();

// Cerrar la conexión
$conexion->close();
?>

<!DOCTYPE html>
<html>

<head>
  <title>Detalles Reserva</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="detalles_reserva.css">
  <script src="gestion-reserva.js"></script>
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

  <!-- tabla de datos -->
  <div class="container">
    <table id="reservas" class="table table-striped table-bordered">
      <h2>Detalles Reserva</h2>
      <thead>
        <tr>
          <th>ID</th>
          <th>CI</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Teléfono</th>
          <th>Correo</th>
          <th>Fecha llegada</th>
          <th>Fecha salida</th>
          <th>Nro adultos</th>
          <th>Nro Niños</th>
          <th>Total habit</th>
          <th>Metodo pago</th>
          <th>Monto Total</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (!empty($reservas)) {
          foreach ($reservas as $reserva) {
        ?>
            <tr>
              <td><?php echo htmlspecialchars($reserva['ID']) ?></td>
              <td><?php echo htmlspecialchars($reserva['id_huesped']) ?></td>
              <td><?php echo htmlspecialchars($reserva['nombre']) ?></td>
              <td><?php echo htmlspecialchars($reserva['apellido']) ?></td>
              <td><?php echo htmlspecialchars($reserva['telefono']) ?></td>
              <td><?php echo htmlspecialchars($reserva['correo']) ?></td>
              <td><?php echo htmlspecialchars($reserva['Fecha_llegada']) ?></td>
              <td><?php echo htmlspecialchars($reserva['Fecha_salida']) ?></td>
              <td><?php echo htmlspecialchars($reserva['nro_adultos']) ?></td>
              <td><?php echo htmlspecialchars($reserva['nro_niños']) ?></td>
              <td><?php echo htmlspecialchars($reserva['total_habitaciones']) ?></td>
              <td><?php echo htmlspecialchars($reserva['metodo_pago']) ?></td>
              <td><?php echo htmlspecialchars($reserva['monto_total']) ?></td>
              <td><?php echo htmlspecialchars($reserva['estado']) ?></td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='15' class='text-center'>No hay reservas disponibles</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <table id="habitaciones" class="table table-striped table-bordered">
      <h2>Habitaciones</h2>
      <thead>
        <tr>
          <th>Nro_habitación</th>
          <th>Piso</th>
          <th>Tipo de habitación</th>
          <th>ID Reserva</th>
          <th>Precio</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (!empty($habitaciones)) {
          foreach ($habitaciones as $habitacion) {
        ?>
            <tr>
              <td><?php echo htmlspecialchars($habitacion['nro']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['piso']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['tipo_habitacion']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['id_reserva']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['precio']) ?></td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='5' class='text-center'>No hay habitaciones asociadas a esta reserva</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <table id="servicios" class="table table-striped table-bordered">
      <h2>Servicios</h2>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (!empty($servicios)) {
          foreach ($servicios as $servicio) {
        ?>
            <tr>
              <td><?php echo htmlspecialchars($servicio['id']) ?></td>
              <td><?php echo htmlspecialchars($servicio['nombre']) ?></td>
              <td><?php echo htmlspecialchars($servicio['descripcion']) ?></td>
              <td><?php echo htmlspecialchars($servicio['precio']) ?></td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='4' class='text-center'>No hay servicios asociados a esta reserva</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <table id="servicios" class="table table-striped table-bordered">
      <h2>Planes</h2>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (!empty($planPromocion)) {
         ?>
            <tr>
              <td><?php echo htmlspecialchars($planPromocion['ID']) ?></td>
              <td><?php echo htmlspecialchars($planPromocion['Nombre']) ?></td>
              <td><?php echo htmlspecialchars($planPromocion['Descripcion']) ?></td>
              <td><?php echo htmlspecialchars($planPromocion['Precio']) ?></td>
            </tr>
        <?php
         } else {
          echo "<tr><td colspan='4' class='text-center'>No hay servicios asociados a esta reserva</td></tr>";
        }
        ?>
      </tbody>
    </table>

    

      

  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>