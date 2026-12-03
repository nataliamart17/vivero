<?php
// Este archivo se incluye al principio de todas las páginas.
// Inicia la sesión, conecta con la base de datos y carga las funciones que se repiten.

session_start();

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/usuario.php";
require_once __DIR__ . "/../modelos/planta.php";
require_once __DIR__ . "/../modelos/pedido.php";

// ---------- Listas que se usan en varias páginas ----------
$categorias = array(
    "interior" => "Plantas de interior",
    "exterior" => "Plantas de exterior",
    "suculentas" => "Suculentas y cactus",
    "hierbas" => "Hierbas",
    "macetas" => "Macetas"
);
$colores = array("verde", "verde-claro", "azul", "beige", "lila");
$imagenes = array("hojas.svg", "suculenta.svg", "cactus.svg", "pinchos.svg");
$estados = array("pendiente", "en camino", "entregado");
$roles = array("cliente", "empleado", "administrador");

// ---------- Revisar que el usuario con sesión siga existiendo ----------
// El rol se vuelve a leer de la base de datos en cada visita, así si el administrador
// cambia el rol de alguien (o lo elimina) el cambio se aplica de inmediato.
if (isset($_SESSION["id_usuario"])) {
    $usuario_actual = buscar_usuario_por_id($conexion, $_SESSION["id_usuario"]);

    if ($usuario_actual) {
        $_SESSION["rol"] = $usuario_actual["rol"];
    } else {
        session_unset();
    }
}

// ---------- Funciones ----------

// Cambia caracteres como < y > para que no se ejecuten como HTML al mostrarlos
function limpiar($texto) {
    return htmlspecialchars((string) $texto);
}

// Regresa lo que llegó por POST con ese nombre (o vacío si no llegó)
function dato_post($campo) {
    if (isset($_POST[$campo]) && !is_array($_POST[$campo])) {
        return $_POST[$campo];
    }
    return "";
}

// Pasa el resultado de una consulta a un arreglo con todas las filas
function todas_las_filas($resultado) {
    $filas = array();
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $filas[] = $fila;
    }
    return $filas;
}

// Guarda un aviso en la sesión para mostrarlo en la siguiente página
// $tipo puede ser "exito" o "error"
function poner_mensaje($texto, $tipo) {
    $_SESSION["mensaje"] = $texto;
    $_SESSION["tipo_mensaje"] = $tipo;
}

// Muestra el aviso guardado (si hay) y lo borra para que no salga dos veces
function mostrar_mensaje() {
    if (isset($_SESSION["mensaje"])) {
        echo '<div class="aviso ' . $_SESSION["tipo_mensaje"] . '">' . limpiar($_SESSION["mensaje"]) . '</div>';
        unset($_SESSION["mensaje"]);
        unset($_SESSION["tipo_mensaje"]);
    }
}

// Revisa que haya sesión iniciada y que el rol del usuario tenga permiso.
// $ruta se usa cuando se llama desde la carpeta controladores (se manda "../")
function proteger($roles_permitidos, $ruta = "") {
    if (!isset($_SESSION["id_usuario"])) {
        poner_mensaje("Inicia sesión para continuar.", "error");
        header("Location: " . $ruta . "login.php");
        exit;
    }
    if (!in_array($_SESSION["rol"], $roles_permitidos)) {
        poner_mensaje("No tienes permiso para entrar a esa página.", "error");
        header("Location: " . $ruta . "index.php");
        exit;
    }
}

// Pone class="activo" al enlace del menú de la página en la que estamos
function clase_activa($pagina_del_enlace, $pagina_actual) {
    if ($pagina_del_enlace == $pagina_actual) {
        return ' class="activo"';
    }
    return "";
}

// Da formato de dinero: 350 -> $350.00
function dinero($numero) {
    return "$" . number_format($numero, 2);
}
