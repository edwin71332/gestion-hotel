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

// Número de registros por página
$registrosPorPagina = 10;

// Obtener el número de página actual desde la URL
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$paginaActual = $paginaActual < 1 ? 1 : $paginaActual;

// Calcular el inicio del rango de registros
$inicio = ($paginaActual - 1) * $registrosPorPagina;

// Consulta para obtener los servicios con paginación
$Consulta = "SELECT id, nombre, descripcion, tipo, precio FROM servicios LIMIT $inicio, $registrosPorPagina";
if ($resultado = $conexion->query($Consulta)) {
  $servicios = $resultado->fetch_all(MYSQLI_ASSOC);
  $resultado->free();
} else {
  die('Error al obtener los datos: ' . $conexion->error);
}

// Obtener el número total de registros para calcular las páginas
$ConsultaTotal = "SELECT COUNT(*) as total FROM servicios";
if ($resultadoTotal = $conexion->query($ConsultaTotal)) {
  $totalRegistros = $resultadoTotal->fetch_assoc()['total'];
  $resultadoTotal->free();
} else {
  die('Error al obtener el total de registros: ' . $conexion->error);
}

// Calcular el número total de páginas
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);

// Cerrar la conexión
$conexion->close();
?>


<!DOCTYPE html>
<html>

<head>
  <title>Servicios</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="servicios.css">
</head>

<body>
  <!-- barra de navegacion -->
  <div class="navbar">
    <a href="../inicio/inicio.php">INICIO</a>
    <?php if ($esEmpleado) : ?>
      <a href="../huespedes/huespedes.php">HUESPEDES</a>
    <?php endif; ?>

    <?php if ($esHuesped) : ?>
      <a href="../reserva/reseva.php">RESERVAS</a>
    <?php endif; ?>

    <?php if ($esEmpleado) : ?>
      <a href="../reserva/gestion-reserva.php">GESTIONAR RESERVA</a>
    <?php endif; ?>
    <?php if ($esEmpleado) : ?>
      <a href="../servicios/servicios.php">SERVICIOS</a>
    <?php endif; ?>

    <?php if ($esEmpleado) : ?>
      <a href="../habitaciones/habitaciones.php">HABITACIONES</a>
    <?php endif; ?>
    <?php if ($esEmpleado) : ?>
      <a href="../Tipo_habitacion/Tipos.php">TIPO DE HABITACIONES</a>
    <?php endif; ?>
    <a href="../planes/planes.php">PLANES Y PROMOCIONES</a>
    <a href="#">CONTÁCTANOS</a>
    <?php if (isset($_SESSION['username'])) : ?>
      <a href="../Acceso/logout.php">CERRAR SESION</a>
    <?php else : ?>
      <a href="../Acceso/Acceso.php">ACCEDER</a>
    <?php endif; ?>
  </div>

  <!-- tabla de datos -->
  <div class="container">
    <h1>Servicios</h1>
    <div class="acciones">
      <div class="crear">
        <a href="crear.php" class="boton">Nuevo Servicio</a>
      </div>

      <div class="busqueda">
        <input type="text" id="filtro" placeholder="Buscar CI...">
      </div>
    </div>

    <table id="reservas" class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Tipo</th>
          <th>Precio</th>
          <th>Acciones</th>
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
              <td><?php echo htmlspecialchars($servicio['tipo']) ?></td>
              <td><?php echo htmlspecialchars($servicio['precio']) ?></td>
              <td>
                <select onchange="ejecutarAccion(this)">
                  <option selected disabled>Seleccionar</option>
                  <option value="../servicios/modificar.php?id=<?php echo htmlspecialchars($servicio['id']); ?>">Modificar</option>
                  <option value="../servicios/eliminar.php?id=<?php echo htmlspecialchars($servicio['id']); ?>">Eliminar</option>
                </select>
              </td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='6' class='text-center'>No hay servicios disponibles</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <!-- Paginación -->
    <div class="pagination">
      <?php if ($paginaActual > 1) : ?>
        <a href="?pagina=<?php echo ($paginaActual - 1); ?>">&laquo;</a>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $totalPaginas; $i++) : ?>
        <a href="?pagina=<?php echo $i; ?>" class="<?php echo ($i == $paginaActual) ? 'active' : ''; ?>"><?php echo $i; ?></a>
      <?php endfor; ?>
      <?php if ($paginaActual < $totalPaginas) : ?>
        <a href="?pagina=<?php echo ($paginaActual + 1); ?>">&raquo;</a>
      <?php endif; ?>
    </div>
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