<?php

declare(strict_types=1);

session_start();


/* =====================================================
   SI YA ACEPTÓ, PUEDE CONTINUAR
===================================================== */

$aceptacionRealizada =
    isset($_SESSION['consentimiento_inicial']) &&
    $_SESSION['consentimiento_inicial'] === true;


/* =====================================================
   RECUPERAR MENSAJE DE ERROR
===================================================== */

$errorConsentimiento =
    isset($_SESSION['error_consentimiento'])
        ? (string) $_SESSION['error_consentimiento']
        : '';

unset($_SESSION['error_consentimiento']);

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
        Información antes de comenzar
    </title>

    <link
        rel="stylesheet"
        href="css/consentimiento.css?v=1"
    >

</head>

<body>

<main class="pagina-consentimiento">

    <a
        class="boton-volver"
        href="comenzar.php"
    >
        ← VOLVER
    </a>


    <section class="tarjeta-consentimiento">

        <header class="cabecera-consentimiento">

            <p class="etiqueta-superior">
                ANTES DE COMENZAR
            </p>

            <h1>
                Información para participar
            </h1>

            <div class="separador">

                <span></span>

                <b>❧</b>

                <span></span>

            </div>

            <p class="introduccion">
                Este cuestionario forma parte de un proyecto
                de intervención sociosanitaria.
            </p>

        </header>


        <?php if ($errorConsentimiento !== ''): ?>

            <p
                class="mensaje-error"
                role="alert"
            >

                <?= htmlspecialchars(
                    $errorConsentimiento,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </p>

        <?php endif; ?>


        <div class="bloque-informacion">

            <article class="punto-informativo">

                <span class="icono-punto">
                    18+
                </span>

                <div>

                    <h2>
                        Participación para mayores de edad
                    </h2>

                    <p>
                        El cuestionario está dirigido
                        exclusivamente a personas que hayan
                        cumplido 18 años.
                    </p>

                </div>

            </article>


            <article class="punto-informativo">

                <span class="icono-punto">
                    ◇
                </span>

                <div>

                    <h2>
                        Dos modalidades de participación
                    </h2>

                    <p>
                        Puedes participar de forma anónima o
                        identificada. Antes de empezar podrás
                        elegir la opción que prefieras.
                    </p>

                </div>

            </article>


            <article class="punto-informativo">

                <span class="icono-punto">
                    ✦
                </span>

                <div>

                    <h2>
                        Resultado orientativo
                    </h2>

                    <p>
                        El resultado se calcula automáticamente
                        a partir de las respuestas seleccionadas
                        y tiene carácter orientativo.
                    </p>

                    <p>
                        No constituye por sí mismo un diagnóstico
                        médico, psicológico o sanitario, ni
                        sustituye una valoración profesional.
                    </p>

                </div>

            </article>


            <article class="punto-informativo">

                <span class="icono-punto">
                    ♢
                </span>

                <div>

                    <h2>
                        Tratamiento de datos
                    </h2>

                    <p>
                        La modalidad anónima no solicita datos
                        personales identificativos.
                    </p>

                    <p>
                        En la modalidad identificada se solicitará
                        información personal para asociar las
                        respuestas y el resultado a la ficha de
                        la persona participante.
                    </p>

                    <p>
                        Antes de enviar esos datos será necesario
                        aceptar expresamente la Política de
                        Privacidad.
                    </p>

                </div>

            </article>

        </div>


        <section class="documentos-legales">

            <h2>
                Documentación legal
            </h2>

            <p>
                Puedes consultar los documentos antes de
                continuar:
            </p>

            <div class="enlaces-legales">

    <a href="politica-privacidad.php">
        Política de Privacidad
    </a>

    <a href="politica-cookies.php">
        Política de Cookies
    </a>

    <a href="aviso-legal.php">
        Aviso Legal
    </a>

    <a href="condiciones-uso.php">
        Condiciones de Uso
    </a>

</div>

        </section>


        <form
            class="formulario-consentimiento"
            method="POST"
            action="php/guardarConsentimiento.php"
        >

            <label class="aceptacion-consentimiento">

                <input
                    type="checkbox"
                    name="acepta_informacion"
                    value="1"
                    required
                    <?= $aceptacionRealizada
                        ? 'checked'
                        : ''
                    ?>
                >

                <span class="casilla-personalizada"></span>

                <span class="texto-aceptacion">

                    Declaro que soy mayor de 18 años y que
                    he leído y comprendido la información
                    esencial sobre la participación, las
                    modalidades disponibles y el carácter
                    orientativo del resultado.

                </span>

            </label>


            <div class="acciones-consentimiento">

                <button
                    class="boton-continuar"
                    type="submit"
                >
                    CONTINUAR
                </button>

            </div>

        </form>

    </section>

</main>

</body>

</html>