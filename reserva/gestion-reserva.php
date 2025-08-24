<?php
session_start();

$nombre = "";
$esEmpleado = false;
$esHuesped = false;

// Conexión a la base de datos
include("../config/conexion.php");

// Verificar si hay una sesión activa y el usuario está autenticado
if (isset($_SESSION['username'])) {
  $user = $_SESSION['username'];

  // Consulta SQL corregida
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

// Establecer la conexión usando mysqli
include_once("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Configuración de paginación
$itemsPorPagina = 10; // Número de registros por página
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($paginaActual - 1) * $itemsPorPagina;

// Consulta para la tabla reserva con paginación
$Consulta = "SELECT ID, reserva.Fecha_llegada, reserva.Fecha_salida, 
       reserva.nro_adultos, reserva.nro_niños, reserva.total_habitaciones,
       reserva.estado, reserva.id_huesped,
       huesped.nombre, huesped.apellido, huesped.telefono, huesped.correo,
       pago.metodo_pago, pago.monto_total   
FROM reserva
LEFT JOIN huesped ON reserva.id_huesped = huesped.Ci
LEFT JOIN pago ON reserva.id = pago.id_reserva
LIMIT ? OFFSET ?";

// Preparar y ejecutar la consulta
$stmt = $conexion->prepare($Consulta);
$stmt->bind_param("ii", $itemsPorPagina, $offset);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado) {
  $reservas = $resultado->fetch_all(MYSQLI_ASSOC);
  $resultado->free();
} else {
  die('Error al obtener los datos: ' . $conexion->error);
}

// Obtener el total de registros para la paginación
$ConsultaTotal = "SELECT COUNT(*) as total FROM reserva";
$resultadoTotal = $conexion->query($ConsultaTotal);
$totalRegistros = $resultadoTotal->fetch_assoc()['total'];
$totalPaginas = ceil($totalRegistros / $itemsPorPagina);

// Cerrar la conexión
$conexion->close();
?>



<!DOCTYPE html>
<html>

<head>
  <title>gestion-reserva</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="gestion-reserva.css">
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
  <!-- tabla de datos -->
  <div class="container">
    <h1>Gestión Reservas</h1>

    <div class="busqueda">
      <input type="text" id="filtro" placeholder="Buscar por ID o CI...">
    </div>

    <table id="reservas" class=" table table-responsive  table-striped table-bordered">
      <thead>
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
         <th>Acciones</th>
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
               <td>
                <select onchange="ejecutarAccion(this)">
                  <option selected disabled>Seleccionar</option>
                  <option value="nueva_reserva.php?id=<?php echo htmlspecialchars($reserva['id_huesped']); ?>">Crear</option>
                  <option value="detalles_reserva.php?id=<?php echo htmlspecialchars($reserva['ID']); ?>">Mostrar</option>
                  <option value="../reserva/modificar.php?id=<?php echo htmlspecialchars($reserva['ID']); ?>">Modificar</option>
                  <option value="../reserva/eliminar.php?id=<?php echo htmlspecialchars($reserva['ID']); ?>">Eliminar</option>
                </select>
              </td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='15' class='text-center'>No hay reservas disponibles</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <!-- Controles de paginación -->
    <nav aria-label="Page navigation">
      <ul class="pagination">
        <?php if ($paginaActual > 1) : ?>
          <li class="page-item">
            <a class="page-link" href="?pagina=<?php echo $paginaActual - 1; ?>" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++) : ?>
          <li class="page-item <?php echo $i == $paginaActual ? 'active' : ''; ?>">
            <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($paginaActual < $totalPaginas) : ?>
          <li class="page-item">
            <a class="page-link" href="?pagina=<?php echo $paginaActual + 1; ?>" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    // Función para redirigir según la opción seleccionada en el selector
    function ejecutarAccion(selectElement) {
      var selectedOption = selectElement.value;
      if (selectedOption) {
        window.location.href = selectedOption;
      }
    }
  </script>
</body>

</html>