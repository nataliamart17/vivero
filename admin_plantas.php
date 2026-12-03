<?php
require "includes/inicio.php";

// Esta página es solo para el administrador
proteger(array("administrador"));

$titulo = "Plantas";
$pagina = "panel";

$plantas = listar_plantas($conexion);

include "includes/encabezado.php";
?>

    <main>

        <p class="ruta"><a href="panel.php">Panel</a> › Plantas</p>

        <div class="titulo-catalogo">
            <h1>Plantas del catálogo</h1>
            <a href="admin_planta_form.php" class="boton">Agregar planta</a>
        </div>

        <div class="tabla-scroll">
            <table class="tabla">
                <tr>
                    <th>Planta</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Existencias</th>
                    <th>Destacada</th>
                    <th>Acciones</th>
                </tr>

                <?php foreach ($plantas as $planta) { ?>
                    <tr>
                        <td><?php echo limpiar($planta["nombre"]); ?></td>
                        <td><?php echo limpiar($categorias[$planta["categoria"]]); ?></td>
                        <td><?php echo dinero($planta["precio"]); ?></td>
                        <td><?php echo $planta["existencias"]; ?></td>
                        <td><?php if ($planta["destacada"] == 1) { echo "Sí"; } else { echo "No"; } ?></td>
                        <td class="acciones">
                            <a href="admin_planta_form.php?id=<?php echo $planta["id"]; ?>" class="boton-chico">Editar</a>

                            <form action="controladores/admin_plantas.php" method="post"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar esta planta?')">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?php echo $planta["id"]; ?>">
                                <button type="submit" class="boton-chico boton-rojo">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </main>

<?php include "includes/pie.php"; ?>
