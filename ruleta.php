<?php

declare(strict_types=1);

session_start();

if (
    !isset($_SESSION['modalidad_participacion']) ||
    !in_array(
        $_SESSION['modalidad_participacion'],
        ['anonima', 'identificada'],
        true
    )
) {

    header('Location: acceso-juego.php');
    exit;

}

/* =====================================================
   TURNO ACTUAL
===================================================== */

if (!isset($_SESSION['turno'])) {
    $_SESSION['turno'] = 1;
}

$turnoActual = max(1, (int) $_SESSION['turno']);
$totalTurnos = 22;

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Ruleta | Juego de la Homeopatía</title>

    <link
        rel="stylesheet"
        href="css/ruleta.css?v=1300"
    >

    <script
        src="js/ruleta.js?v=1400"
        defer
    ></script>

</head>

<body>

<main class="pagina-ruleta">

    <!-- =================================================
         FONDO
    ================================================== -->

    <img
        class="fondo-ruleta"
        src="assets/imagenes/ruleta/fondo-ruleta-nuevo.png?v=1000"
        alt=""
        draggable="false"
    >


    <!-- =================================================
         LETRERO SUPERIOR
    ================================================== -->

    <img
        class="letrero-turno"
        src="assets/imagenes/ruleta/letrero-turno.png?v=1000"
        alt="Turno actual. La rueda ha elegido tu categoría"
        draggable="false"
    >


    <!-- =================================================
         BOTÓN INSTRUCCIONES
    ================================================== -->

    <a
        class="enlace-instrucciones"
        href="instrucciones.php"
        aria-label="Abrir las instrucciones"
    >

        <img
            src="assets/imagenes/ruleta/boton-instrucciones.png?v=1000"
            alt="Instrucciones"
            draggable="false"
        >

    </a>


    <!-- =================================================
         RULETA
    ================================================== -->

    <section
        class="zona-ruleta"
        aria-label="Ruleta de categorías"
    >

        <div class="contenedor-ruleta">

            <img
                id="imagenRuleta"
                class="imagen-ruleta"
                src="assets/imagenes/ruleta/ruleta-mente.png?v=1000"
                alt="Ruleta de categorías"
                draggable="false"
            >

            <button
                id="botonTirar"
                class="boton-tirar"
                type="button"
                aria-label="Tirar de la ruleta"
            ></button>

        </div>

    </section>


    <!-- =================================================
         PANEL PRINCIPAL CREADO CON CSS
    ================================================== -->

    <section
        id="panelJuego"
        class="panel-juego"
        aria-live="polite"
    >

        <!-- Banda de la categoría -->

        <div class="banda-categoria">

            <span
                id="nombreRubro"
                class="nombre-rubro"
            ></span>

        </div>


        <!-- Caja de la pregunta -->

        <div class="bloque-pregunta">

            <div class="titulo-pregunta">

                <span></span>

                <strong>PREGUNTA</strong>

                <span></span>

            </div>


            <div class="zona-pregunta">

                <p
                    id="textoPregunta"
                    class="texto-pregunta"
                ></p>

            </div>


            <div class="adorno-pregunta">

                <span></span>

                <b>❧</b>

                <span></span>

            </div>

        </div>


        <!-- Formulario de respuestas -->

        <form
            id="formularioRespuestas"
            class="formulario-respuestas"
            action="php/guardarRespuestas.php"
            method="POST"
        >

            <input
                id="preguntaId"
                type="hidden"
                name="pregunta_id"
                value=""
            >

            <input
                id="categoriaElegidaFormulario"
                type="hidden"
                name="categoria"
                value=""
            >


            <div class="rejilla-respuestas">

                <div
                    id="respuesta1"
                    class="tarjeta-respuesta"
                ></div>

                <div
                    id="respuesta2"
                    class="tarjeta-respuesta"
                ></div>

                <div
                    id="respuesta3"
                    class="tarjeta-respuesta"
                ></div>

                <div
                    id="respuesta4"
                    class="tarjeta-respuesta"
                ></div>

                <div
                    id="respuesta5"
                    class="tarjeta-respuesta"
                ></div>

            </div>


            <button
                id="botonContinuar"
                class="boton-continuar"
                type="submit"
                disabled
            >
                CONTINUAR
            </button>

        </form>

    </section>


    <!-- =================================================
         CUADRO DEL TURNO CREADO CON CSS
    ================================================== -->

    <aside class="cuadro-turno">

        <span class="titulo-turno">
            TURNO
        </span>

        <span
            id="numeroTurno"
            class="numero-turno"
        >
            <?= str_pad(
                (string) $turnoActual,
                2,
                '0',
                STR_PAD_LEFT
            ) ?>

            /

            <?= $totalTurnos ?>
        </span>

        <div class="adorno-turno">

            <span></span>

            <b>❧</b>

            <span></span>

        </div>

    </aside>


    <!-- =================================================
         INSTRUCCIÓN INFERIOR CREADA CON CSS
    ================================================== -->

    <aside class="instruccion-respuestas">

        <div class="icono-instruccion">
            ❧
        </div>

        <div class="texto-instruccion">

            <strong>
                Selecciona exactamente 2 respuestas
            </strong>

            <span>
                Elige las dos opciones que mejor te representen hoy.
            </span>

        </div>

    </aside>


    <!-- =================================================
         MENSAJE DURANTE LA RULETA
    ================================================== -->

    <div
        id="mensajeGirando"
        class="mensaje-girando"
        aria-live="polite"
    >
        Eligiendo categoría...
    </div>


    <!-- =================================================
         AVISO DE RESPUESTAS
    ================================================== -->

    <p
        id="avisoRespuestas"
        class="aviso-respuestas"
        aria-live="polite"
    ></p>


    <!-- =================================================
         MENSAJE DE ERROR
    ================================================== -->

    <p
        id="errorPregunta"
        class="error-pregunta"
        aria-live="assertive"
    ></p>

</main>

</body>

</html>