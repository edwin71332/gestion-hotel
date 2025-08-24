<?php
session_start();
include("../config/conexion.php");

// Obtener el ID desde la URL
$id_usuario = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener información del usuario
$nombre = "";
$esEmpleado = false;
$esHuesped = false;

if (isset($_SESSION['username'])) {
    $user = $_SESSION['username'];
    $sql = "SELECT username, nivel FROM usuario WHERE username=?";
    $stmt = $conexion->prepare($sql);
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
    }
}


?>

<!DOCTYPE html>
<html>

<head>
    <title>Nueva Reserva</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="nueva_reserva.css">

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

    <div class="container">
        <h1>Nueva Reserva</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card mt-5">
                    <div class="card-body">
                        <h2>Datos de la Reserva</h2>
                        <div class="form-container">
                            <form id="form-reserva" method="post" autocomplete="off">
                                <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
                                <label for="fecha-llegada">Fecha de Llegada:*</label>
                                <input type="date" class="barras" id="fecha-llegada" name="fecha-llegada" required>

                                <label for="fecha-salida">Fecha de Salida:*</label>
                                <input type="date" class="barras" id="fecha-salida" name="fecha-salida" required>

                                <label for="num-adultos">Número de Adultos:*</label>
                                <input type="number" class="barras" id="num-adultos" name="num-adultos" min="1" required>

                                <label for="num-ninos">Número de Niños:</label>
                                <input type="number" class="barras" id="num-ninos" name="num-ninos" min="0">

                                <label for="servicios">Servicios Adicionales:</label>
                                <select class="form-select" id="servicios" name="servicios[]" multiple>
                                    <?php
                                    $sql_servicios = "SELECT id, nombre FROM servicios";
                                    $resultados_servicios = $conexion->query($sql_servicios);

                                    if ($resultados_servicios->num_rows > 0) {
                                        while ($servicio = $resultados_servicios->fetch_assoc()) {
                                            echo "<option value='" . $servicio['id'] . "'>" . $servicio['nombre'] . "</option>";
                                        }
                                    } else {
                                        echo "<option value=''>No hay servicios disponibles</option>";
                                    }
                                    ?>
                                </select>

                                <label for="planes-promociones">Planes y promociones</label>
                                <select class="form-select" id="planes" name="planes">
                                    <?php
                                     include_once("../config/Conex_obj.php");

                                    try {
                                        $objeto = new Conexion();
                                        $conexion = $objeto->Conectar();

                                        // Verificar la conexión
                                        if (!$conexion) {
                                            throw new Exception('Error de conexión a la base de datos.');
                                        }

                                        $sql = "SELECT ID, Nombre FROM planes_promociones";
                                        $result = $conexion->query($sql);

                                        // Verificar si la consulta se ejecutó correctamente
                                        if (!$result) {
                                            throw new Exception('Error en la consulta: ' . $conexion->error);
                                        }

                                        // Verificar si hay resultados
                                        if ($result->num_rows > 0) {
                                            echo "<option value=''>Seleccionar</option>";

                                            while ($row = $result->fetch_assoc()) {



                                                 echo "<option value='" . htmlspecialchars($row['ID'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['Nombre'], ENT_QUOTES, 'UTF-8') . "</option>";
                                            }
                                        } else {
                                            echo "<option value=''>No se encontraron planes</option>";
                                        }

                                        $conexion->close(); // Cerrar la conexión
                                    } catch (Exception $e) {
                                        // Mostrar mensaje de error si ocurre alguna excepción
                                        echo "<option value=''>Error: " . $e->getMessage() . "</option>";
                                    }
                                    ?>
                                </select>

                                <label for="metodo-pago">Método de Pago:*</label>
                                <select id="metodo-pago" name="metodo-pago" required>
                                    <option value="">Seleccionar</option>
                                    <option value="tarjeta de credito">Tarjeta de Crédito</option>
                                    <option value="transferencia bancaria">Transferencia Bancaria</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mt-5">
                    <div class="card-body">
                        <h2>Habitaciones Disponibles</h2>
                        <iframe src="habitaciones_paginacion.php?pagina=1" class="iframe-container" name="iframe-habitaciones"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-md-12 text-center mt-3">
                <button onclick="submitForms()" class="btn btn-primary btn-block">Enviar Reserva</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('keydown', function(event) {
            // Verificar si se presionaron Ctrl + R o Ctrl + Shift + R
            if ((event.ctrlKey && event.key === 'r') || (event.ctrlKey && event.shiftKey && event.key === 'R')) {
                // Vaciar localStorage y sessionStorage
                localStorage.clear();
                sessionStorage.clear();

                // Opcional: Puedes evitar el comportamiento por defecto de la página (recarga) si lo deseas
                // event.preventDefault();
            }
        });

        function submitForms() {
            const reservaForm = document.getElementById('form-reserva');
            const reservaData = new FormData(reservaForm);

            // Verificar si los campos obligatorios están completos
            for (const [name, value] of reservaData) {
                if (name === 'fecha-llegada' && !value) {
                    alert('Por favor, ingrese la fecha de llegada.');
                    return;
                }
                if (name === 'fecha-salida' && !value) {
                    alert('Por favor, ingrese la fecha de salida.');
                    return;
                }
                if (name === 'num-adultos' && !value) {
                    alert('Por favor, ingrese el número de adultos.');
                    return;
                }
                if (name === 'metodo-pago' && !value) {
                    alert('Por favor, seleccione el método de pago.');
                    return;
                }
            }

            // Obtener todas las habitaciones seleccionadas desde localStorage
            const selectedHabitaciones = JSON.parse(localStorage.getItem('selectedHabitaciones')) || [];
            if (selectedHabitaciones.length === 0) {
                alert('Por favor, seleccione al menos una habitación.');
                return;
            }

            // Crea un formulario temporal para enviar los datos combinados
            const form = document.createElement('form');
            form.method = 'post';
            form.action = 'conex_nueva_reserva.php';
            form.style.display = 'none';

            // Añadir los datos del formulario de reserva
            for (const [name, value] of reservaData) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            }

            // Añadir los datos del formulario de habitaciones
            selectedHabitaciones.forEach(value => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'habitaciones[]';
                input.value = value;
                form.appendChild(input);
            });

            // Agrega el formulario temporal al cuerpo del documento y lo envía
            document.body.appendChild(form);
            form.submit();

            // Limpiar localStorage después de enviar el formulario
            localStorage.removeItem('selectedHabitaciones');
            localStorage.removeItem('selectedHabitacionesPaginaActual');
        }
    </script>





</body>

</html>