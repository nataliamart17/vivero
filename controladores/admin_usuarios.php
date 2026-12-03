<?php
require "../includes/inicio.php";

// Solo el administrador puede cambiar roles o eliminar usuarios
proteger(array("administrador"), "../");

$accion = dato_post("accion");
$id = (int) dato_post("id");

// El administrador no puede modificar su propia cuenta (se quedaría sin acceso)
if ($id == $_SESSION["id_usuario"]) {
    poner_mensaje("No puedes modificar tu propia cuenta.", "error");
    header("Location: ../admin_usuarios.php");
    exit;
}


// ---------- Cambiar rol ----------
if ($accion == "rol") {
    $rol = dato_post("rol");

    if (!in_array($rol, $roles)) {
        poner_mensaje("Rol no válido.", "error");
    } else {
        cambiar_rol($conexion, $id, $rol);
        poner_mensaje("Rol actualizado.", "exito");
    }
}


// ---------- Eliminar usuario ----------
if ($accion == "eliminar") {
    try {
        eliminar_usuario($conexion, $id);
        poner_mensaje("Usuario eliminado.", "exito");
    } catch (Exception $e) {
        // Falla si el usuario ya tiene pedidos
        poner_mensaje("No se puede eliminar porque el usuario tiene pedidos.", "error");
    }
}

header("Location: ../admin_usuarios.php");
exit;
