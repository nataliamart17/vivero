<?php
require "includes/inicio.php";

// El id de la planta viene en la dirección: producto.php?id=3
$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

$planta = buscar_planta($conexion, $id);

// Si no existe una planta con ese id, se regresa al catálogo
if (!$planta) {
    poner_mensaje("Esa planta no existe.", "error");
    header("Location: catalogo.php");
    exit;
}

$titulo = $planta["nombre"];
$pagina = "catalogo";

include "includes/encabezado.php";
?>

    <main>

        <p class="ruta">
            <a href="catalogo.php">Catálogo</a> › <?php echo limpiar($categorias[$planta["categoria"]]); ?> › <?php echo limpiar($planta["nombre"]); ?>
        </p>

        <section class="detalle">

            <div class="foto <?php echo limpiar($planta["color"]); ?>">
                <img src="img/<?php echo limpiar($planta["imagen"]); ?>" alt="<?php echo limpiar($planta["nombre"]); ?>">
            </div>

            <div class="info">
                <h1><?php echo limpiar($planta["nombre"]); ?></h1>

                <div class="info-precio">
                    <span class="precio"><?php echo dinero($planta["precio"]); ?> MXN</span>
                    <?php if ($planta["existencias"] > 0) { ?>
                        <span class="disponible">● Disponible (<?php echo $planta["existencias"]; ?> piezas)</span>
                    <?php } else { ?>
                        <span class="agotado">● Agotado</span>
                    <?php } ?>
                </div>

                <p class="fila"><span class="etiqueta">Categoría</span> <?php echo limpiar($categorias[$planta["categoria"]]); ?></p>
                <p class="fila"><span class="etiqueta">Tamaño</span> <?php echo limpiar($planta["tamano"]); ?></p>

                <h3>Descripción</h3>
                <p><?php echo limpiar($planta["descripcion"]); ?></p>

                <h3>Cuidados</h3>
                <p><?php echo limpiar($planta["cuidados"]); ?></p>

                <?php if ($planta["existencias"] > 0) { ?>

                    <form class="compra" id="compra" action="controladores/pedido.php" method="post"
                          data-precio="<?php echo $planta["precio"]; ?>" data-disponibles="<?php echo $planta["existencias"]; ?>">

                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="id_planta" value="<?php echo $planta["id"]; ?>">
                        <input type="hidden" name="cantidad" id="campoCantidad" value="1">

                        <p class="etiqueta">Cantidad</p>

                        <div class="cantidad-fila">
                            <div class="cantidad">
                                <button type="button" onclick="restar()">−</button>
                                <span id="cantidad">1</span>
                                <button type="button" onclick="sumar()">+</button>
                            </div>
                            <p class="subtotal">Subtotal: <strong id="subtotal"><?php echo dinero($planta["precio"]); ?></strong></p>
                        </div>

                        <button type="submit" class="boton">Añadir al pedido</button>
                        <p class="nota">Si no has iniciado sesión, se te enviará a "Iniciar sesión".</p>
                    </form>

                <?php } else { ?>

                    <div class="compra">
                        <p class="agotado">Esta planta está agotada por el momento.</p>
                    </div>

                <?php } ?>
            </div>

        </section>

    </main>

    <?php if ($planta["existencias"] > 0) { ?>
        <script src="js/producto.js"></script>
    <?php } ?>

<?php include "includes/pie.php"; ?>
