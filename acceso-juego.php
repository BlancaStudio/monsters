<?php

declare(strict_types=1);


/* =====================================================
   COMPROBAR CONSENTIMIENTO PREVIO
===================================================== */

require_once __DIR__ . '/php/comprobarConsentimiento.php';


/* =====================================================
   RECUPERAR ERROR DE ACCESO
===================================================== */

/*
 * Si llega desde una partida anterior, no borramos todavía
 * la sesión completa. El archivo iniciarParticipacion.php
 * será el encargado de iniciar correctamente la modalidad.
 */

$errorAcceso =
    isset($_SESSION['error_acceso'])
        ? (string) $_SESSION['error_acceso']
        : '';

unset($_SESSION['error_acceso']);

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Modalidad de participación | Juego de la Homeopatía
    </title>

    <link
        rel="stylesheet"
        href="css/acceso-juego.css?v=3"
    >

</head>

<body>

<main class="pagina-acceso">

    <div
        class="halo halo-izquierdo"
        aria-hidden="true"
    ></div>

    <div
        class="halo halo-derecho"
        aria-hidden="true"
    ></div>


    <a
        class="boton-volver"
        href="consentimiento.php"
    >
        ← VOLVER
    </a>


    <section class="tarjeta-acceso">

        <header class="cabecera-acceso">

            <p class="etiqueta-superior">
                MODALIDAD DE PARTICIPACIÓN
            </p>

            <h1>
                ¿Cómo quieres realizar el cuestionario?
            </h1>

            <div
                class="separador"
                aria-hidden="true"
            >

                <span></span>

                <b>❧</b>

                <span></span>

            </div>

            <p class="introduccion">
                Puedes participar de forma anónima o
                identificarte voluntariamente como paciente.
            </p>

        </header>


        <?php if ($errorAcceso !== ''): ?>

            <p
                class="mensaje-error"
                role="alert"
            >

                <?= htmlspecialchars(
                    $errorAcceso,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </p>

        <?php endif; ?>


        <section class="informacion-previa">

            <h2>
                Elige la opción que prefieras
            </h2>

            <div class="rejilla-informacion">

                <article>

                    <div
                        class="icono-informacion"
                        aria-hidden="true"
                    >
                        ◌
                    </div>

                    <h3>
                        Participación anónima
                    </h3>

                    <p>
                        No se solicitarán tu nombre, apellidos,
                        documento de identidad, correo electrónico
                        ni teléfono.
                    </p>

                    <p>
                        Tus respuestas y el resultado quedarán
                        asociados únicamente a un código aleatorio
                        que no permite identificarte directamente.
                    </p>

                </article>


                <article>

                    <div
                        class="icono-informacion"
                        aria-hidden="true"
                    >
                        ♙
                    </div>

                    <h3>
                        Paciente identificado
                    </h3>

                    <p>
                        Podrás facilitar tus datos para que las
                        respuestas y el resultado queden asociados
                        a tu ficha.
                    </p>

                    <p>
                        Antes de comenzar se mostrará el formulario
                        de identificación y será necesario aceptar
                        la Política de Privacidad.
                    </p>

                </article>

            </div>

        </section>


        <form
            class="formulario-modalidad"
            method="POST"
            action="php/iniciarParticipacion.php"
        >

            <input
                type="hidden"
                name="consentimiento_inicial"
                value="1"
            >


            <p class="nota-aceptacion">

                Ya has confirmado que eres mayor de 18 años y
                que has comprendido la información previa.

                La modalidad identificada solicitará información
                adicional antes de comenzar, mientras que la
                modalidad anónima no solicitará datos personales
                identificativos.

            </p>


            <div class="opciones-modalidad">

                <button
                    class="boton-modalidad boton-anonimo"
                    type="submit"
                    name="modalidad"
                    value="anonima"
                >

                    <span class="titulo-boton">
                        CONTINUAR DE FORMA ANÓNIMA
                    </span>

                    <span class="descripcion-boton">
                        Jugar sin facilitar datos personales
                    </span>

                </button>


                <button
                    class="boton-modalidad boton-identificado"
                    type="submit"
                    name="modalidad"
                    value="identificada"
                >

                    <span class="titulo-boton">
                        IDENTIFICARME COMO PACIENTE
                    </span>

                    <span class="descripcion-boton">
                        Asociar las respuestas y el resultado
                        a una ficha
                    </span>

                </button>

            </div>

        </form>

    </section>

</main>

</body>

</html>