<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sobre la homeopatía</title>

    <link
        rel="stylesheet"
        href="css/sobre.css?v=10"
    >

</head>

<body>

<main class="pantalla-sobre">

    <!-- =====================================================
         FONDO
    ====================================================== -->

    <img
        class="fondo-sobre"
        src="assets/imagenes/instrucciones/fondo-inicio-instrucciones.png"
        alt=""
    >


    <!-- =====================================================
         LOGO
    ====================================================== -->

    <img
        class="logo-sobre"
        src="assets/imagenes/instrucciones/logo-instrucciones.png"
        alt="Essentia"
    >


    <!-- =====================================================
         BOTÓN MENÚ PRINCIPAL
    ====================================================== -->

    <a
        href="index.php"
        class="boton-menu"
        aria-label="Volver al menú principal"
    >

        <img
            src="assets/imagenes/instrucciones/boton-menu-principal.png"
            alt="Menú principal"
        >

    </a>


    <!-- =====================================================
         TÍTULO
    ====================================================== -->

    <header class="cabecera-sobre">

        <span class="ornamento-titulo">
            ❧
        </span>

        <h1>
            Sobre la homeopatía
        </h1>

        <div class="linea-titulo">

            <span></span>

            <b>✦</b>

            <span></span>

        </div>

        <p>
            Una introducción sencilla a sus ideas principales.
        </p>

    </header>


    <!-- =====================================================
         PANEL PRINCIPAL
    ====================================================== -->

    <section class="panel-informacion">

        <div class="marco-interior"></div>


        <!-- QUÉ ES -->

        <article class="bloque bloque-destacado">

            <div class="icono-bloque">
                ❦
            </div>

            <div class="contenido-bloque">

                <span class="etiqueta-bloque">
                    CONCEPTO GENERAL
                </span>

                <h2>
                    ¿Qué es la homeopatía?
                </h2>

                <p>
                    La homeopatía es un sistema terapéutico desarrollado
                    por Samuel Hahnemann a finales del siglo XVIII.
                    Su enfoque presta atención a la forma particular
                    en la que cada persona experimenta sus síntomas.
                </p>

            </div>

        </article>


        <!-- PRINCIPIOS -->

        <div class="rejilla-principios">

            <article class="tarjeta-principio">

                <span class="numero-principio">
                    01
                </span>

                <div class="simbolo-principio">
                    ≈
                </div>

                <div>

                    <h3>
                        Similitud
                    </h3>

                    <p>
                        Es uno de los principios propios del enfoque
                        homeopático para la elección de sus preparados.
                    </p>

                </div>

            </article>


            <article class="tarjeta-principio">

                <span class="numero-principio">
                    02
                </span>

                <div class="simbolo-principio">
                    ◉
                </div>

                <div>

                    <h3>
                        Individualización
                    </h3>

                    <p>
                        Se tienen en cuenta las características particulares
                        de cada persona y no solamente un síntoma aislado.
                    </p>

                </div>

            </article>


            <article class="tarjeta-principio">

                <span class="numero-principio">
                    03
                </span>

                <div class="simbolo-principio">
                    ✧
                </div>

                <div>

                    <h3>
                        Dilución
                    </h3>

                    <p>
                        Los preparados homeopáticos se elaboran mediante
                        procesos sucesivos de dilución.
                    </p>

                </div>

            </article>


            <article class="tarjeta-principio">

                <span class="numero-principio">
                    04
                </span>

                <div class="simbolo-principio">
                    ❧
                </div>

                <div>

                    <h3>
                        Dinamización
                    </h3>

                    <p>
                        Las diluciones se acompañan de un procedimiento
                        de agitación propio de esta disciplina.
                    </p>

                </div>

            </article>

        </div>


        <!-- FRASE INFERIOR -->

        <div class="frase-final">

            <span>
                “
            </span>

            <p>
                Cada persona puede experimentar una misma situación
                de una manera diferente.
            </p>

        </div>

    </section>


    <!-- =====================================================
         BOTÓN CONTINUAR
    ====================================================== -->

    <a
        href="consentimiento.php"
        class="boton-continuar"
    >
        <span class="texto-boton">
            CONTINUAR
        </span>

        <span class="flecha-boton">
            →
        </span>
    </a>

</main>

</body>

</html>