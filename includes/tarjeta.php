<?php
// Tarjeta de una planta. Se usa dentro de un foreach donde la variable $planta
// tiene los datos de la planta (la usan index.php y catalogo.php).
?>
<article class="tarjeta <?php echo limpiar($planta["categoria"]); ?>">
    <a href="producto.php?id=<?php echo $planta["id"]; ?>">
        <div class="foto <?php echo limpiar($planta["color"]); ?>">
            <img src="img/<?php echo limpiar($planta["imagen"]); ?>" alt="<?php echo limpiar($planta["nombre"]); ?>">
        </div>
        <h3><?php echo limpiar($planta["nombre"]); ?></h3>
        <div class="datos">
            <span class="precio"><?php echo dinero($planta["precio"]); ?></span>
            <?php if ($planta["existencias"] > 0) { ?>
                <span class="disponible">● Disponible</span>
            <?php } else { ?>
                <span class="agotado">● Agotado</span>
            <?php } ?>
        </div>
    </a>
</article>
