<?php
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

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
?>
<!DOCTYPE html>
<html>

<head>
  <title>Modificar Habitación</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../servicios/crear.css">

</head>

<body>
<?php 
      if(isset($_POST['BtnMod'])){
        $Id = $_POST["id"]; 
        $tipo = $_POST["id_tipo_habitacion"];

 
        $sql = "UPDATE habitacion SET id_tipo_habitacion='$tipo' WHERE ID  =$Id";
        $resultado = mysqli_query($conexion,$sql);

        if($resultado){
          echo "<script languaje='JavaScript'>alert('los datos se actualizaron correctamente');window.location.href='habitaciones.php';</script>";
        }else
        {
          echo "<script languaje='JavaScript'>alert('los datos NO se actualizaron');location.assing('servicios.php');</script>";
        }
        mysqli_close($conexion);

      }else{
          $Id=$_GET['id'];
          $sql="SELECT * FROM habitacion WHERE ID=".$Id;
          $resultadoX = mysqli_query($conexion,$sql);
          $fila = mysqli_fetch_assoc($resultadoX);
          $tipo = $fila["id_tipo_habitacion"];


          mysqli_close($conexion);
      }
    ?>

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

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-4">
        <div class="card mt-5">
          <div class="card-body">
            <h3 class="card-title text-center mb-4">Modificar habitacion</h3>

            <form method="post" action="" autocomplete="off">
                <input type="Hidden" name="id" value="<?php echo $id?>">
                <div class="form-group">
                <label for="id_tipo_habitacion">Tipo de Habitación*</label>
                <select class="form-select" id="id_tipo_habitacion" name="id_tipo_habitacion" required>
                  <?php
                  // Obtener los tipos de habitaciones disponibles
                  include_once("../config/Conex_obj.php");

                  try {
                    $objeto = new Conexion();
                    $conexion = $objeto->Conectar();

                    // Verificar la conexión
                    if (!$conexion) {
                      throw new Exception('Error de conexión a la base de datos.');
                    }

                    $sql = "SELECT id, tipo FROM tipo_habitacion";
                    $result = $conexion->query($sql);

                    // Verificar si la consulta se ejecutó correctamente
                    if (!$result) {
                      throw new Exception('Error en la consulta: ' . $conexion->error);
                    }

                    // Verificar si hay resultados
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        // Escapar los datos para evitar problemas de seguridad
                        echo "<option value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['tipo'], ENT_QUOTES, 'UTF-8') . "</option>";
                      }
                    } else {
                      echo "<option value=''>No se encontraron tipos de habitación</option>";
                    }

                    $conexion->close(); // Cerrar la conexión
                  } catch (Exception $e) {
                    // Mostrar mensaje de error si ocurre alguna excepción
                    echo "<option value=''>Error: " . $e->getMessage() . "</option>";
                  }
                  ?>
                </select>
              </div>


              <button type="submit" class="btn btn-primary btn-block" name="BtnMod">Modificar</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  </form>
  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>