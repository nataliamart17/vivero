<?php
require "../includes/inicio.php";

// Solo el administrador puede agregar, editar o eliminar plantas
proteger(array("administrador"), "../");

$accion = dato_post("accion");
$id = (int) dato_post("id");


// ---------- Eliminar ----------
if ($accion == "eliminar") {
    try {
        eliminar_planta($conexion, $id);
        poner_mensaje("Planta eliminada.", "exito");
    } catch (Exception $e) {
        // Falla si la planta ya aparece en algún pedido
        poner_mensaje("No se puede eliminar porque ya aparece en pedidos. Mejor ponle 0 existencias.", "error");
    }
    header("Location: ../admin_plantas.php");
    exit;
}


// ---------- Guardar (agregar o editar) ----------
if ($accion == "guardar") {

    $p = array();
    $p["nombre"] = trim(dato_post("nombre"));
    $p["categoria"] = dato_post("categoria");
    $p["precio"] = dato_post("precio");
    $p["existencias"] = dato_post("existencias");
    $p["tamano"] = trim(dato_post("tamano"));
    $p["descripcion"] = trim(dato_post("descripcion"));
    $p["cuidados"] = trim(dato_post("cuidados"));
    $p["imagen"] = dato_post("imagen");
    $p["color"] = dato_post("color");

    // La casilla solo llega por POST si estaba marcada
    if (dato_post("destacada") == "1") {
        $p["destacada"] = 1;
    } else {
        $p["destacada"] = 0;
    }

    // Si hay un error se regresa al formulario
    $volver = "../admin_planta_form.php";
    if ($id > 0) {
        $volver = $volver . "?id=" . $id;
    }

    if ($p["nombre"] == "") {
        poner_mensaje("El nombre es obligatorio.", "error");
        header("Location: " . $volver);
        exit;
    }
    if (!isset($categorias[$p["categoria"]])) {
        poner_mensaje("La categoría no es válida.", "error");
        header("Location: " . $volver);
        exit;
    }
    if (!is_numeric($p["precio"]) || $p["precio"] <= 0) {
        poner_mensaje("El precio debe ser un número mayor a 0.", "error");
        header("Location: " . $volver);
        exit;
    }
    if (!is_numeric($p["existencias"]) || $p["existencias"] < 0) {
        poner_mensaje("Las existencias deben ser un número de 0 en adelante.", "error");
        header("Location: " . $volver);
        exit;
    }
    if (!in_array($p["imagen"], $imagenes) || !in_array($p["color"], $colores)) {
        poner_mensaje("La imagen o el color no son válidos.", "error");
        header("Location: " . $volver);
        exit;
    }

    // Ya con los datos validados se convierten a número
    $p["precio"] = (float) $p["precio"];
    $p["existencias"] = (int) $p["existencias"];

    try {
        if ($id > 0) {
            actualizar_planta($conexion, $id, $p);
            poner_mensaje("Planta actualizada.", "exito");
        } else {
            crear_planta($conexion, $p);
            poner_mensaje("Planta agregada al catálogo.", "exito");
        }
        header("Location: ../admin_plantas.php");
    } catch (Exception $e) {
        poner_mensaje("No se pudo guardar la planta. Intenta de nuevo.", "error");
        header("Location: " . $volver);
    }
    exit;
}


header("Location: ../admin_plantas.php");
exit;
