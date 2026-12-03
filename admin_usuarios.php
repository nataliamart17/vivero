<?php
require "includes/inicio.php";

proteger(array("administrador"));

$titulo = "Usuarios";
$pagina = "panel";

$usuarios = listar_usuarios($conexion);

include "includes/encabezado.php";
?>

    <main>

        <p class="ruta"><a href="panel.php">Panel</a> › Usuarios</p>

        <h1>Usuarios</h1>

        <div class="tabla-scroll">
            <table class="tabla">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>

                <?php foreach ($usuarios as $usuario) { ?>
                    <tr>
                        <td><?php echo limpiar($usuario["nombre"] . " " . $usuario["apellidos"]); ?></td>
                        <td><?php echo limpiar($usuario["correo"]); ?></td>

                        <?php if ($usuario["id"] == $_SESSION["id_usuario"]) { ?>

                            <!-- No se puede cambiar el rol ni eliminar la cuenta propia -->
                            <td><?php echo limpiar($usuario["rol"]); ?> (tú)</td>
                            <td></td>

                        <?php } else { ?>

                            <td>
                                <form action="controladores/admin_usuarios.php" method="post">
                                    <input type="hidden" name="accion" value="rol">
                                    <input type="hidden" name="id" value="<?php echo $usuario["id"]; ?>">
                                    <select name="rol">
                                        <?php foreach ($roles as $rol) { ?>
                                            <option value="<?php echo $rol; ?>"<?php if ($usuario["rol"] == $rol) { echo " selected"; } ?>><?php echo $rol; ?></option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit" class="boton-chico">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <form action="controladores/admin_usuarios.php" method="post"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar a este usuario?')">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?php echo $usuario["id"]; ?>">
                                    <button type="submit" class="boton-chico boton-rojo">Eliminar</button>
                                </form>
                            </td>

                        <?php } ?>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </main>

<?php include "includes/pie.php"; ?>
