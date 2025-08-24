<?php
session_start();
include("../config/conexion.php");

// Parámetros de paginación
$habitaciones_por_pagina = 20;
$pagina_actual = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$offset = ($pagina_actual - 1) * $habitaciones_por_pagina;

// Consulta para obtener habitaciones libres y sus tipos con paginación
$sql_habitaciones = "
    SELECT h.nro, h.piso, th.tipo
    FROM habitacion h
    JOIN tipo_habitacion th ON h.id_tipo_habitacion = th.id
    WHERE h.estado = 'libre'
    LIMIT $offset, $habitaciones_por_pagina
";
$resultados_habitaciones = $conexion->query($sql_habitaciones);

// Consulta para obtener el número total de habitaciones
$sql_total = "SELECT COUNT(*) AS total FROM habitacion WHERE estado = 'libre'";
$resultado_total = $conexion->query($sql_total);
$total_habitaciones = $resultado_total->fetch_assoc()['total'];
$total_paginas = ceil($total_habitaciones / $habitaciones_por_pagina);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="habitaciones_paginacion.css">
    <title>Habitaciones Disponibles</title>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Cargar selecciones previas de todas las páginas
            let habitacionesSeleccionadas = JSON.parse(localStorage.getItem('selectedHabitaciones')) || [];
            let habitacionesSeleccionadasPaginaActual = JSON.parse(localStorage.getItem('selectedHabitacionesPaginaActual')) || [];

            // Actualizar el estado de los checkboxes según las selecciones
            document.querySelectorAll('input[name="habitaciones[]"]').forEach(function(checkbox) {
                if (habitacionesSeleccionadas.includes(checkbox.value) || habitacionesSeleccionadasPaginaActual.includes(checkbox.value)) {
                    checkbox.checked = true;
                }
            });

            // Almacenar selecciones de la página actual en localStorage
            document.querySelectorAll('input[name="habitaciones[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    let habitacionesSeleccionadasActuales = [];
                    document.querySelectorAll('input[name="habitaciones[]"]:checked').forEach(function(checked) {
                        habitacionesSeleccionadasActuales.push(checked.value);
                    });
                    localStorage.setItem('selectedHabitacionesPaginaActual', JSON.stringify(habitacionesSeleccionadasActuales));
                });
            });

            // Almacenar selecciones combinadas en localStorage
            document.querySelectorAll('input[name="habitaciones[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    let habitacionesSeleccionadas = JSON.parse(localStorage.getItem('selectedHabitaciones')) || [];
                    if (checkbox.checked) {
                        if (!habitacionesSeleccionadas.includes(checkbox.value)) {
                            habitacionesSeleccionadas.push(checkbox.value);
                        }
                    } else {
                        habitacionesSeleccionadas = habitacionesSeleccionadas.filter(nro => nro !== checkbox.value);
                    }
                    localStorage.setItem('selectedHabitaciones', JSON.stringify(habitacionesSeleccionadas));
                });
            });
        });
    </script>

</head>

<body>
    <div class="container mt-3">
        <form id="form-habitaciones">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Seleccionar</th>
                        <th>Nro Habitacion</th>
                        <th>Piso</th>
                        <th>Tipo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultados_habitaciones->num_rows > 0) : ?>
                        <?php while ($habitacion = $resultados_habitaciones->fetch_assoc()) : ?>
                            <tr>
                                <td><input type="checkbox" name="habitaciones[]" value="<?php echo $habitacion['nro']; ?>"></td>
                                <td><?php echo $habitacion['nro']; ?></td>
                                <td><?php echo $habitacion['piso']; ?></td>
                                <td><?php echo $habitacion['tipo']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4">No hay habitaciones disponibles</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <nav>
                <ul class="pagination">
                    <?php if ($pagina_actual > 1) : ?>
                        <li class="page-item">
                            <a class="page-link" href="habitaciones_paginacion.php?pagina=<?php echo $pagina_actual - 1; ?>" target="iframe-habitaciones">&laquo;</a>
                        </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_paginas; $i++) : ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="habitaciones_paginacion.php?pagina=<?php echo $i; ?>" target="iframe-habitaciones">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($pagina_actual < $total_paginas) : ?>
                        <li class="page-item">
                            <a class="page-link" href="habitaciones_paginacion.php?pagina=<?php echo $pagina_actual + 1; ?>" target="iframe-habitaciones">&raquo;</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </form>
    </div>
</body>

</html>