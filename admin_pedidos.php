<?php
require "includes/inicio.php";

proteger(array("empleado", "administrador"));

$titulo = "Pedidos";
$pagina = "panel";

$pedidos = listar_todos_los_pedidos($conexion);

include "includes/encabezado.php";
?>

    <main>

        <p class="ruta"><a href="panel.php">Panel</a> › Pedidos</p>

        <h1>Pedidos de los clientes</h1>

        <?php if (count($pedidos) == 0) { ?>

            <p class="vacio">Todavía no hay pedidos.</p>

        <?php } else { ?>

            <div class="tabla-scroll">
                <table class="tabla">
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Plantas</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>

                    <?php foreach ($pedidos as $pedido) { ?>
                        <tr>
                            <td>#<?php echo $pedido["id"]; ?></td>
                            <td>
                                <?php echo limpiar($pedido["nombre"] . " " . $pedido["apellidos"]); ?><br>
                                <span class="chico"><?php echo limpiar($pedido["correo"]); ?></span>
                            </td>
                            <td><?php echo $pedido["fecha"]; ?></td>
                            <td>
                                <?php foreach (items_de_pedido($conexion, $pedido["id"]) as $item) { ?>
                                    <?php echo $item["cantidad"]; ?> x <?php echo limpiar($item["nombre"]); ?><br>
                                <?php } ?>
                            </td>
                            <td><?php echo dinero($pedido["total"]); ?></td>
                            <td>
                                <form action="controladores/admin_pedidos.php" method="post">
                                    <input type="hidden" name="id_pedido" value="<?php echo $pedido["id"]; ?>">
                                    <select name="estado">
                                        <?php foreach ($estados as $estado) { ?>
                                            <option value="<?php echo $estado; ?>"<?php if ($pedido["estado"] == $estado) { echo " selected"; } ?>><?php echo $estado; ?></option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit" class="boton-chico">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

        <?php } ?>

    </main>

<?php include "includes/pie.php"; ?>
