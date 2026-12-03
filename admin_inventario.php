<?php
require "includes/inicio.php";

proteger(array("empleado", "administrador"));

$titulo = "Inventario";
$pagina = "panel";

$plantas = listar_plantas($conexion);

include "includes/encabezado.php";
?>

    <main>

        <p class="ruta"><a href="panel.php">Panel</a> › Inventario</p>

        <h1>Inventario</h1>

        <div class="tabla-scroll">
            <table class="tabla">
                <tr>
                    <th>Planta</th>
                    <th>Categoría</th>
                    <th>Existencias</th>
                </tr>

                <?php foreach ($plantas as $planta) { ?>
                    <tr>
                        <td><?php echo limpiar($planta["nombre"]); ?></td>
                        <td><?php echo limpiar($categorias[$planta["categoria"]]); ?></td>
                        <td>
                            <form action="controladores/admin_inventario.php" method="post">
                                <input type="hidden" name="id_planta" value="<?php echo $planta["id"]; ?>">
                                <input type="number" name="existencias" min="0" value="<?php echo $planta["existencias"]; ?>">
                                <button type="submit" class="boton-chico">Guardar</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </main>

<?php include "includes/pie.php"; ?>
