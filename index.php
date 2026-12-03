<?php
require "includes/inicio.php";

$titulo = "Inicio";
$pagina = "inicio";

$destacadas = listar_destacadas($conexion);

include "includes/encabezado.php";
?>

    <main>

        <section class="banner">
            <div>
                <h1>Llena tu hogar de vida</h1>
                <p>Plantas de interior y exterior, suculentas,<br>hierbas y macetas con envío a domicilio.</p>
                <a href="catalogo.php" class="boton">Ver catálogo</a>
            </div>
            <img src="img/hojas.svg" alt="Planta">
        </section>

        <section class="destacadas">
            <h2>Plantas destacadas</h2>

            <div class="productos">
                <?php foreach ($destacadas as $planta) { ?>
                    <?php include "includes/tarjeta.php"; ?>
                <?php } ?>
            </div>
        </section>

    </main>

<?php include "includes/pie.php"; ?>
