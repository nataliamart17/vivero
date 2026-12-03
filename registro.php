<?php
require "includes/inicio.php";

$titulo = "Registro";
$pagina = "registro";

include "includes/encabezado.php";
?>

    <main class="pagina-formulario">

        <section class="panel">
            <h2>Únete a Raíz Verde</h2>
            <p>Regístrate para hacer tus pedidos</p>
            <img src="img/hojas.svg" alt="Planta">
        </section>

        <section class="formulario">
            <h1>Crear cuenta</h1>

            <form action="controladores/registro.php" method="post" onsubmit="return validar()">
                <label for="nombre">NOMBRE</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej. María">

                <label for="apellidos">APELLIDOS</label>
                <input type="text" id="apellidos" name="apellidos" placeholder="Ej. López Hernández">

                <label for="correo">CORREO ELECTRÓNICO</label>
                <input type="email" id="correo" name="correo" placeholder="correo@ejemplo.com">

                <label for="contrasena">CONTRASEÑA (MÍNIMO 8 CARACTERES)</label>
                <input type="password" id="contrasena" name="contrasena" placeholder="••••••••">

                <label for="confirmar">CONFIRMAR CONTRASEÑA</label>
                <input type="password" id="confirmar" name="confirmar" placeholder="••••••••">

                <button type="submit" class="boton">Registrarme</button>
            </form>

            <p id="mensaje"></p>

            <p class="subtitulo">¿Ya tienes cuenta? <a href="login.php" class="enlace">Inicia sesión</a></p>
        </section>

    </main>

    <script src="js/registro.js"></script>

<?php include "includes/pie.php"; ?>
