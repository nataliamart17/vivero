// Muestra solo las tarjetas de la categoría elegida
function filtrar(categoria, boton) {
    var tarjetas = document.querySelectorAll(".tarjeta");
    var visibles = 0;

    for (var i = 0; i < tarjetas.length; i++) {
        if (categoria == "todas" || tarjetas[i].classList.contains(categoria)) {
            tarjetas[i].style.display = "block";
            visibles = visibles + 1;
        } else {
            tarjetas[i].style.display = "none";
        }
    }

    // Quitar el color al botón que estaba activo y ponérselo al que se presionó
    var botones = document.querySelectorAll(".filtros button");
    for (var j = 0; j < botones.length; j++) {
        botones[j].classList.remove("activo");
    }
    boton.classList.add("activo");

    // Limpiar el buscador
    document.getElementById("buscador").value = "";

    mostrarMensaje(visibles);
}

// Muestra solo las tarjetas cuyo nombre contiene lo que se escribió
function buscar() {
    var texto = document.getElementById("buscador").value.toLowerCase();
    var tarjetas = document.querySelectorAll(".tarjeta");
    var visibles = 0;

    for (var i = 0; i < tarjetas.length; i++) {
        var nombre = tarjetas[i].querySelector("h3").innerHTML.toLowerCase();

        if (nombre.includes(texto)) {
            tarjetas[i].style.display = "block";
            visibles = visibles + 1;
        } else {
            tarjetas[i].style.display = "none";
        }
    }

    mostrarMensaje(visibles);
}

// Si no quedó ninguna tarjeta visible, se muestra el mensaje
function mostrarMensaje(visibles) {
    var mensaje = document.getElementById("sinResultados");

    if (visibles == 0) {
        mensaje.style.display = "block";
    } else {
        mensaje.style.display = "none";
    }
}
