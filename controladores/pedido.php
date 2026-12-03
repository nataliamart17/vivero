<?php
require "../includes/inicio.php";

// Solo los clientes con sesión iniciada pueden hacer pedidos
if (!isset($_SESSION["id_usuario"])) {
    poner_mensaje("Inicia sesión para añadir plantas a tu pedido.", "error");
    header("Location: ../login.php");
    exit;
}
if ($_SESSION["rol"] != "cliente") {
    poner_mensaje("Solo los clientes pueden hacer pedidos.", "error");
    header("Location: ../catalogo.php");
    exit;
}

// El pedido en proceso se guarda en la sesión: id de la planta => cantidad
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = array();
}

// El formulario manda en "accion" lo que se quiere hacer
$accion = dato_post("accion");


// ---------- Añadir una planta al pedido ----------
if ($accion == "agregar") {
    $id = (int) dato_post("id_planta");
    $cantidad = (int) dato_post("cantidad");
    $planta = buscar_planta($conexion, $id);

    if (!$planta) {
        poner_mensaje("Esa planta no existe.", "error");
        header("Location: ../catalogo.php");
        exit;
    }

    if ($cantidad < 1) {
        poner_mensaje("La cantidad debe ser al menos 1.", "error");
        header("Location: ../producto.php?id=" . $id);
        exit;
    }

    // Si ya tenía esa planta en el pedido, se suma lo nuevo
    $ya_tenia = 0;
    if (isset($_SESSION["carrito"][$id])) {
        $ya_tenia = $_SESSION["carrito"][$id];
    }
    $nueva_cantidad = $ya_tenia + $cantidad;

    if ($nueva_cantidad > $planta["existencias"]) {
        poner_mensaje("Solo hay " . $planta["existencias"] . " piezas de " . $planta["nombre"] . ".", "error");
        header("Location: ../producto.php?id=" . $id);
        exit;
    }

    $_SESSION["carrito"][$id] = $nueva_cantidad;
    poner_mensaje("Añadiste " . $cantidad . " x " . $planta["nombre"] . " a tu pedido.", "exito");
    header("Location: ../mi_pedido.php");
    exit;
}


// ---------- Quitar una planta del pedido ----------
if ($accion == "quitar") {
    $id = (int) dato_post("id_planta");
    unset($_SESSION["carrito"][$id]);
    header("Location: ../mi_pedido.php");
    exit;
}


// ---------- Confirmar el pedido ----------
if ($accion == "confirmar") {

    if (count($_SESSION["carrito"]) == 0) {
        poner_mensaje("Tu pedido está vacío.", "error");
        header("Location: ../mi_pedido.php");
        exit;
    }

    // Se revisa que todavía alcancen las existencias
    $error = revisar_carrito($conexion, $_SESSION["carrito"]);
    if ($error != "") {
        poner_mensaje($error, "error");
        header("Location: ../mi_pedido.php");
        exit;
    }

    try {
        $id_pedido = crear_pedido($conexion, $_SESSION["id_usuario"], $_SESSION["carrito"]);
        $_SESSION["carrito"] = array();
        poner_mensaje("¡Pedido #" . $id_pedido . " confirmado! Te avisaremos cuando salga a domicilio.", "exito");
        header("Location: ../mis_pedidos.php");
    } catch (Exception $e) {
        poner_mensaje("No se pudo guardar el pedido. Intenta de nuevo.", "error");
        header("Location: ../mi_pedido.php");
    }
    exit;
}


// Si llegó aquí es porque no se mandó una acción válida
header("Location: ../catalogo.php");
exit;
