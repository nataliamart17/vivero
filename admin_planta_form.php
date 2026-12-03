<?php
require "includes/inicio.php";

proteger(array("administrador"));

// Si la dirección trae un id (admin_planta_form.php?id=3) se está editando esa planta,
// si no trae id se está agregando una nueva
$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

// Valores que aparecen en el formulario cuando se agrega una planta nueva
$planta = array(
    "nombre" => "",
    "categoria" => "interior",
    "precio" => "",
    "existencias" => 0,
    "tamano" => "",
    "descripcion" => "",
    "cuidados" => "",
    "imagen" => "hojas.svg",
    "color" => "verde",
    "destacada" => 0
);

// Si se está editando, se cargan los datos de esa planta
if ($id > 0) {
    $encontrada = buscar_planta($conexion, $id);

    if (!$encontrada) {
        poner_mensaje("Esa planta no existe.", "error");
        header("Location: admin_plantas.php");
        exit;
    }
    $planta = $encontrada;
}

$titulo = "Planta";
$pagina = "panel";

include "includes/encabezado.php";
?>

    <main>

        <p class="ruta"><a href="panel.php">Panel</a> › <a href="admin_plantas.php">Plantas</a> › <?php if ($id > 0) { echo "Editar"; } else { echo "Agregar"; } ?></p>

        <h1><?php if ($id > 0) { echo "Editar planta"; } else { echo "Agregar planta"; } ?></h1>

        <form class="form-admin" action="controladores/admin_plantas.php" method="post">
            <input type="hidden" name="accion" value="guardar">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="nombre">NOMBRE</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo limpiar($planta["nombre"]); ?>" required>

            <label for="categoria">CATEGORÍA</label>
            <select id="categoria" name="categoria">
                <?php foreach ($categorias as $clave => $nombre_categoria) { ?>
                    <option value="<?php echo $clave; ?>"<?php if ($planta["categoria"] == $clave) { echo " selected"; } ?>><?php echo $nombre_categoria; ?></option>
                <?php } ?>
            </select>

            <label for="precio">PRECIO (MXN)</label>
            <input type="number" id="precio" name="precio" step="0.01" min="0.01" value="<?php echo $planta["precio"]; ?>" required>

            <label for="existencias">EXISTENCIAS</label>
            <input type="number" id="existencias" name="existencias" min="0" value="<?php echo $planta["existencias"]; ?>" required>

            <label for="tamano">TAMAÑO</label>
            <input type="text" id="tamano" name="tamano" placeholder="Ej. Mediano (40 – 60 cm)" value="<?php echo limpiar($planta["tamano"]); ?>">

            <label for="descripcion">DESCRIPCIÓN</label>
            <textarea id="descripcion" name="descripcion" rows="4"><?php echo limpiar($planta["descripcion"]); ?></textarea>

            <label for="cuidados">CUIDADOS</label>
            <textarea id="cuidados" name="cuidados" rows="3"><?php echo limpiar($planta["cuidados"]); ?></textarea>

            <label for="imagen">IMAGEN</label>
            <select id="imagen" name="imagen">
                <?php foreach ($imagenes as $archivo) { ?>
                    <option value="<?php echo $archivo; ?>"<?php if ($planta["imagen"] == $archivo) { echo " selected"; } ?>><?php echo $archivo; ?></option>
                <?php } ?>
            </select>

            <label for="color">COLOR DE FONDO DE LA FOTO</label>
            <select id="color" name="color">
                <?php foreach ($colores as $color) { ?>
                    <option value="<?php echo $color; ?>"<?php if ($planta["color"] == $color) { echo " selected"; } ?>><?php echo $color; ?></option>
                <?php } ?>
            </select>

            <label class="casilla">
                <input type="checkbox" name="destacada" value="1"<?php if ($planta["destacada"] == 1) { echo " checked"; } ?>>
                MOSTRAR EN LA PÁGINA DE INICIO (SOLO SE VEN 3)
            </label>

            <button type="submit" class="boton">Guardar</button>
            <a href="admin_plantas.php" class="boton boton-borde">Cancelar</a>
        </form>

    </main>

<?php include "includes/pie.php"; ?>
