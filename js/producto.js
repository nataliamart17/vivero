// El precio y las piezas disponibles vienen de la base de datos,
// PHP los deja escritos en el formulario (data-precio y data-disponibles)
var compra = document.getElementById("compra");
var precio = parseFloat(compra.getAttribute("data-precio"));
var disponibles = parseInt(compra.getAttribute("data-disponibles"));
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
// y también el campo oculto que se manda al servidor
function actualizar() {
    var subtotal = precio * cantidad;
    document.getElementById("cantidad").innerHTML = cantidad;
    // toLocaleString pone las comas y los dos decimales (ejemplo: $1,400.00)
    document.getElementById("subtotal").innerHTML = "$" + subtotal.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById("campoCantidad").value = cantidad;
}
