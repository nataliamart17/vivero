<?php
require "../includes/inicio.php";

// Se borran todos los datos de la sesión (usuario, rol y pedido en proceso)
session_unset();
session_destroy();

// Se inicia una sesión nueva solo para poder mostrar el aviso
session_start();
poner_mensaje("Cerraste sesión correctamente.", "exito");

header("Location: ../index.php");
exit;
