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
        Política de Cookies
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

            <div style="display: flex; align-items: center; justify-content: center; gap: 18px; margin: 20px
            auto 28px;">

               <a href="comenzar.php" aria-label="Ir a comenzar a jugar">
                    <img 
                        src="assets/imagenes/inicio/logo-hojaazul.png"
                        alt=""
                        style="width: 70px; height: auto; display: block;"
                    >
                </a>

            <h1 style="margin: 0;">Política de Cookies</h1>

            </div>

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
                    1. ¿Qué son las cookies?
                </h2>

                <p>
                    Las cookies son pequeños archivos que pueden
                    almacenarse en el dispositivo de la persona
                    usuaria al acceder a una página web.
                </p>

                <p>
                    Permiten recordar determinada información
                    sobre la navegación, las preferencias o el
                    funcionamiento de una sesión.
                </p>

            </section>


            <section>

                <h2>
                    2. Cookies utilizadas
                </h2>

                <p>
                    Esta aplicación puede utilizar cookies
                    técnicas o mecanismos equivalentes necesarios
                    para mantener la sesión y permitir el
                    funcionamiento del cuestionario.
                </p>

                <p>
                    Estas cookies pueden utilizarse, por ejemplo,
                    para conservar temporalmente:
                </p>

                <ul>

                    <li>
                        La modalidad de participación escogida.
                    </li>

                    <li>
                        El turno actual del cuestionario.
                    </li>

                    <li>
                        Las respuestas seleccionadas.
                    </li>

                    <li>
                        La puntuación acumulada.
                    </li>

                    <li>
                        El resultado final de la partida.
                    </li>

                </ul>

            </section>


            <section>

                <h2>
                    3. Cookies no utilizadas inicialmente
                </h2>

                <p>
                    Salvo que se indique lo contrario, la
                    aplicación no utiliza cookies publicitarias,
                    de seguimiento comercial ni de elaboración
                    de perfiles.
                </p>

                <p>
                    Si en el futuro se incorporasen herramientas
                    de analítica, publicidad o servicios externos
                    que utilicen cookies no necesarias, se
                    informará a la persona usuaria y se solicitará
                    su consentimiento cuando resulte obligatorio.
                </p>

            </section>


            <section>

                <h2>
                    4. Duración
                </h2>

                <p>
                    Las cookies o datos técnicos de sesión podrán
                    mantenerse únicamente durante la navegación o
                    durante el tiempo necesario para completar la
                    partida.
                </p>

                <p>
                    Su duración concreta dependerá de la
                    configuración técnica del servidor y del
                    navegador utilizado.
                </p>

            </section>


            <section>

                <h2>
                    5. Cómo eliminar o bloquear cookies
                </h2>

                <p>
                    La persona usuaria puede configurar su
                    navegador para bloquear, permitir o eliminar
                    las cookies.
                </p>

                <p>
                    El bloqueo de las cookies técnicas necesarias
                    puede impedir que el cuestionario conserve el
                    progreso o funcione correctamente.
                </p>

            </section>


            <section>

                <h2>
                    6. Actualizaciones
                </h2>

                <p>
                    Esta política podrá modificarse cuando cambien
                    las cookies utilizadas o las funcionalidades
                    de la aplicación.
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
                href="aviso-legal.php"
            >
                AVISO LEGAL
            </a>

            <a
                class="boton-legal"
                href="condiciones-uso.php"
            >
                CONDICIONES DE USO
            </a>

        </nav>

    </article>

</main>

</body>

</html>