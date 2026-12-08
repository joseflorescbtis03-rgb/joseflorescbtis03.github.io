
// Valida el campo Nombre completo
function validarNombre(nombre) {

    if (!nombre || nombre.trim() === "") {
        return "El nombre completo es obligatorio.";
    }

    if (nombre.trim().length < 3) {
        return "El nombre debe tener al menos 3 caracteres.";
    }

    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(nombre.trim())) {
        return "El nombre solo debe contener letras.";
    }

    return null;
}


// Valida el campo Correo
function validarCorreo(correo) {

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!correo || correo.trim() === "") {
        return "El correo electrónico es obligatorio.";
    }

    if (!emailRegex.test(correo.trim())) {
        return "Ingresa un correo electrónico válido.";
    }

    return null;
}


// Valida el campo País
function validarPais(pais) {

    if (!pais || pais.trim() === "") {
        return "Por favor, selecciona un país de la lista.";
    }

    return null;
}


// Valida el checkbox de mayoría de edad
function validarMayorEdad(mayorEdad) {

    if (!mayorEdad) {
        return "Debes confirmar que eres mayor de edad.";
    }

    return null;
}


// Valida el campo Edad
function validarEdad(edad) {

    if (!edad || isNaN(edad) || !/^\d+$/.test(String(edad).trim())) {
        return "La edad debe contener únicamente números.";
    }

    const edadNum = Number(edad);

    if (edadNum < 18 || edadNum > 120) {
        return "Debes tener entre 18 y 120 años para registrarte.";
    }

    return null;
}


// Valida el campo Contraseña
function validarPassword(password) {

    if (!password || password.trim() === "") {
        return "La contraseña es obligatoria.";
    }

    if (password.length < 6) {
        return "La contraseña debe tener al menos 6 caracteres.";
    }

    return null;
}


// Valida el tipo de usuario
function validarTipoUsuario(tipoUsuario) {

    if (!tipoUsuario || tipoUsuario.trim() === "") {
        return "Por favor, selecciona un tipo de usuario.";
    }

    return null;
}


// Valida el campo Sexo
function validarSexo(sexo) {

    if (!sexo || sexo.trim() === "") {
        return "Es obligatorio escoger una opción de sexo.";
    }

    return null;
}


// Exportación para Node.js
if (typeof module !== 'undefined' && module.exports) {

    module.exports = {
        validarNombre,
        validarCorreo,
        validarPais,
        validarMayorEdad,
        validarEdad,
        validarPassword,
        validarTipoUsuario,
        validarSexo
    };

}
