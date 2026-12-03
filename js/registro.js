// Se ejecuta cuando se presiona "Registrarme".
// Si regresa false el formulario NO se envía al servidor.
function validar() {
    var nombre = document.getElementById("nombre").value;
    var apellidos = document.getElementById("apellidos").value;
    var correo = document.getElementById("correo").value;
    var contrasena = document.getElementById("contrasena").value;
    var confirmar = document.getElementById("confirmar").value;
    var mensaje = document.getElementById("mensaje");

    if (nombre == "" || apellidos == "" || correo == "" || contrasena == "" || confirmar == "") {
        mensaje.innerHTML = "Llena todos los campos.";
        mensaje.style.color = "#b33a3a";
        return false;
    } else if (contrasena.length < 8) {
        mensaje.innerHTML = "La contraseña debe tener 8 caracteres o más.";
        mensaje.style.color = "#b33a3a";
        return false;
    } else if (contrasena != confirmar) {
        mensaje.innerHTML = "Las contraseñas no coinciden.";
        mensaje.style.color = "#b33a3a";
        return false;
    }

    return true;
}
