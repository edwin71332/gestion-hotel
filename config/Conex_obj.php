<?php
class Conexion
{
    public static function conectar()
    {
        define('SERVIDOR', 'localhost');
        define('NOMBRE_BD', 'vinotinto');  
        define('USUARIO', 'root');
        define('PASSWORD', '');

        // Crear una conexión a la base de datos
        $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, NOMBRE_BD);

        // Verificar si hubo un error en la conexión
        if ($conexion->connect_error) {
            die("Error de conexión: " . $conexion->connect_error);
        }

        // Configurar el conjunto de caracteres a UTF-8
        if (!$conexion->set_charset("utf8")) {
            die("Error al configurar el conjunto de caracteres: " . $conexion->error);
        }

        return $conexion;
    }
}
?>
