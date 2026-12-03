<?php
// Encabezado que comparten todas las páginas.
// Cada página debe definir antes de incluirlo:
//   $titulo -> texto que aparece en la pestaña del navegador
//   $pagina -> nombre de la página, sirve para marcar el enlace activo del menú
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raíz Verde - <?php echo limpiar($titulo); ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">
            <img src="img/logo.svg" alt="Logo">
            Raíz Verde
        </a>
        <nav>
            <a href="index.php"<?php echo clase_activa("inicio", $pagina); ?>>Inicio</a>
            <a href="catalogo.php"<?php echo clase_activa("catalogo", $pagina); ?>>Catálogo</a>

            <?php if (isset($_SESSION["id_usuario"])) { ?>

                <?php if ($_SESSION["rol"] == "cliente") { ?>
                    <?php
                    $en_pedido = 0;
                    if (isset($_SESSION["carrito"])) {
                        $en_pedido = count($_SESSION["carrito"]);
                    }
                    ?>
                    <a href="mi_pedido.php"<?php echo clase_activa("mi_pedido", $pagina); ?>>Mi pedido (<?php echo $en_pedido; ?>)</a>
                    <a href="mis_pedidos.php"<?php echo clase_activa("mis_pedidos", $pagina); ?>>Mis pedidos</a>
                <?php } else { ?>
                    <a href="panel.php"<?php echo clase_activa("panel", $pagina); ?>>Panel</a>
                <?php } ?>

                <span>Hola, <?php echo limpiar($_SESSION["nombre"]); ?></span>
                <a href="controladores/logout.php">Cerrar sesión</a>

            <?php } else { ?>

                <a href="login.php"<?php echo clase_activa("login", $pagina); ?>>Iniciar sesión</a>
                <a href="registro.php"<?php echo clase_activa("registro", $pagina); ?>>Regístrate</a>

            <?php } ?>
        </nav>
    </header>

    <?php mostrar_mensaje(); ?>
