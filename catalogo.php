<?php
require "includes/inicio.php";

$titulo = "Catálogo";
$pagina = "catalogo";

$plantas = listar_plantas($conexion);

include "includes/encabezado.php";
?>

    <main>

        <div class="titulo-catalogo">
            <h1>Catálogo de plantas</h1>
            <input type="search" id="buscador" placeholder="Buscar planta..." onkeyup="buscar()">
        </div>

        <div class="filtros">
            <button class="activo" onclick="filtrar('todas', this)">Todas</button>
            <button onclick="filtrar('interior', this)">Interior</button>
            <button onclick="filtrar('exterior', this)">Exterior</button>
            <button onclick="filtrar('suculentas', this)">Suculentas y cactus</button>
            <button onclick="filtrar('hierbas', this)">Hierbas</button>
            <button onclick="filtrar('macetas', this)">Macetas</button>
        </div>

        <div class="productos">
            <?php foreach ($plantas as $planta) { ?>
                <?php include "includes/tarjeta.php"; ?>
            <?php } ?>
        </div>

        <p id="sinResultados">No se encontraron productos.</p>

    </main>

    <script src="js/catalogo.js"></script>

<?php include "includes/pie.php"; ?>
