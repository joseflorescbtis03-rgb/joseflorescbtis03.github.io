
document.addEventListener("DOMContentLoaded", function () {

    const contenedor = document.getElementById("contenedor-progreso");
    const totalCursos = document.getElementById("total-cursos");
    const cursosCompletados = document.getElementById("cursos-completados");
    const progresoGeneral = document.getElementById("progreso-general");

    // Preguntas correspondientes a cada curso
    const preguntasCursos = {

        "Uso de celular y aplicaciones": [
            "¿Aprendiste a encender y desbloquear tu celular?",
            "¿Sabes realizar y recibir llamadas?",
            "¿Aprendiste a guardar contactos?",
            "¿Sabes descargar e instalar aplicaciones?",
            "¿Puedes utilizar la cámara y la galería?"
        ],

        "WhatsApp para la familia": [
            "¿Aprendiste a enviar mensajes?",
            "¿Sabes enviar fotografías y videos?",
            "¿Puedes realizar videollamadas?",
            "¿Aprendiste a crear grupos familiares?",
            "¿Sabes configurar tu privacidad?"
        ],

        "Computadora básica": [
            "¿Aprendiste a encender y apagar correctamente la computadora?",
            "¿Sabes utilizar el teclado?",
            "¿Puedes utilizar el ratón?",
            "¿Aprendiste a crear y guardar documentos?",
            "¿Sabes navegar por internet?"
        ],

        "Banco en línea y transferencias": [
            "¿Aprendiste a consultar el saldo de tu cuenta?",
            "¿Sabes identificar los movimientos bancarios?",
            "¿Aprendiste cómo realizar una transferencia?",
            "¿Sabes identificar páginas bancarias oficiales?",
            "¿Aprendiste a proteger tus datos bancarios?"
        ],

        "Seguridad y prevención de fraudes": [
            "¿Aprendiste a crear contraseñas seguras?",
            "¿Sabes reconocer mensajes sospechosos?",
            "¿Puedes identificar posibles llamadas fraudulentas?",
            "¿Aprendiste a proteger tus datos personales?",
            "¿Sabes qué hacer si recibes un intento de fraude?"
        ],

        "Creación de contenido digital": [
            "¿Aprendiste a tomar y editar fotografías?",
            "¿Sabes crear y editar videos?",
            "¿Aprendiste a publicar contenido en redes sociales?",
            "¿Sabes administrar grupos comunitarios?",
            "¿Aprendiste a compartir contenido de manera responsable?"
        ]

    };

    // Actualizar resumen general
    function actualizarResumen(cursos) {

        let completados = 0;
        let suma = 0;

        cursos.forEach(curso => {

            let porcentaje = Number(curso.porcentaje) || 0;

            suma += porcentaje;

            if (porcentaje >= 100) {
                completados++;
            }

        });

        totalCursos.textContent = cursos.length;
        cursosCompletados.textContent = completados;

        let promedio = cursos.length > 0 ? suma / cursos.length : 0;

        progresoGeneral.textContent = promedio.toFixed(2) + "%";
    }

    // Cargar cursos del usuario
    function cargarProgreso() {

        fetch("obtener_progreso.php")

            .then(respuesta => respuesta.json())

            .then(datos => {

                if (!datos.exito) {
                    contenedor.textContent = datos.mensaje || "No se pudieron cargar los cursos.";
                    return;
                }

                const cursos = datos.cursos || [];

                contenedor.innerHTML = "";

                actualizarResumen(cursos);

                if (cursos.length === 0) {
                    contenedor.textContent = "Aún no tienes cursos confirmados.";
                    return;
                }

                // Crear tarjeta por cada curso comprado
                cursos.forEach(curso => {

                    const tarjeta = document.createElement("div");
                    tarjeta.className = "tarjeta-curso";

                    const nombre = document.createElement("h3");
                    nombre.textContent = curso.producto;

                    const duracion = document.createElement("p");
                    duracion.textContent = "Duración: " + curso.duracion;

                    const porcentaje = Number(curso.porcentaje) || 0;

                    const textoProgreso = document.createElement("p");
                    textoProgreso.className = "texto-progreso";
                    textoProgreso.textContent = "Progreso: " + porcentaje.toFixed(2) + "%";

                    // Barra de progreso
                    const barra = document.createElement("div");
                    barra.className = "barra-progreso";

                    const relleno = document.createElement("div");
                    relleno.className = "relleno-progreso";

                    relleno.style.width = Math.min(100, Math.max(0, porcentaje)) + "%";

                    barra.appendChild(relleno);

                    // Título de actividades
                    const titulo = document.createElement("h4");
                    titulo.textContent = "Actividades del curso";

                    const lista = document.createElement("div");
                    lista.className = "lista-actividades";

                    // Buscar preguntas del curso
                    const preguntas = preguntasCursos[curso.producto] || [
                        "¿Completaste la actividad 1?",
                        "¿Completaste la actividad 2?",
                        "¿Completaste la actividad 3?",
                        "¿Completaste la actividad 4?",
                        "¿Completaste la actividad 5?"
                    ];

                    // Crear los cinco checkboxes
                    for (let i = 1; i <= 5; i++) {

                        const actividad = document.createElement("label");
                        actividad.className = "actividad";

                        const pregunta = document.createElement("span");
                        pregunta.textContent = preguntas[i - 1];

                        const checkbox = document.createElement("input");
                        checkbox.type = "checkbox";

                        checkbox.checked = Number(curso["actividad" + i]) === 1;

                        actividad.appendChild(pregunta);
                        actividad.appendChild(checkbox);

                        lista.appendChild(actividad);
                    }

                    // Botón para guardar
                    const boton = document.createElement("button");
                    boton.type = "button";
                    boton.textContent = "Actualizar";

                    boton.addEventListener("click", function () {

                        const respuestas = lista.querySelectorAll("input[type='checkbox']");

                        const datos = {
                            idCarrito: curso.idCarrito
                        };

                        respuestas.forEach((checkbox, indice) => {

                            datos["actividad" + (indice + 1)] = checkbox.checked ? 1 : 0;

                        });

                        boton.disabled = true;
                        boton.textContent = "Guardando...";

                        fetch("actualizar_progreso.php", {

                            method: "POST",

                            headers: {
                                "Content-Type": "application/json"
                            },

                            body: JSON.stringify(datos)

                        })

                        .then(respuesta => respuesta.json())

                        .then(resultado => {

                            if (!resultado.exito) {
                                alert(resultado.mensaje);
                                return;
                            }

                            alert("¡Progreso actualizado correctamente!");

                            cargarProgreso();

                        })

                        .catch(error => {

                            console.error(error);

                            alert("Error al guardar el progreso.");

                        })

                        .finally(() => {

                            boton.disabled = false;
                            boton.textContent = "Actualizar";

                        });

                    });

                    // Agregar elementos a la tarjeta
                    tarjeta.appendChild(nombre);
                    tarjeta.appendChild(duracion);
                    tarjeta.appendChild(textoProgreso);
                    tarjeta.appendChild(barra);
                    tarjeta.appendChild(titulo);
                    tarjeta.appendChild(lista);
                    tarjeta.appendChild(boton);

                    contenedor.appendChild(tarjeta);

                });

            })

            .catch(error => {

                console.error("Error:", error);

                contenedor.textContent = "Error al conectar con el servidor.";

            });

    }

    cargarProgreso();

});
