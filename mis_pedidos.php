<?php
require "includes/inicio.php";

proteger(array("cliente"));

$titulo = "Mis pedidos";
$pagina = "mis_pedidos";

$pedidos = listar_pedidos_de_usuario($conexion, $_SESSION["id_usuario"]);

include "includes/encabezado.php";
?>

    <main>

        <h1>Mis pedidos</h1>

        <?php if (count($pedidos) == 0) { ?>

            <p class="vacio">Todavía no has hecho ningún pedido.</p>
            <a href="catalogo.php" class="boton">Ver catálogo</a>

        <?php } else { ?>

            <div class="tabla-scroll">
                <table class="tabla">
                    <tr>
                        <th>Pedido</th>
                        <th>Fecha</th>
                        <th>Plantas</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>

                    <?php foreach ($pedidos as $pedido) { ?>
                        <tr>
                            <td>#<?php echo $pedido["id"]; ?></td>
                            <td><?php echo $pedido["fecha"]; ?></td>
                            <td>
                                <?php foreach (items_de_pedido($conexion, $pedido["id"]) as $item) { ?>
                                    <?php echo $item["cantidad"]; ?> x <?php echo limpiar($item["nombre"]); ?><br>
                                <?php } ?>
                            </td>
                            <td><?php echo dinero($pedido["total"]); ?></td>
                            <td><?php echo limpiar($pedido["estado"]); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

        <?php } ?>

    </main>

<?php include "includes/pie.php"; ?>
