
// ==========================================
// NAVEGACION ENTRE SECCIONES
// ==========================================

const btnCreate = document.getElementById("btnCreate");
const btnEliminar = document.getElementById("btnEliminar");
const btnActualizar = document.getElementById("btnActualizar");
const btnConsultas = document.getElementById("btnConsultas");

const inicio = document.getElementById("inicio");
const crear = document.getElementById("crear");
const eliminar = document.getElementById("eliminar");
const actualizar = document.getElementById("actualizar");
const consultas = document.getElementById("consultas");

function mostrarSeccion(seccion) {

    inicio.classList.add("oculto");
    crear.classList.add("oculto");
    eliminar.classList.add("oculto");
    actualizar.classList.add("oculto");
    consultas.classList.add("oculto");

    btnCreate.classList.remove("activa");
    btnEliminar.classList.remove("activa");
    btnActualizar.classList.remove("activa");
    btnConsultas.classList.remove("activa");

    seccion.classList.remove("oculto");
}


// BOTON CREATE

btnCreate.addEventListener("click", function() {
    mostrarSeccion(crear);
    btnCreate.classList.add("activa");
});


// BOTON ELIMINAR

btnEliminar.addEventListener("click", function() {
    mostrarSeccion(eliminar);
    btnEliminar.classList.add("activa");
});


// BOTON ACTUALIZAR

btnActualizar.addEventListener("click", function() {
    mostrarSeccion(actualizar);
    btnActualizar.classList.add("activa");
});


// BOTON CONSULTAS

btnConsultas.addEventListener("click", function() {
    mostrarSeccion(consultas);
    btnConsultas.classList.add("activa");
});


// ==========================================
// CREATE - GUARDAR PRODUCTO
// ==========================================

const formCrear = document.getElementById("formCrear");

