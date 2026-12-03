<?php
require "../includes/inicio.php";

proteger(array("empleado", "administrador"), "../");

$id = (int) dato_post("id_planta");
$existencias = dato_post("existencias");

// Debe ser un número entero de 0 en adelante
if (!is_numeric($existencias) || $existencias < 0) {
    poner_mensaje("Las existencias deben ser un número de 0 en adelante.", "error");
} else {
    actualizar_existencias($conexion, $id, (int) $existencias);
    poner_mensaje("Existencias actualizadas.", "exito");
}

header("Location: ../admin_inventario.php");
exit;
