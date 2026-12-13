<?php

declare(strict_types=1);

$fechaActualizacion = '29 de julio de 2026';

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
        Condiciones de Uso
    </title>

    <link
        rel="stylesheet"
        href="css/legal.css?v=2"
    >

</head>

<body>

<main class="pagina-legal">

    <article class="contenedor-legal">

        <header class="cabecera-legal">

            <p class="etiqueta-legal">
                INFORMACIÓN LEGAL
            </p>

            <h1>
                Condiciones de Uso
            </h1>

            <div
                class="separador-legal"
                aria-hidden="true"
            >

                <span></span>

                <b>❧</b>

                <span></span>

            </div>

            <p class="fecha-actualizacion">

                Última actualización:

                <?= htmlspecialchars(
                    $fechaActualizacion,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </p>

        </header>


        <div class="contenido-legal">

            <section>

                <h2>
                    1. Aceptación
                </h2>

                <p>
                    El acceso y utilización de esta aplicación
                    implica la aceptación de estas condiciones de
                    uso.
                </p>

                <p>
                    Cuando se utilice la modalidad identificada,
                    también será necesario aceptar expresamente la
                    Política de Privacidad.
                </p>

            </section>


            <section>

                <h2>
                    2. Requisito de edad
                </h2>

                <p>
                    La participación identificada está destinada
                    exclusivamente a personas mayores de 18 años.
                </p>

                <p>
                    La persona usuaria se compromete a facilitar
                    una fecha de nacimiento verdadera.
                </p>

            </section>


            <section>

                <h2>
                    3. Uso correcto
                </h2>

                <p>
                    La persona usuaria se compromete a utilizar la
                    aplicación de forma lícita, responsable y
                    conforme a su finalidad.
                </p>

                <p>
                    No está permitido:
                </p>

                <ul>

                    <li>
                        Introducir datos falsos de otra persona.
                    </li>

                    <li>
                        Intentar acceder a áreas restringidas o a
                        información de otras personas usuarias.
                    </li>

                    <li>
                        Alterar el funcionamiento, el código o la
                        base de datos de la aplicación.
                    </li>

                    <li>
                        Utilizar la aplicación para causar daños,
                        realizar fraudes o vulnerar derechos de
                        terceros.
                    </li>

                </ul>

            </section>


            <section>

                <h2>
                    4. Funcionamiento del cuestionario
                </h2>

                <p>
                    La persona participante deberá seleccionar las
                    respuestas conforme a las instrucciones
                    mostradas durante el juego.
                </p>

                <p>
                    El resultado se calculará automáticamente
                    según la puntuación asociada a las respuestas.
                </p>

            </section>


            <section>

                <h2>
                    5. Limitaciones del resultado
                </h2>

                <p>
                    El resultado tiene carácter orientativo y debe
                    interpretarse dentro del contexto y finalidad
                    del proyecto.
                </p>

                <p>
                    No sustituye un diagnóstico, tratamiento ni
                    valoración individual realizada por un
                    profesional sanitario.
                </p>

            </section>


            <section>

                <h2>
                    6. Disponibilidad
                </h2>

                <p>
                    La aplicación puede suspenderse temporalmente
                    por mantenimiento, actualización, fallos
                    técnicos o causas ajenas a la persona titular.
                </p>

                <p>
                    No se garantiza que el servicio esté
                    disponible de forma permanente o sin errores.
                </p>

            </section>


            <section>

                <h2>
                    7. Modificaciones
                </h2>

                <p>
                    La persona titular puede modificar estas
                    condiciones o las funcionalidades de la
                    aplicación cuando resulte necesario.
                </p>

                <p>
                    La versión vigente será la publicada en esta
                    página.
                </p>

            </section>

        </div>


        <nav
            class="navegacion-legal"
            aria-label="Navegación legal"
        >

            <a
                class="boton-legal"
                href="politica-privacidad.php"
            >
                VOLVER
            </a>

            <a
                class="boton-legal"
                href="politica-privacidad.php"
            >
                PRIVACIDAD
            </a>

            <a
                class="boton-legal"
                href="politica-cookies.php"
            >
                COOKIES
            </a>

            <a
                class="boton-legal"
                href="aviso-legal.php"
            >
                AVISO LEGAL
            </a>

        </nav>

    </article>

</main>

</body>

</html>