document.addEventListener("DOMContentLoaded", function () {

    const formulario =
        document.getElementById("formularioPregunta");

    const respuestas =
        Array.from(
            document.querySelectorAll(".checkbox-respuesta")
        );

    const botonContinuar =
        document.getElementById("botonContinuar");

    const aviso =
        document.getElementById("avisoRespuestas");


    function actualizarSeleccion() {

        const seleccionadas =
            respuestas.filter(function (respuesta) {
                return respuesta.checked;
            });


        /*
         * Impedir seleccionar más de dos.
         */

        if (seleccionadas.length >= 2) {

            respuestas.forEach(function (respuesta) {

                if (!respuesta.checked) {
                    respuesta.disabled = true;
                }

            });

        } else {

            respuestas.forEach(function (respuesta) {
                respuesta.disabled = false;
            });

        }


        /*
         * Activar el botón únicamente cuando haya dos.
         */

        botonContinuar.disabled =
            seleccionadas.length !== 2;


        /*
         * Añadir estilo visual a las seleccionadas.
         */

        respuestas.forEach(function (respuesta) {

            const tarjeta =
                respuesta.closest(".opcion-respuesta");

            tarjeta.classList.toggle(
                "seleccionada",
                respuesta.checked
            );

        });


        /*
         * Mostrar indicación.
         */

        if (seleccionadas.length === 0) {

            aviso.textContent =
                "Selecciona dos respuestas.";

        } else if (seleccionadas.length === 1) {

            aviso.textContent =
                "Selecciona una respuesta más.";

        } else {

            aviso.textContent =
                "Ya has seleccionado dos respuestas.";

        }

    }


    respuestas.forEach(function (respuesta) {

        respuesta.addEventListener(
            "change",
            actualizarSeleccion
        );

    });


    formulario.addEventListener("submit", function (evento) {

        const seleccionadas =
            respuestas.filter(function (respuesta) {
                return respuesta.checked;
            });

        if (seleccionadas.length !== 2) {

            evento.preventDefault();

            aviso.textContent =
                "Debes seleccionar exactamente dos respuestas.";

        }

    });


    actualizarSeleccion();

});