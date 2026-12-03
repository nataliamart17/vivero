<?php
require "includes/inicio.php";

// Solo los clientes pueden ver esta página
proteger(array("cliente"));

$titulo = "Mi pedido";
$pagina = "mi_pedido";

// Se arma la lista de lo que hay en el pedido y se calcula el total
$items = array();
$total = 0;

if (isset($_SESSION["carrito"])) {
    foreach ($_SESSION["carrito"] as $id_planta => $cantidad) {
        $planta = buscar_planta($conexion, $id_planta);

        if ($planta) {
            $subtotal = $planta["precio"] * $cantidad;
            $total = $total + $subtotal;

            $items[] = array(
                "id" => $planta["id"],
                "nombre" => $planta["nombre"],
                "precio" => $planta["precio"],
                "cantidad" => $cantidad,
                "subtotal" => $subtotal
            );
        }
    }
}

include "includes/encabezado.php";
?>

    <main>

        <h1>Mi pedido</h1>

        <?php if (count($items) == 0) { ?>

            <p class="vacio">Todavía no has añadido plantas a tu pedido.</p>
            <a href="catalogo.php" class="boton">Ver catálogo</a>

        <?php } else { ?>

            <div class="tabla-scroll">
                <table class="tabla">
                    <tr>
                        <th>Planta</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>

                    <?php foreach ($items as $item) { ?>
                        <tr>
                            <td><?php echo limpiar($item["nombre"]); ?></td>
                            <td><?php echo dinero($item["precio"]); ?></td>
                            <td><?php echo $item["cantidad"]; ?></td>
                            <td><?php echo dinero($item["subtotal"]); ?></td>
                            <td>
                                <form action="controladores/pedido.php" method="post">
                                    <input type="hidden" name="accion" value="quitar">
                                    <input type="hidden" name="id_planta" value="<?php echo $item["id"]; ?>">
                                    <button type="submit" class="boton-chico boton-rojo">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

            <p class="total">Total: <strong><?php echo dinero($total); ?></strong></p>

            <form action="controladores/pedido.php" method="post">
                <input type="hidden" name="accion" value="confirmar">
                <button type="submit" class="boton">Confirmar pedido</button>
                <a href="catalogo.php" class="boton boton-borde">Seguir comprando</a>
            </form>

        <?php } ?>

    </main>

<?php include "includes/pie.php"; ?>
