
// =====================================
// OBTENER ELEMENTOS
// =====================================

let telefono = document.getElementById("telefono");
let edad = document.getElementById("edad");
let correo = document.getElementById("correo");
let nombre = document.getElementById("nombre");
let formulario = document.getElementById("formularioCurso");
let botonRegistro = document.getElementById("botonRegistro");

// =====================================
// VALIDAR TELEFONO
// =====================================

telefono.addEventListener("input", function() {

    if (/[^\d]/.test(telefono.value)) {

        telefono.value = telefono.value.replace(/[^\d]/g, "");

    }

});

// =====================================
// VALIDAR EDAD
// =====================================

edad.addEventListener("input", function() {

    if (/[^\d]/.test(edad.value)) {

        edad.value = edad.value.replace(/[^\d]/g, "");

    }

});

// =====================================
// VALIDAR NOMBRE
// =====================================

nombre.addEventListener("input", function() {

    if (/[0-9]/.test(nombre.value)) {

        nombre.value = nombre.value.replace(/[0-9]/g, "");

    }

});

// =====================================
// VALIDAR FORMULARIO COMPLETO
// =====================================

formulario.addEventListener("submit", function(event) {

    // Validar campos personales

    let campos = document.querySelectorAll(".datos input");

    for (let i = 0; i < campos.length; i++) {

        if (campos[i].value.trim() === "") {

            event.preventDefault();

            alert("Error: debes llenar todos los campos.");

            campos[i].focus();

            return;

        }

    }

    // Validar correo

    let correoTexto = correo.value.trim();

    let expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!expresionCorreo.test(correoTexto)) {

        event.preventDefault();

        alert("Error: ingresa un correo válido.");

        correo.focus();

        return;

    }

    // Validar telefono

    if (!/^[0-9]{10,15}$/.test(telefono.value)) {

        event.preventDefault();

        alert("Error: el teléfono debe tener entre 10 y 15 números.");

        telefono.focus();

        return;

    }

    // Validar edad

    if (
        parseInt(edad.value) < 1 ||
        parseInt(edad.value) > 120
    ) {

        event.preventDefault();

        alert("Error: ingresa una edad válida.");

        edad.focus();

        return;

    }

    // Validar curso

    let cursoSeleccionado = document.querySelector(
        'input[name="curso"]:checked'
    );

    if (!cursoSeleccionado) {

        event.preventDefault();

        alert("Error: debes seleccionar un curso.");

        return;

    }

    // Validar nivel

    let nivelSeleccionado = document.querySelector(
        'input[name="nivel"]:checked'
    );

    if (!nivelSeleccionado) {

        event.preventDefault();

        alert("Error: debes seleccionar un nivel de conocimiento.");

        return;

    }

    // =================================
    // VALIDAR LAS 10 PREGUNTAS
    // =================================

    for (let i = 1; i <= 10; i++) {

        let respuesta = document.querySelector(
            'input[name="q' + i + '"]:checked'
        );

        if (!respuesta) {

            event.preventDefault();

            alert(
                "Debes responder todas las preguntas de la evaluación. " +
                "Falta la pregunta " + i + "."
            );

            let pregunta = document.querySelector(
                'input[name="q' + i + '"]'
            );

            pregunta.focus();

            return;

        }

    }

    // =================================
    // ENVIAR REGISTRO
    // =================================

    botonRegistro.disabled = true;

    botonRegistro.textContent = "Registrando...";

});
