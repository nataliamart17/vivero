<?php
require "includes/inicio.php";

$titulo = "Iniciar sesión";
$pagina = "login";

include "includes/encabezado.php";
?>

    <main class="pagina-formulario">

        <section class="panel">
            <h2>Bienvenido de nuevo</h2>
            <p>Accede para ver y hacer tus pedidos</p>
            <img src="img/hojas.svg" alt="Planta">
        </section>

        <section class="formulario">
            <h1>Iniciar sesión</h1>
            <p class="subtitulo">Clientes, empleados y administrador ingresan desde este formulario.</p>

            <form action="controladores/login.php" method="post">
                <label for="correo">CORREO ELECTRÓNICO</label>
                <input type="email" id="correo" name="correo" placeholder="correo@ejemplo.com" required>

                <label for="contrasena">CONTRASEÑA</label>
                <input type="password" id="contrasena" name="contrasena" placeholder="••••••••" required>

                <button type="submit" class="boton">Iniciar sesión</button>
            </form>

            <hr>

            <p class="subtitulo">¿Aún no tienes cuenta?</p>
            <a href="registro.php" class="boton boton-borde">Regístrate</a>
        </section>

    </main>

<?php include "includes/pie.php"; ?>
