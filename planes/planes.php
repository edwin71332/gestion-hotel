<?php
session_start();

$nombre = "";
$esEmpleado = false;
$esHuesped = false;

// Verificar si hay una sesión activa y el usuario está autenticado
if (isset($_SESSION['username'])) {
    include("../config/conexion.php");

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

include_once("../config/Conex_obj.php");
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Configuración de paginación
$limit = 3; // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Página actual
$offset = ($page - 1) * $limit;

// Consulta para obtener los planes con paginación
$Consulta = "SELECT ID, Nombre, Descripcion, Precio FROM planes_promociones LIMIT ? OFFSET ?";
$stmt = $conexion->prepare($Consulta);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$planes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->free_result();
$stmt->close();

// Consulta para contar el total de registros
$ConsultaCount = "SELECT COUNT(*) AS total FROM planes_promociones";
$resultCount = $conexion->query($ConsultaCount);
$totalRecords = $resultCount->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $limit);

// Cerrar la conexión
$conexion->close();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Planes</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="planes.css">
    <script src="planes.js" defer></script>
</head>

<body>
    <!-- barra de navegación -->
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
            <!-- Mostrar opción de "TIPO DE HABITACIONES" solo si el usuario tiene rol de "empleado" -->
            <a href="../Tipo_habitacion/Tipos.php">TIPO DE HABITACIONES</a>
        <?php endif; ?>
        <a href="../planes/planes.php">PLANES Y PROMOCIONES</a>
        <a href="#">CONTÁCTANOS</a>
        <?php if (isset($_SESSION['username'])) : ?>
            <!-- Mostrar opciones adicionales si el usuario está autenticado -->
            <a href="../Acceso/logout.php">CERRAR SESIÓN</a>
        <?php else : ?>
            <!-- Mostrar opción de login si no está autenticado -->
            <a href="../Acceso/Acceso.php">ACCEDER</a>
        <?php endif; ?>
    </div>

    <!-- tabla de datos -->

    <div class="container">
    <h1>Planes y Promociones</h1>

        <form id="planes-form">
            <?php if ($esEmpleado) : ?>
                <div class="crear">
                    <a href="CrearPlan.php">
                        <button type="button">Nuevo plan</button>
                    </a>
                </div>
            <?php endif; ?>
            <table id="Planes" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <?php if ($esEmpleado) : ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php
                    if (!empty($planes)) {
                        foreach ($planes as $plan) {
                    ?>
                            <tr>
                                <td><?php echo htmlspecialchars($plan['ID']) ?></td>
                                <td><?php echo htmlspecialchars($plan['Nombre']) ?></td>
                                <td><?php echo htmlspecialchars($plan['Descripcion']) ?></td>
                                <td><?php echo htmlspecialchars($plan['Precio']) ?></td>
                                <?php if ($esEmpleado) : ?>
                                    <td>
                                        <!-- Select con opciones de acciones disponible solo para empleados -->
                                        <select onchange="ejecutarAccion(this)">
                                            <option selected disabled>Seleccionar</option>
                                            <option value="../planes/modificar.php?id=<?php echo htmlspecialchars($plan['ID']); ?>">Modificar</option>
                                            <option value="../planes/eliminar.php?id=<?php echo htmlspecialchars($plan['ID']); ?>">Eliminar</option>
                                        </select>
                                    </td>
                                <?php endif; ?>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='" . ($esEmpleado ? 5 : 4) . "' class='text-center'>No hay planes disponibles</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </form>

        <!-- Paginación -->
        <nav>
            <ul class="pagination">
                <?php if ($page > 1) : ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Anterior</a></li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>

                <?php if ($page < $totalPages) : ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Siguiente</a></li>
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
