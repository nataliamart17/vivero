function registrar() {
    var nombre = document.getElementById("nombre").value;
    var apellidos = document.getElementById("apellidos").value;
    var correo = document.getElementById("correo").value;
    var contrasena = document.getElementById("contrasena").value;
    var confirmar = document.getElementById("confirmar").value;
    var mensaje = document.getElementById("mensaje");

    if (nombre == "" || apellidos == "" || correo == "" || contrasena == "" || confirmar == "") {
        mensaje.innerHTML = "Llena todos los campos.";
        mensaje.style.color = "#b33a3a";
    } else if (contrasena.length < 8) {
        mensaje.innerHTML = "La contraseña debe tener 8 caracteres o más.";
        mensaje.style.color = "#b33a3a";
    } else if (contrasena != confirmar) {
        mensaje.innerHTML = "Las contraseñas no coinciden.";
        mensaje.style.color = "#b33a3a";
    } else {
        mensaje.innerHTML = "¡Cuenta creada! Ya puedes iniciar sesión.";
        mensaje.style.color = "#2e6b45";
    }
}
