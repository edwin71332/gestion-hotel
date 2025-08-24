<?php
session_start();

$nombre = "";
$esEmpleado = false;
$esHuesped = false;

// Verificar si hay una sesión activa y el usuario está autenticado
if (isset($_SESSION['username'])) {
  include("../config/conexion.php");

  $user = $_SESSION['username'];

  // Consulta SQL para obtener el nivel del usuario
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
    $nombre = htmlspecialchars($data['username']);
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

// Conexión a la base de datos
include_once("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Parámetros de paginación
$limit = 10; // Número de resultados por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Página actual
$offset = ($page - 1) * $limit;

// Parámetros de filtro
$filter_piso = isset($_GET['filter-piso']) ? $_GET['filter-piso'] : 'all';
$filter_tipo = isset($_GET['filter-tipo']) ? $_GET['filter-tipo'] : 'all';
$filter_estado = isset($_GET['filter-estado']) ? $_GET['filter-estado'] : 'all';
$filter_id_reserva = isset($_GET['filter-id-reserva']) ? $_GET['filter-id-reserva'] : '';

// Consulta para obtener las habitaciones con filtros aplicados
$Consulta = "SELECT h.ID, h.nro, h.piso, t.tipo AS tipo_habitacion, h.id_reserva, h.estado 
             FROM habitacion h 
             JOIN tipo_habitacion t ON h.id_tipo_habitacion = t.id
             WHERE 1=1";

if ($filter_piso != 'all') {
  $Consulta .= " AND h.piso=?";
}
if ($filter_tipo != 'all') {
  $Consulta .= " AND t.tipo=?";
}
if ($filter_estado != 'all') {
  $Consulta .= " AND h.estado=?";
}
if (!empty($filter_id_reserva)) {
  $Consulta .= " AND h.id_reserva LIKE ?";
}

$Consulta .= " ORDER BY h.ID ASC LIMIT ?, ?";

// Preparar la consulta
$stmt = $conexion->prepare($Consulta);
if ($stmt === false) {
  die('Error en la preparación de la consulta: ' . $conexion->error);
}

// Bind parameters
$param_types = '';
$param_values = [];

if ($filter_piso != 'all') {
  $param_types .= 'i';
  $param_values[] = $filter_piso;
}
if ($filter_tipo != 'all') {
  $param_types .= 's';
  $param_values[] = $filter_tipo;
}
if ($filter_estado != 'all') {
  $param_types .= 's';
  $param_values[] = $filter_estado;
}
if (!empty($filter_id_reserva)) {
  $param_types .= 's';
  $param_values[] = "%$filter_id_reserva%";
}

// Añadir tipos y valores para LIMIT
$param_types .= 'ii';
$param_values[] = $offset;
$param_values[] = $limit;

if ($param_types) {
  $stmt->bind_param($param_types, ...$param_values);
}
$stmt->execute();
$result = $stmt->get_result();

$habitaciones = $result->fetch_all(MYSQLI_ASSOC);
$result->free();

// Consulta para contar el número total de habitaciones
$totalConsulta = "SELECT COUNT(*) AS total FROM habitacion h 
                  JOIN tipo_habitacion t ON h.id_tipo_habitacion = t.id
                  WHERE 1=1";

if ($filter_piso != 'all') {
  $totalConsulta .= " AND h.piso=?";
}
if ($filter_tipo != 'all') {
  $totalConsulta .= " AND t.tipo=?";
}
if ($filter_estado != 'all') {
  $totalConsulta .= " AND h.estado=?";
}
if (!empty($filter_id_reserva)) {
  $totalConsulta .= " AND h.id_reserva LIKE ?";
}

// Preparar la consulta
$stmt = $conexion->prepare($totalConsulta);
if ($stmt === false) {
  die('Error en la preparación de la consulta: ' . $conexion->error);
}

// Bind parameters
$param_types = '';
$param_values = [];

if ($filter_piso != 'all') {
  $param_types .= 'i';
  $param_values[] = $filter_piso;
}
if ($filter_tipo != 'all') {
  $param_types .= 's';
  $param_values[] = $filter_tipo;
}
if ($filter_estado != 'all') {
  $param_types .= 's';
  $param_values[] = $filter_estado;
}
if (!empty($filter_id_reserva)) {
  $param_types .= 's';
  $param_values[] = "%$filter_id_reserva%";
}

if ($param_types) {
  $stmt->bind_param($param_types, ...$param_values);
}
$stmt->execute();
$totalResult = $stmt->get_result();
$totalRow = $totalResult->fetch_assoc();
$total_habitaciones = $totalRow['total'];

// Calcular el número total de páginas
$total_pages = ceil($total_habitaciones / $limit);

// Obtener todos los pisos y tipos de habitaciones
$pisosQuery = "SELECT DISTINCT piso FROM habitacion";
$pisosResult = $conexion->query($pisosQuery);
$pisos = $pisosResult->fetch_all(MYSQLI_ASSOC);

$tiposQuery = "SELECT DISTINCT t.tipo FROM habitacion h 
               JOIN tipo_habitacion t ON h.id_tipo_habitacion = t.id";
$tiposResult = $conexion->query($tiposQuery);
$tipos = $tiposResult->fetch_all(MYSQLI_ASSOC);

// Cerrar la conexión
$conexion->close();
?>

<!DOCTYPE html>
<html>

<head>
  <title>Habitaciones</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="habitaciones.css">
  <script src="habitaciones.js"></script>

</head>

<body>
  <!-- barra de navegación -->
  <div class="navbar">
    <a href="../inicio/inicio.php">INICIO</a>
    <?php if ($esEmpleado) : ?>
      <a href="../huespedes/huespedes.php">HUESPEDES</a>
      <a href="../reserva/gestion-reserva.php">GESTIONAR RESERVA</a>
      <a href="../servicios/servicios.php">SERVICIOS</a>
      <a href="../habitaciones/habitaciones.php">HABITACIONES</a>
      <a href="../Tipo_habitacion/Tipos.php">TIPO DE HABITACIONES</a>
    <?php endif; ?>
    <?php if ($esHuesped) : ?>
      <a href="../reserva/reseva.php">RESERVAS</a>
    <?php endif; ?>
    <a href="../planes/planes.php">PLANES Y PROMOCIONES</a>
    <a href="#">CONTÁCTANOS</a>
    <?php if (isset($_SESSION['username'])) : ?>
      <a href="../Acceso/logout.php">CERRAR SESION</a>
    <?php else : ?>
      <a href="../Acceso/Acceso.php">ACCEDER</a>
    <?php endif; ?>
  </div>

  <!-- formulario de filtros -->


  <div class="container">
    <h1>Habitaciones</h1>

    <div class="crear">
      <a href="crear_habitacion.php">
        <button type="button">Nueva Habitación</button>
      </a>
    </div>

    <div class="filtros-container">
      <form id="habitaciones-form" method="GET">
        <label for="filter-piso">Filtrar por piso:</label>
        <select id="filter-piso" name="filter-piso">
          <option value="all">Todos</option>
          <?php
          foreach ($pisos as $piso) {
            echo "<option value='" . htmlspecialchars($piso['piso']) . "'" . ($filter_piso == $piso['piso'] ? ' selected' : '') . ">" . htmlspecialchars($piso['piso']) . "</option>";
          }
          ?>
        </select>
        <label for="filter-tipo">Tipo de Habitación:</label>
        <select id="filter-tipo" name="filter-tipo">
          <option value="all">Todos</option>
          <?php
          foreach ($tipos as $tipo) {
            echo "<option value='" . htmlspecialchars($tipo['tipo']) . "'" . ($filter_tipo == $tipo['tipo'] ? ' selected' : '') . ">" . htmlspecialchars($tipo['tipo']) . "</option>";
          }
          ?>
        </select>
        <label for="filter-estado">Estado:</label>
        <select id="filter-estado" name="filter-estado">
          <option value="all">Todos</option>
          <option value="libre" <?php echo $filter_estado == 'libre' ? 'selected' : ''; ?>>Libre</option>
          <option value="ocupada" <?php echo $filter_estado == 'ocupada' ? 'selected' : ''; ?>>Ocupada</option>
        </select>
        <label for="filter-id-reserva">ID Reserva:</label>
        <input type="text" id="filter-id-reserva" name="filter-id-reserva" placeholder="Ingrese ID Reserva" value="<?php echo htmlspecialchars($filter_id_reserva); ?>">
        <button type="submit" class="boton">Filtrar</button>
      </form>
    </div>

    <!-- tabla de datos -->
    <table id="reservas" class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nro_habitación</th>
          <th>Piso</th>
          <th>Tipo de habitación</th>
          <th>ID Reserva</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="table-body">
        <?php
        if (!empty($habitaciones)) {
          foreach ($habitaciones as $habitacion) {
        ?>
            <tr>
              <td><?php echo htmlspecialchars($habitacion['ID']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['nro']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['piso']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['tipo_habitacion']) ?></td>
              <td><?php echo htmlspecialchars($habitacion['id_reserva'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($habitacion['estado']) ?></td>

              <td>
                <select onchange="handleAction(this)" data-reservada="<?php echo htmlspecialchars($habitacion['id_reserva'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  <option value="">Acciones</option>
                  <?php if (empty($habitacion['id_reserva'])) : ?>
                    <option value="modificar.php?id=<?php echo htmlspecialchars($habitacion['ID']); ?>">Modificar</option>
                    <option value="eliminar.php?id=<?php echo htmlspecialchars($habitacion['ID']); ?>">Eliminar</option>
                    <?php endif; ?>
                    
                </select>
              </td>

            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='6' class='text-center'>No hay habitaciones disponibles</td></tr>";
        }
        ?>
      </tbody>
    </table>


    <!-- Paginación -->
    <div class="pagination">
      <?php if ($page > 1) : ?>
        <a href="?page=<?php echo $page - 1; ?>&filter-piso=<?php echo urlencode($filter_piso); ?>&filter-tipo=<?php echo urlencode($filter_tipo); ?>&filter-estado=<?php echo urlencode($filter_estado); ?>&filter-id-reserva=<?php echo urlencode($filter_id_reserva); ?>">&laquo;</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
        <a href="?page=<?php echo $i; ?>&filter-piso=<?php echo urlencode($filter_piso); ?>&filter-tipo=<?php echo urlencode($filter_tipo); ?>&filter-estado=<?php echo urlencode($filter_estado); ?>&filter-id-reserva=<?php echo urlencode($filter_id_reserva); ?>" <?php if ($i == $page) echo 'class="active"'; ?>><?php echo $i; ?></a>
      <?php endfor; ?>

      <?php if ($page < $total_pages) : ?>
        <a href="?page=<?php echo $page + 1; ?>&filter-piso=<?php echo urlencode($filter_piso); ?>&filter-tipo=<?php echo urlencode($filter_tipo); ?>&filter-estado=<?php echo urlencode($filter_estado); ?>&filter-id-reserva=<?php echo urlencode($filter_id_reserva); ?>"> &raquo;</a>
      <?php endif; ?>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
<script>
  function handleAction(selectElement) {
    const selectedValue = selectElement.value;
    const isReservada = selectElement.getAttribute('data-reservada');

    if (selectedValue) {
      if (selectedValue.includes('modificar') && isReservada) {
        alert('Esta habitación está asignada a una reserva y no puede ser modificada.');
      } else if (selectedValue.includes('eliminar') && isReservada) {
        alert('Esta habitación está asignada a una reserva y no puede ser eliminada.');
      } else {
        window.location.href = selectedValue;
      }
    }
  }
</script>


</html>