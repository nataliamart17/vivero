<?php
require "includes/inicio.php";

// Empleados y administradores pueden entrar; los clientes no
proteger(array("empleado", "administrador"));

$titulo = "Panel";
$pagina = "panel";

include "includes/encabezado.php";
?>

    <main>

        <h1>Panel de <?php echo limpiar($_SESSION["rol"]); ?></h1>
        <p class="subtitulo">Esto es lo que puedes hacer con tu cuenta:</p>

        <div class="opciones-panel">

            <!-- Estas dos opciones las ven empleados y administradores -->
            <a href="admin_pedidos.php" class="opcion">
                <h3>Pedidos</h3>
                <p>Ver los pedidos de los clientes y cambiar su estado.</p>
            </a>

            <a href="admin_inventario.php" class="opcion">
                <h3>Inventario</h3>
                <p>Actualizar las existencias de cada planta.</p>
            </a>

            <!-- Estas dos solo las ve el administrador -->
            <?php if ($_SESSION["rol"] == "administrador") { ?>

                <a href="admin_plantas.php" class="opcion">
                    <h3>Plantas</h3>
                    <p>Agregar, editar y eliminar plantas del catálogo.</p>
                </a>

                <a href="admin_usuarios.php" class="opcion">
                    <h3>Usuarios</h3>
                    <p>Cambiar el rol de los usuarios o eliminarlos.</p>
                </a>

            <?php } ?>

        </div>

    </main>

<?php include "includes/pie.php"; ?>
