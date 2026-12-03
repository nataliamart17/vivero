<?php
// Consultas de la tabla plantas

function listar_plantas($conexion) {
    $resultado = mysqli_query($conexion, "SELECT * FROM plantas ORDER BY id");
    return todas_las_filas($resultado);
}

// Las plantas que se muestran en la página de inicio (máximo 3)
function listar_destacadas($conexion) {
    $resultado = mysqli_query($conexion, "SELECT * FROM plantas WHERE destacada = 1 ORDER BY id LIMIT 3");
    return todas_las_filas($resultado);
}

// Busca una planta por su id. Regresa la fila o null si no existe.
function buscar_planta($conexion, $id) {
    $sql = "SELECT * FROM plantas WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($resultado);
}

// $p es un arreglo con los datos de la planta (nombre, categoria, precio, etc.)
function crear_planta($conexion, $p) {
    $sql = "INSERT INTO plantas (nombre, categoria, precio, existencias, tamano, descripcion, cuidados, imagen, color, destacada)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ssdisssssi", $p["nombre"], $p["categoria"], $p["precio"], $p["existencias"],
        $p["tamano"], $p["descripcion"], $p["cuidados"], $p["imagen"], $p["color"], $p["destacada"]);
    mysqli_stmt_execute($stmt);
}

function actualizar_planta($conexion, $id, $p) {
    $sql = "UPDATE plantas SET nombre = ?, categoria = ?, precio = ?, existencias = ?, tamano = ?,
            descripcion = ?, cuidados = ?, imagen = ?, color = ?, destacada = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ssdisssssii", $p["nombre"], $p["categoria"], $p["precio"], $p["existencias"],
        $p["tamano"], $p["descripcion"], $p["cuidados"], $p["imagen"], $p["color"], $p["destacada"], $id);
    mysqli_stmt_execute($stmt);
}

function eliminar_planta($conexion, $id) {
    $sql = "DELETE FROM plantas WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

function actualizar_existencias($conexion, $id, $existencias) {
    $sql = "UPDATE plantas SET existencias = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $existencias, $id);
    mysqli_stmt_execute($stmt);
}
