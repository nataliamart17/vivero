var precio = 350;
var disponibles = 12;
var cantidad = 1;

function sumar() {
    if (cantidad < disponibles) {
        cantidad = cantidad + 1;
        actualizar();
    }
}

function restar() {
    if (cantidad > 1) {
        cantidad = cantidad - 1;
        actualizar();
    }
}

// Cambia la cantidad y el subtotal que se ven en la página
function actualizar() {
    var subtotal = precio * cantidad;
    document.getElementById("cantidad").innerHTML = cantidad;
    document.getElementById("subtotal").innerHTML = "$" + subtotal + ".00";
}
