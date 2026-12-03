<?php
require "../includes/inicio.php";

// Empleados y administradores pueden cambiar el estado de un pedido
proteger(array("empleado", "administrador"), "../");

$id_pedido = (int) dato_post("id_pedido");
$estado = dato_post("estado");

// Solo se aceptan los estados que están en la lista
if (!in_array($estado, $estados)) {
    poner_mensaje("Estado no válido.", "error");
} else {
    cambiar_estado($conexion, $id_pedido, $estado);
    poner_mensaje("El pedido #" . $id_pedido . " ahora está " . $estado . ".", "exito");
}

header("Location: ../admin_pedidos.php");
exit;
