
document.addEventListener("DOMContentLoaded", () => {

    const formulario = document.getElementById("formulario-login");

    const inputNombre = document.getElementById("nombre");
    const inputCorreo = document.getElementById("correo");
    const inputPassword = document.getElementById("password");

    const errorNombre = document.getElementById("error-nombre");
    const errorCorreo = document.getElementById("error-correo");
    const errorPassword = document.getElementById("error-password");

    function validarNombre() {
        const valor = inputNombre.value.trim();

        if (valor === "") {
            errorNombre.textContent = "Por favor ingresa tu nombre.";
            return false;
        } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(valor)) {
            errorNombre.textContent = "El nombre no acepta números ni caracteres especiales.";
            return false;
        }

        errorNombre.textContent = "";
        return true;
    }

    function validarCorreo() {
        const valor = inputCorreo.value.trim();
        const formatoCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (valor === "") {
            errorCorreo.textContent = "El correo electrónico es obligatorio.";
            return false;
        } else if (!formatoCorreo.test(valor)) {
            errorCorreo.textContent = "Por favor ingresa un correo válido.";
            return false;
        }

        errorCorreo.textContent = "";
        return true;
    }

    function validarPassword() {
        const valor = inputPassword.value;

        if (valor.trim() === "") {
            errorPassword.textContent = "La contraseña es obligatoria.";
            return false;
        } else if (valor.length < 6) {
            errorPassword.textContent = "La contraseña debe tener al menos 6 caracteres.";
            return false;
        }

        errorPassword.textContent = "";
        return true;
    }

    inputNombre.addEventListener("input", validarNombre);
    inputCorreo.addEventListener("input", validarCorreo);
    inputPassword.addEventListener("input", validarPassword);

    formulario.addEventListener("submit", (evento) => {

        const nombreOk = validarNombre();
        const correoOk = validarCorreo();
        const passwordOk = validarPassword();

        if (!nombreOk || !correoOk || !passwordOk) {
            evento.preventDefault();
        }

    });

});
