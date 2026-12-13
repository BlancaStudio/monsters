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
        Aviso Legal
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
                Aviso Legal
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
                    1. Titularidad
                </h2>

                <p>
                    La titularidad de esta aplicación corresponde
                    a:
                </p>

                <p class="aviso-pendiente">

                    <strong>Titular:</strong>
                    [NOMBRE COMPLETO DE AÍDA]

                    <br>

                    <strong>NIF:</strong>
                    [NIF O CIF]

                    <br>

                    <strong>Domicilio profesional:</strong>
                    [DIRECCIÓN PROFESIONAL]

                    <br>

                    <strong>Correo electrónico:</strong>
                    [CORREO DE CONTACTO]

                </p>

            </section>


            <section>

                <h2>
                    2. Objeto
                </h2>

                <p>
                    Esta aplicación ofrece un cuestionario
                    interactivo relacionado con diferentes
                    categorías y perfiles de personalidad
                    empleados dentro del proyecto.
                </p>

                <p>
                    Su finalidad es informativa, educativa o de
                    apoyo a la actividad profesional de la
                    persona titular.
                </p>

            </section>


            <section>

                <h2>
                    3. Naturaleza del resultado
                </h2>

                <p>
                    El resultado generado se obtiene
                    automáticamente a partir de las respuestas
                    seleccionadas durante el cuestionario.
                </p>

                <p>
                    El resultado no debe interpretarse por sí
                    solo como diagnóstico médico, psicológico ni
                    como sustituto de una valoración realizada por
                    un profesional sanitario cualificado.
                </p>

            </section>


            <section>

                <h2>
                    4. Responsabilidad
                </h2>

                <p>
                    La persona titular procurará mantener la
                    aplicación disponible y actualizada, pero no
                    puede garantizar la ausencia absoluta de
                    errores, interrupciones o incidencias
                    técnicas.
                </p>

                <p>
                    La persona usuaria es responsable del uso que
                    realice de la información y de los resultados
                    mostrados por la aplicación.
                </p>

            </section>


            <section>

                <h2>
                    5. Propiedad intelectual
                </h2>

                <p>
                    Los textos, diseños, imágenes, elementos
                    gráficos, código y demás contenidos propios
                    de la aplicación están protegidos por la
                    normativa sobre propiedad intelectual e
                    industrial.
                </p>

                <p>
                    No se permite su reproducción, distribución,
                    modificación o explotación sin autorización,
                    salvo en los casos permitidos legalmente.
                </p>

            </section>


            <section>

                <h2>
                    6. Enlaces externos
                </h2>

                <p>
                    La aplicación puede incluir enlaces a páginas
                    externas. La persona titular no se
                    responsabiliza del contenido, disponibilidad
                    o políticas de dichas páginas.
                </p>

            </section>


            <section>

                <h2>
                    7. Legislación aplicable
                </h2>

                <p>
                    Este aviso legal se regirá por la legislación
                    española, sin perjuicio de los derechos que
                    correspondan a las personas consumidoras y
                    usuarias.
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
                href="condiciones-uso.php"
            >
                CONDICIONES DE USO
            </a>

        </nav>

    </article>

</main>

</body>

</html>