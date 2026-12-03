<?php
// Consultas de las tablas pedidos y detalle_pedido
// El carrito es un arreglo guardado en la sesión: la llave es el id de la planta y el valor la cantidad.
// Ejemplo: array(1 => 2, 5 => 1) significa 2 piezas de la planta 1 y 1 pieza de la planta 5

// Revisa que todas las plantas del carrito existan y que alcancen las existencias.
// Regresa un texto con el error, o "" si todo está bien.
function revisar_carrito($conexion, $carrito) {
    foreach ($carrito as $id_planta => $cantidad) {
        $planta = buscar_planta($conexion, $id_planta);

        if (!$planta) {
            return "Una de las plantas de tu pedido ya no existe.";
        }
        if ($cantidad > $planta["existencias"]) {
            return "Solo quedan " . $planta["existencias"] . " piezas de " . $planta["nombre"] . ".";
        }
    }
    return "";
}

// Guarda el pedido, sus renglones y descuenta las existencias. Regresa el id del pedido.
function crear_pedido($conexion, $id_usuario, $carrito) {
    // Primero se calcula el total
    $total = 0;
    foreach ($carrito as $id_planta => $cantidad) {
        $planta = buscar_planta($conexion, $id_planta);
        $total = $total + $planta["precio"] * $cantidad;
    }

    // Se inserta el pedido
    $sql = "INSERT INTO pedidos (id_usuario, fecha, total, estado) VALUES (?, NOW(), ?, 'pendiente')";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "id", $id_usuario, $total);
    mysqli_stmt_execute($stmt);
    $id_pedido = mysqli_insert_id($conexion);

    // Se inserta un renglón por cada planta y se descuentan las existencias
    foreach ($carrito as $id_planta => $cantidad) {
        $planta = buscar_planta($conexion, $id_planta);

        $sql = "INSERT INTO detalle_pedido (id_pedido, id_planta, cantidad, precio) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "iiid", $id_pedido, $id_planta, $cantidad, $planta["precio"]);
        mysqli_stmt_execute($stmt);

        $sql = "UPDATE plantas SET existencias = existencias - ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $cantidad, $id_planta);
        mysqli_stmt_execute($stmt);
    }

    return $id_pedido;
}

// Los pedidos de un cliente (del más nuevo al más viejo)
function listar_pedidos_de_usuario($conexion, $id_usuario) {
    $sql = "SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    return todas_las_filas($resultado);
}

// Todos los pedidos junto con los datos del cliente que los hizo
function listar_todos_los_pedidos($conexion) {
    $sql = "SELECT pedidos.*, usuarios.nombre, usuarios.apellidos, usuarios.correo
            FROM pedidos
            INNER JOIN usuarios ON pedidos.id_usuario = usuarios.id
            ORDER BY pedidos.id DESC";
    $resultado = mysqli_query($conexion, $sql);
    return todas_las_filas($resultado);
}

// Las plantas que incluye un pedido
function items_de_pedido($conexion, $id_pedido) {
    $sql = "SELECT detalle_pedido.cantidad, detalle_pedido.precio, plantas.nombre
            FROM detalle_pedido
            INNER JOIN plantas ON detalle_pedido.id_planta = plantas.id
            WHERE detalle_pedido.id_pedido = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_pedido);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    return todas_las_filas($resultado);
}

function cambiar_estado($conexion, $id_pedido, $estado) {
    $sql = "UPDATE pedidos SET estado = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "si", $estado, $id_pedido);
    mysqli_stmt_execute($stmt);
}
