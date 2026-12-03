<?php
require "../includes/inicio.php";

// Estos datos llegan del formulario de registro.php
$nombre = trim(dato_post("nombre"));
$apellidos = trim(dato_post("apellidos"));
$correo = trim(dato_post("correo"));
$contrasena = dato_post("contrasena");
$confirmar = dato_post("confirmar");

// El JavaScript ya validó, pero se vuelve a validar aquí porque
// el JavaScript se puede saltar desde el navegador
if ($nombre == "" || $apellidos == "" || $correo == "" || $contrasena == "" || $confirmar == "") {
    poner_mensaje("Llena todos los campos.", "error");
    header("Location: ../registro.php");
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    poner_mensaje("El correo no es válido.", "error");
    header("Location: ../registro.php");
    exit;
}

if (strlen($contrasena) < 8) {
    poner_mensaje("La contraseña debe tener 8 caracteres o más.", "error");
    header("Location: ../registro.php");
    exit;
}

if ($contrasena != $confirmar) {
    poner_mensaje("Las contraseñas no coinciden.", "error");
    header("Location: ../registro.php");
    exit;
}

// Revisar que no exista otra cuenta con ese correo
$existente = buscar_usuario_por_correo($conexion, $correo);
if ($existente) {
    poner_mensaje("Ya existe una cuenta con ese correo.", "error");
    header("Location: ../registro.php");
    exit;
}

// La contraseña nunca se guarda tal cual, se guarda cifrada
$cifrada = password_hash($contrasena, PASSWORD_DEFAULT);

try {
    crear_usuario($conexion, $nombre, $apellidos, $correo, $cifrada);
    poner_mensaje("¡Cuenta creada! Ya puedes iniciar sesión.", "exito");
    header("Location: ../login.php");
} catch (Exception $e) {
    poner_mensaje("No se pudo crear la cuenta. Intenta de nuevo.", "error");
    header("Location: ../registro.php");
}
exit;
