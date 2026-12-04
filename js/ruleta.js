document.addEventListener("DOMContentLoaded", function () {

    /* =================================================
       ELEMENTOS DE LA PANTALLA
    ================================================= */

    const imagenRuleta =
        document.getElementById("imagenRuleta");

    const botonTirar =
        document.getElementById("botonTirar");

    const mensajeGirando =
        document.getElementById("mensajeGirando");

    const nombreRubro =
        document.getElementById("nombreRubro");

    const textoPregunta =
        document.getElementById("textoPregunta");

    const preguntaId =
        document.getElementById("preguntaId");

    const categoriaFormulario =
        document.getElementById(
            "categoriaElegidaFormulario"
        );

    const formularioRespuestas =
        document.getElementById(
            "formularioRespuestas"
        );

    const botonContinuar =
        document.getElementById("botonContinuar");

    const avisoRespuestas =
        document.getElementById("avisoRespuestas");

    const errorPregunta =
        document.getElementById("errorPregunta");


    const tarjetas = [
        document.getElementById("respuesta1"),
        document.getElementById("respuesta2"),
        document.getElementById("respuesta3"),
        document.getElementById("respuesta4"),
        document.getElementById("respuesta5")
    ];


    if (!imagenRuleta || !botonTirar) {

        console.error(
            "No se encuentra la ruleta o el botón TIRAR."
        );

        return;
    }


    /* =================================================
       CATEGORÍAS DE LA RULETA
    ================================================= */

    const rutaImagenes =
        "assets/imagenes/ruleta/";


    const categorias = [

        {
            clave: "mente",
            imagen: "ruleta-mente.png"
        },

        {
            clave: "sueno",
            imagen: "ruleta-sueño.png"
        },

        {
            clave: "digestivo",
            imagen: "ruleta-digestivo.png"
        },

        {
            clave: "piel",
            imagen: "ruleta-piel.png"
        },

        {
            clave: "locomotor",
            imagen: "ruleta-locomotor.png"
        },

        {
            clave: "genitalurinario",
            imagen: "ruleta-genitalurinario.png"
        },

        {
            clave: "respiratorio",
            imagen: "ruleta-respiratorio.png"
        },

        {
            clave: "circulacion",
            imagen: "ruleta-circulacion.png"
        },

        {
            clave: "cabeza",
            imagen: "ruleta-cabeza.png"
        },

        {
            clave: "general",
            imagen: "ruleta-general.png"
        },

        {
            clave: "antecedentes",
            imagen: "ruleta-antecedentes.png"
        }

    ];


    let seleccionandoCategoria = false;
    let enviandoFormulario = false;


    /* =================================================
       SISTEMA DE SONIDO

       Los sonidos se generan directamente desde
       JavaScript. No necesitas archivos MP3.
    ================================================= */

    let contextoAudio = null;


    function obtenerContextoAudio() {

        if (!contextoAudio) {

            const ConstructorAudio =
                window.AudioContext ||
                window.webkitAudioContext;


            if (!ConstructorAudio) {

                console.warn(
                    "Este navegador no admite AudioContext."
                );

                return null;
            }


            contextoAudio =
                new ConstructorAudio();

        }


        if (contextoAudio.state === "suspended") {

            contextoAudio
                .resume()
                .catch(function () {

                    console.warn(
                        "No se pudo activar el sonido."
                    );

                });

        }


        return contextoAudio;

    }


    function reproducirTono(
        frecuenciaInicial,
        frecuenciaFinal,
        duracion,
        volumen = 0.035,
        tipo = "sine"
    ) {

        const contexto =
            obtenerContextoAudio();


        if (!contexto) {
            return;
        }


        const oscilador =
            contexto.createOscillator();

        const ganancia =
            contexto.createGain();

        const ahora =
            contexto.currentTime;


        oscilador.type =
            tipo;


        oscilador.frequency.setValueAtTime(
            frecuenciaInicial,
            ahora
        );


        oscilador.frequency.exponentialRampToValueAtTime(
            Math.max(1, frecuenciaFinal),
            ahora + duracion
        );


        ganancia.gain.setValueAtTime(
            0.0001,
            ahora
        );


        ganancia.gain.exponentialRampToValueAtTime(
            volumen,
            ahora + 0.015
        );


        ganancia.gain.exponentialRampToValueAtTime(
            0.0001,
            ahora + duracion
        );


        oscilador.connect(
            ganancia
        );

        ganancia.connect(
            contexto.destination
        );


        oscilador.start(
            ahora
        );

        oscilador.stop(
            ahora + duracion + 0.03
        );

    }


    function sonidoTirar() {

        reproducirTono(
            220,
            430,
            0.17,
            0.04,
            "sine"
        );

    }


    function sonidoCambio() {

        reproducirTono(
            530,
            450,
            0.075,
            0.022,
            "triangle"
        );

    }


    function sonidoCategoriaFinal() {

        reproducirTono(
            440,
            700,
            0.22,
            0.045,
            "sine"
        );


        setTimeout(function () {

            reproducirTono(
                660,
                900,
                0.26,
                0.035,
                "sine"
            );

        }, 95);

    }


    function sonidoSeleccion(marcada) {

        if (marcada) {

            reproducirTono(
                630,
                790,
                0.10,
                0.03,
                "sine"
            );

        } else {

            reproducirTono(
                700,
                510,
                0.09,
                0.023,
                "sine"
            );

        }

    }


    function sonidoContinuar() {

        reproducirTono(
            410,
            650,
            0.17,
            0.04,
            "triangle"
        );


        setTimeout(function () {

            reproducirTono(
                620,
                820,
                0.16,
                0.03,
                "sine"
            );

        }, 75);

    }


    /* =================================================
       PRECARGAR LAS IMÁGENES
    ================================================= */

    categorias.forEach(function (categoria) {

        const imagen =
            new Image();

        imagen.src =
            rutaImagenes +
            categoria.imagen;

    });


    /* =================================================
       PULSAR TIRAR
    ================================================= */

    botonTirar.addEventListener(
        "click",
        async function () {

            if (seleccionandoCategoria) {
                return;
            }


            sonidoTirar();

            seleccionandoCategoria = true;
            botonTirar.disabled = true;

            limpiarPregunta();


            if (mensajeGirando) {

                mensajeGirando.textContent =
                    "Eligiendo categoría...";

                mensajeGirando.classList.add(
                    "visible"
                );

            }


            try {

                let categoriaAnterior = null;


                /* Cinco ruletas provisionales */

                for (
                    let numero = 1;
                    numero <= 5;
                    numero++
                ) {

                    const categoriaTemporal =
                        obtenerCategoriaDistinta(
                            categoriaAnterior
                        );

                    categoriaAnterior =
                        categoriaTemporal;


                    await mostrarRuleta(
                        categoriaTemporal,
                        obtenerDuracion(numero),
                        true
                    );

                }


                /* Sexta ruleta definitiva */

                const categoriaFinal =
                    obtenerCategoriaDistinta(
                        categoriaAnterior
                    );


                await mostrarRuleta(
                    categoriaFinal,
                    500,
                    false
                );


                imagenRuleta.classList.remove(
                    "seleccionada"
                );


                void imagenRuleta.offsetWidth;


                imagenRuleta.classList.add(
                    "seleccionada"
                );


                sonidoCategoriaFinal();


                if (mensajeGirando) {

                    mensajeGirando.classList.remove(
                        "visible"
                    );

                }


                sessionStorage.setItem(
                    "categoriaElegida",
                    categoriaFinal.clave
                );


                await cargarPregunta(
                    categoriaFinal.clave
                );

            } catch (error) {

                console.error(error);


                mostrarError(
                    error.message ||
                    "No se ha podido cargar la pregunta."
                );


                botonTirar.disabled = false;

            } finally {

                seleccionandoCategoria = false;

            }

        }
    );


    /* =================================================
       ELEGIR UNA CATEGORÍA DIFERENTE
    ================================================= */

    function obtenerCategoriaDistinta(
        categoriaAnterior
    ) {

        let categoriaNueva;


        do {

            const indice =
                Math.floor(
                    Math.random() *
                    categorias.length
                );


            categoriaNueva =
                categorias[indice];

        } while (
            categoriaAnterior &&
            categoriaNueva.clave ===
            categoriaAnterior.clave
        );


        return categoriaNueva;

    }


    /* =================================================
       MOSTRAR UNA RULETA
    ================================================= */

    async function mostrarRuleta(
        categoria,
        duracion,
        reproducirCambio
    ) {

        imagenRuleta.classList.add(
            "cambiando"
        );


        await esperar(
            70
        );


        imagenRuleta.src =
            rutaImagenes +
            categoria.imagen;


        if (reproducirCambio) {

            sonidoCambio();

        }


        imagenRuleta.classList.remove(
            "cambiando"
        );


        await esperar(
            duracion
        );

    }


    function obtenerDuracion(numero) {

        const tiempos = {
            1: 140,
            2: 180,
            3: 220,
            4: 280,
            5: 370
        };


        return tiempos[numero] || 200;

    }


    /* =================================================
       CARGAR LA PREGUNTA DESDE PHP
    ================================================= */

    async function cargarPregunta(categoria) {

        mostrarError("");


        const url =
            "php/obtenerPreguntaRuleta.php" +
            "?categoria=" +
            encodeURIComponent(categoria) +
            "&v=" +
            Date.now();


        const respuesta = await fetch(
            url,
            {
                method: "GET",
                cache: "no-store",

                headers: {
                    "Accept": "application/json"
                }
            }
        );


        const contenido =
            await respuesta.text();


        let datos;


        try {

            datos =
                JSON.parse(contenido);

        } catch (error) {

            console.error(
                "Respuesta recibida del PHP:",
                contenido
            );


            throw new Error(
                "El servidor no ha devuelto datos válidos."
            );

        }


        if (!respuesta.ok || !datos.ok) {

            throw new Error(
                datos.mensaje ||
                "No se ha encontrado una pregunta."
            );

        }


        mostrarPregunta(
            datos.pregunta
        );

    }


    /* =================================================
       MOSTRAR PREGUNTA CON ANIMACIÓN
    ================================================= */

    function mostrarPregunta(pregunta) {

        prepararAnimacionesEntrada();


        if (nombreRubro) {

            nombreRubro.textContent =
                pregunta.rubro || "";

        }


        if (textoPregunta) {

            textoPregunta.textContent =
                pregunta.texto || "";

        }


        if (preguntaId) {

            preguntaId.value =
                pregunta.id || "";

        }


        if (categoriaFormulario) {

            categoriaFormulario.value =
                pregunta.categoria || "";

        }


        limpiarTarjetas(false);


        const respuestas =
            Array.isArray(pregunta.respuestas)
                ? pregunta.respuestas
                : [];


        respuestas.forEach(
            function (respuesta, indice) {

                const tarjeta =
                    tarjetas[indice];


                if (!tarjeta) {
                    return;
                }


                tarjeta.classList.add(
                    "entrada-pendiente"
                );


                const etiqueta =
                    document.createElement("label");

                etiqueta.className =
                    "opcion-respuesta";


                const checkbox =
                    document.createElement("input");

                checkbox.type =
                    "checkbox";

                checkbox.name =
                    "respuestas[]";

                checkbox.value =
                    respuesta.personalidad || "";

                checkbox.className =
                    "checkbox-respuesta";


                const numero =
                    document.createElement("span");

                numero.className =
                    "numero-respuesta";

                numero.textContent =
                    String(indice + 1);


                const contenido =
                    document.createElement("span");

                contenido.className =
                    "contenido-respuesta";


                const texto =
                    document.createElement("span");

                texto.className =
                    "texto-respuesta";

                texto.textContent =
                    respuesta.texto || "";


                contenido.appendChild(
                    texto
                );


                etiqueta.appendChild(
                    checkbox
                );

                etiqueta.appendChild(
                    numero
                );

                etiqueta.appendChild(
                    contenido
                );


                tarjeta.appendChild(
                    etiqueta
                );


                checkbox.addEventListener(
                    "change",
                    function () {

                        sonidoSeleccion(
                            checkbox.checked
                        );

                        actualizarSeleccion();

                    }
                );

            }
        );


        actualizarSeleccion();


        /* Categoría */

        requestAnimationFrame(function () {

            setTimeout(function () {

                mostrarElemento(
                    nombreRubro
                );

            }, 120);


            /* Pregunta */

            setTimeout(function () {

                mostrarElemento(
                    textoPregunta
                );

            }, 340);


            /* Respuestas en cascada */

            tarjetas.forEach(
                function (tarjeta, indice) {

                    setTimeout(function () {

                        mostrarElemento(
                            tarjeta
                        );

                    }, 570 + (indice * 115));

                }
            );

        });

    }


    /* =================================================
       PREPARAR ANIMACIONES
    ================================================= */

    function prepararAnimacionesEntrada() {

        prepararElemento(
            nombreRubro
        );

        prepararElemento(
            textoPregunta
        );


        tarjetas.forEach(
            function (tarjeta) {

                prepararElemento(
                    tarjeta
                );

            }
        );

    }


    function prepararElemento(elemento) {

        if (!elemento) {
            return;
        }


        elemento.classList.remove(
            "entrada-visible"
        );


        elemento.classList.add(
            "entrada-pendiente"
        );

    }


    function mostrarElemento(elemento) {

        if (!elemento) {
            return;
        }


        elemento.classList.remove(
            "entrada-pendiente"
        );


        elemento.classList.add(
            "entrada-visible"
        );

    }


    /* =================================================
       SELECCIÓN DE EXACTAMENTE DOS RESPUESTAS
    ================================================= */

    function actualizarSeleccion() {

        const checkboxes =
            Array.from(
                document.querySelectorAll(
                    ".checkbox-respuesta"
                )
            );


        const seleccionadas =
            checkboxes.filter(
                function (checkbox) {

                    return checkbox.checked;

                }
            );


        checkboxes.forEach(function (checkbox) {

            const tarjeta =
                checkbox.closest(
                    ".tarjeta-respuesta"
                );


            const bloquear =
                seleccionadas.length >= 2 &&
                !checkbox.checked;


            checkbox.disabled =
                bloquear;


            if (tarjeta) {

                tarjeta.classList.toggle(
                    "seleccionada",
                    checkbox.checked
                );


                tarjeta.classList.toggle(
                    "bloqueada",
                    bloquear
                );

            }

        });


        if (botonContinuar) {

            botonContinuar.disabled =
                seleccionadas.length !== 2;

        }


        if (avisoRespuestas) {

            if (seleccionadas.length === 0) {

                avisoRespuestas.textContent =
                    "";

            } else if (
                seleccionadas.length === 1
            ) {

                avisoRespuestas.textContent =
                    "Selecciona una respuesta más.";

            } else {

                avisoRespuestas.textContent =
                    "Has seleccionado dos respuestas.";

            }

        }

    }


    /* =================================================
       ENVIAR EL FORMULARIO
    ================================================= */

    if (formularioRespuestas) {

        formularioRespuestas.addEventListener(
            "submit",
            function (evento) {

                if (enviandoFormulario) {

                    return;

                }


                const seleccionadas =
                    document.querySelectorAll(
                        ".checkbox-respuesta:checked"
                    );


                if (seleccionadas.length !== 2) {

                    evento.preventDefault();


                    if (avisoRespuestas) {

                        avisoRespuestas.textContent =
                            "Debes seleccionar exactamente dos respuestas.";

                    }


                    return;
                }


                evento.preventDefault();

                enviandoFormulario = true;


                if (botonContinuar) {

                    botonContinuar.disabled = true;

                }


                sonidoContinuar();


                setTimeout(function () {

                    formularioRespuestas.submit();

                }, 220);

            }
        );

    }


    /* =================================================
       LIMPIAR PREGUNTA
    ================================================= */

    function limpiarPregunta() {

        if (nombreRubro) {

            nombreRubro.textContent =
                "";


            nombreRubro.classList.remove(
                "entrada-pendiente",
                "entrada-visible"
            );

        }


        if (textoPregunta) {

            textoPregunta.textContent =
                "";


            textoPregunta.classList.remove(
                "entrada-pendiente",
                "entrada-visible"
            );

        }


        if (preguntaId) {

            preguntaId.value =
                "";

        }


        if (categoriaFormulario) {

            categoriaFormulario.value =
                "";

        }


        if (avisoRespuestas) {

            avisoRespuestas.textContent =
                "";

        }


        if (botonContinuar) {

            botonContinuar.disabled =
                true;

        }


        mostrarError("");

        limpiarTarjetas(true);

    }


    function limpiarTarjetas(
        quitarAnimaciones = true
    ) {

        tarjetas.forEach(function (tarjeta) {

            if (!tarjeta) {
                return;
            }


            tarjeta.innerHTML =
                "";


            tarjeta.classList.remove(
                "seleccionada",
                "bloqueada"
            );


            if (quitarAnimaciones) {

                tarjeta.classList.remove(
                    "entrada-pendiente",
                    "entrada-visible"
                );

            }

        });

    }


    /* =================================================
       MOSTRAR ERROR
    ================================================= */

    function mostrarError(mensaje) {

        if (errorPregunta) {

            errorPregunta.textContent =
                mensaje;

        }

    }


    /* =================================================
       ESPERA
    ================================================= */

    function esperar(milisegundos) {

        return new Promise(function (resolver) {

            setTimeout(
                resolver,
                milisegundos
            );

        });

    }

});