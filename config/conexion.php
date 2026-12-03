<?php
// Datos de la base de datos (con XAMPP el usuario es root y la contraseña va vacía)
$host = "localhost";
$user = "root";
$pass = "";
$bd = "vivero";

// Hace que los errores de MySQL se puedan atrapar con try/catch
// (en PHP 8.1 o más nuevo ya viene así, esta línea lo asegura en versiones anteriores)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = mysqli_connect($host, $user, $pass, $bd);
    mysqli_set_charset($conexion, "utf8mb4");
} catch (Exception $e) {
    die("No se pudo conectar a la base de datos. Revisa que XAMPP tenga MySQL encendido y que hayas importado vivero.sql");
}
?>
