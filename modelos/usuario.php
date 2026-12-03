<?php
// Consultas de la tabla usuarios

// Busca un usuario por su correo. Regresa la fila o null si no existe.
function buscar_usuario_por_correo($conexion, $correo) {
    $sql = "SELECT * FROM usuarios WHERE correo = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $correo);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($resultado);
}

// Busca un usuario por su id. Regresa la fila o null si no existe.
function buscar_usuario_por_id($conexion, $id) {
    $sql = "SELECT * FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($resultado);
}

// Guarda un usuario nuevo. Todos los que se registran empiezan como cliente.
function crear_usuario($conexion, $nombre, $apellidos, $correo, $contrasena_cifrada) {
    $sql = "INSERT INTO usuarios (nombre, apellidos, correo, contrasena, rol) VALUES (?, ?, ?, ?, 'cliente')";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $nombre, $apellidos, $correo, $contrasena_cifrada);
    mysqli_stmt_execute($stmt);
}

function listar_usuarios($conexion) {
    $resultado = mysqli_query($conexion, "SELECT * FROM usuarios ORDER BY id");
    return todas_las_filas($resultado);
}

function cambiar_rol($conexion, $id, $rol) {
    $sql = "UPDATE usuarios SET rol = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "si", $rol, $id);
    mysqli_stmt_execute($stmt);
}

function eliminar_usuario($conexion, $id) {
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