formCrear.addEventListener("submit", async function(evento) {

    evento.preventDefault();

    const producto = document.getElementById("producto").value;
    const precio = document.getElementById("precio").value;
    const cantidad = document.getElementById("cantidad").value;
    const mensaje = document.getElementById("mensaje");

    mensaje.textContent = "Guardando producto...";

    try {

        const respuesta = await fetch("guardar_producto.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                producto: producto,
                precio: precio,
                cantidad: cantidad
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {
            throw new Error(resultado.mensaje || "No se pudo guardar el producto.");
        }

        document.getElementById("idCarrito").value = resultado.idCarrito;

        document.getElementById("producto").value = "";
        document.getElementById("precio").value = "";
        document.getElementById("cantidad").value = "";

        mensaje.textContent = resultado.mensaje;

    } catch (error) {

        mensaje.textContent = error.message;

    }

});


// ==========================================
// ELIMINAR - BUSCAR PRODUCTO
// ==========================================

const btnBuscar = document.getElementById("btnBuscar");
const btnEliminarProducto = document.getElementById("btnEliminarProducto");

let idProductoEncontrado = null;

btnBuscar.addEventListener("click", async function() {

    const idCarrito = document.getElementById("idEliminar").value;
    const mensaje = document.getElementById("mensajeEliminar");

    if (idCarrito === "" || Number(idCarrito) <= 0) {
        mensaje.textContent = "Escribe un ID válido.";
        return;
    }

    mensaje.textContent = "Buscando producto...";

    try {

        const respuesta = await fetch("consultar_producto.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                idCarrito: idCarrito
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {
            throw new Error(resultado.mensaje);
        }

        document.getElementById("productoEliminar").value = resultado.producto;
        document.getElementById("precioEliminar").value = resultado.precio;
        document.getElementById("cantidadEliminar").value = resultado.cantidad;
        document.getElementById("subtotalEliminar").value = resultado.subtotal;

        idProductoEncontrado = resultado.idCarrito;

        mensaje.textContent = "Producto encontrado correctamente.";

    } catch (error) {

        idProductoEncontrado = null;

        document.getElementById("productoEliminar").value = "";
        document.getElementById("precioEliminar").value = "";
        document.getElementById("cantidadEliminar").value = "";
        document.getElementById("subtotalEliminar").value = "";

        mensaje.textContent = error.message;

    }

});


// ==========================================
// ELIMINAR - ELIMINAR PRODUCTO
// ==========================================

btnEliminarProducto.addEventListener("click", async function() {

    const mensaje = document.getElementById("mensajeEliminar");

    if (idProductoEncontrado === null) {
        mensaje.textContent = "Primero consulta un producto.";
        return;
    }

    const confirmar = confirm("¿Estás seguro de eliminar este producto?");

    if (!confirmar) {
        return;
    }

    try {

        const respuesta = await fetch("eliminar_producto.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                idCarrito: idProductoEncontrado
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {
            throw new Error(resultado.mensaje);
        }

        document.getElementById("idEliminar").value = "";
        document.getElementById("productoEliminar").value = "";
        document.getElementById("precioEliminar").value = "";
        document.getElementById("cantidadEliminar").value = "";
        document.getElementById("subtotalEliminar").value = "";

        idProductoEncontrado = null;

        mensaje.textContent = resultado.mensaje;

    } catch (error) {

        mensaje.textContent = error.message;

    }

});


// ==========================================
// ACTUALIZAR - BUSCAR CURSO EN CATALOGO
// ==========================================

const btnBuscarActualizar = document.getElementById("btnBuscarActualizar");
const formActualizar = document.getElementById("formActualizar");

let idCatalogoEncontrado = null;

btnBuscarActualizar.addEventListener("click", async function() {

    const idCatalogo = document.getElementById("idActualizar").value;
    const mensaje = document.getElementById("mensajeActualizar");

    if (idCatalogo === "" || Number(idCatalogo) <= 0) {
        mensaje.textContent = "Escribe un ID válido.";
        formActualizar.classList.add("oculto");
        idCatalogoEncontrado = null;
        return;
    }

    mensaje.textContent = "Buscando curso...";
    formActualizar.classList.add("oculto");
    idCatalogoEncontrado = null;

    try {

        const respuesta = await fetch("consultar_catalogo.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                idCatalogo: idCatalogo
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {
            throw new Error(resultado.mensaje || "No se encontró el curso.");
        }

        document.getElementById("idCatalogoActualizar").value = resultado.idCatalogo;
        document.getElementById("productoActualizar").value = resultado.producto;
        document.getElementById("costoActualizar").value = resultado.costo;
        document.getElementById("duracionActualizar").value = resultado.duracion;

        idCatalogoEncontrado = resultado.idCatalogo;

        formActualizar.classList.remove("oculto");

        mensaje.textContent = "Curso encontrado. Ya puedes modificar sus datos.";

    } catch (error) {

        formActualizar.classList.add("oculto");
        idCatalogoEncontrado = null;

        mensaje.textContent = error.message;

    }

});


// ==========================================
// ACTUALIZAR - GUARDAR CAMBIOS
// ==========================================

formActualizar.addEventListener("submit", async function(evento) {

    evento.preventDefault();

    const mensaje = document.getElementById("mensajeActualizar");

    if (idCatalogoEncontrado === null) {
        mensaje.textContent = "Primero debes buscar un curso.";
        return;
    }

    const producto = document.getElementById("productoActualizar").value.trim();
    const costo = document.getElementById("costoActualizar").value;
    const duracion = document.getElementById("duracionActualizar").value.trim();

    if (producto === "" || costo === "" || Number(costo) < 0 || duracion === "") {
        mensaje.textContent = "Completa correctamente todos los campos.";
        return;
    }

    mensaje.textContent = "Guardando cambios...";

    try {

        const respuesta = await fetch("actualizar_producto_catalogo.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                idCatalogo: idCatalogoEncontrado,
                producto: producto,
                costo: costo,
                duracion: duracion
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {
            throw new Error(resultado.mensaje || "No se pudieron guardar los cambios.");
        }

        mensaje.textContent = resultado.mensaje;

    } catch (error) {

        mensaje.textContent = error.message;

    }

});


// ==========================================
// CONSULTAS - BUSCAR REGISTROS EN CARRITO
// ==========================================

const btnBuscarConsulta = document.getElementById("btnBuscarConsulta");

btnBuscarConsulta.addEventListener("click", async function() {

    const busqueda = document.getElementById("buscarConsulta").value.trim();
    const mensaje = document.getElementById("mensajeConsulta");
    const resultados = document.getElementById("resultadosConsulta");

    resultados.innerHTML = "";

    if (busqueda === "") {
        mensaje.textContent = "Escribe un producto, duración o ID de usuario.";
        return;
    }

    mensaje.textContent = "Buscando registros...";

    try {

        const respuesta = await fetch("consultas.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                busqueda: busqueda
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {
            throw new Error(resultado.mensaje || "No se pudieron consultar los registros.");
        }

        if (!Array.isArray(resultado.registros) || resultado.registros.length === 0) {
            mensaje.textContent = "No se encontraron registros.";
            return;
        }

        const columnas = Object.keys(resultado.registros[0]);

        let tabla = "<table><thead><tr>";

        columnas.forEach(function(columna) {
            tabla += "<th>" + escaparHTML(columna) + "</th>";
        });

        tabla += "</tr></thead><tbody>";

        resultado.registros.forEach(function(registro) {

            tabla += "<tr>";

            columnas.forEach(function(columna) {
                tabla += "<td>" + escaparHTML(registro[columna]) + "</td>";
            });

            tabla += "</tr>";

        });

        tabla += "</tbody></table>";

        resultados.innerHTML = tabla;

        mensaje.textContent = "Se encontraron " + resultado.registros.length + " registro(s).";

    } catch (error) {

        mensaje.textContent = error.message;

    }

});


// ==========================================
// FUNCION PARA MOSTRAR DATOS DE FORMA SEGURA
// ==========================================

function escaparHTML(valor) {

    if (valor === null || valor === undefined) {
        return "";
    }

    return String(valor).replace(/[&<>"']/g, function(caracter) {

        const caracteres = {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;"
        };

        return caracteres[caracter];

    });

}
