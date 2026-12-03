<?php
require "../includes/inicio.php";

$correo = trim(dato_post("correo"));
$contrasena = dato_post("contrasena");

// Se busca al usuario por su correo
$usuario = buscar_usuario_por_correo($conexion, $correo);

// password_verify compara lo que escribió con la contraseña cifrada de la base de datos
if ($usuario && password_verify($contrasena, $usuario["contrasena"])) {

    // Login correcto: se guardan los datos del usuario en la sesión
    session_regenerate_id(true);
    $_SESSION["id_usuario"] = $usuario["id"];
    $_SESSION["nombre"] = $usuario["nombre"];
    $_SESSION["rol"] = $usuario["rol"];

    poner_mensaje("Bienvenido, " . $usuario["nombre"] . ".", "exito");

    // Cada rol entra a una página distinta
    if ($usuario["rol"] == "cliente") {
        header("Location: ../catalogo.php");
    } else {
        header("Location: ../panel.php");
    }
} else {
    // Login incorrecto (no se dice si falló el correo o la contraseña)
    poner_mensaje("Correo o contraseña incorrectos.", "error");
    header("Location: ../login.php");
}
exit;
