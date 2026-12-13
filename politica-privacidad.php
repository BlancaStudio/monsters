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
        Política de Privacidad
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


            <h1>
                OCA OCKHAM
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

        <h2 style="text-align: left; font-family: Georgia, 'Times New Roman', serif; font-size: 1.8rem; font-weight: 700; letter-spacing: normal;">
            Política de Privacidad
        </h2>

        <div class="contenido-legal">

            <section>

                <h2>
                    1. Responsable del tratamiento
                </h2>

                <p>
                    La persona responsable del tratamiento de
                    los datos personales recogidos mediante esta
                    aplicación es:
                </p>

                <p class="aviso-pendiente">

                    <strong>Responsable:</strong>
                    [NOMBRE Y APELLIDOS]

                    <br>

                    <strong>NIF:</strong>
                    [NIF O CIF]

                    <br>

                    <strong>Domicilio profesional:</strong>
                    [DIRECCIÓN]

                    <br>

                    <strong>Correo electrónico:</strong>
                    [CORREO DE CONTACTO]

                </p>

            </section>


            <section>

                <h2>
                    2. Datos que pueden recogerse
                </h2>

                <p>
                    Cuando la persona selecciona la modalidad
                    identificada, la aplicación puede recoger:
                </p>

                <ul>

                    <li>
                        Nombre y apellidos.
                    </li>

                    <li>
                        DNI o NIE, cuando se facilite.
                    </li>

                    <li>
                        Fecha de nacimiento.
                    </li>

                    <li>
                        Correo electrónico, cuando se facilite.
                    </li>

                    <li>
                        Teléfono, cuando se facilite.
                    </li>

                    <li>
                        Respuestas proporcionadas durante el
                        cuestionario.
                    </li>

                    <li>
                        Resultado o personalidad predominante
                        obtenida.
                    </li>

                </ul>

                <p>
                    En la modalidad anónima no se solicitarán
                    datos identificativos directamente a la
                    persona participante.
                </p>

            </section>


            <section>

                <h2>
                    3. Finalidad del tratamiento
                </h2>

                <p>
                    Los datos se tratarán para gestionar la
                    participación en el cuestionario, calcular
                    el resultado y, en la modalidad identificada,
                    asociar las respuestas y el resultado a la
                    ficha de la persona participante.
                </p>

                <p>
                    Los datos no se utilizarán para finalidades
                    diferentes sin informar previamente y, cuando
                    corresponda, solicitar una nueva autorización.
                </p>

            </section>


            <section>

                <h2>
                    4. Base jurídica
                </h2>

                <p>
                    La base jurídica del tratamiento es el
                    consentimiento de la persona interesada,
                    otorgado al marcar la casilla de aceptación
                    antes de continuar al cuestionario.
                </p>

                <p>
                    La participación identificada está limitada
                    a personas mayores de 18 años.
                </p>

            </section>


            <section>

                <h2>
                    5. Conservación de los datos
                </h2>

                <p>
                    Los datos se conservarán durante el tiempo
                    necesario para cumplir la finalidad para la
                    que fueron recogidos y, posteriormente,
                    durante los plazos legales que puedan resultar
                    aplicables.
                </p>

            </section>


            <section>

                <h2>
                    6. Destinatarios
                </h2>

                <p>
                    Los datos no se comunicarán a terceros salvo
                    obligación legal o cuando sea necesario para
                    prestar un servicio relacionado con el
                    funcionamiento de la aplicación, mediante las
                    garantías correspondientes.
                </p>

            </section>


            <section>

                <h2>
                    7. Derechos de las personas interesadas
                </h2>

                <p>
                    La persona interesada puede solicitar el
                    acceso, rectificación, supresión, limitación
                    u oposición al tratamiento de sus datos, así
                    como retirar su consentimiento cuando proceda.
                </p>

                <p>
                    Para ejercer estos derechos puede contactar
                    con la persona responsable mediante el correo
                    electrónico indicado en el apartado primero,
                    acreditando su identidad.
                </p>

                <p>
                    También puede presentar una reclamación ante
                    la Agencia Española de Protección de Datos
                    cuando considere que el tratamiento no respeta
                    la normativa aplicable.
                </p>

            </section>


            <section>

                <h2>
                    8. Seguridad
                </h2>

                <p>
                    Se aplicarán medidas técnicas y organizativas
                    razonables para proteger los datos personales
                    frente a pérdida, alteración, acceso no
                    autorizado o divulgación indebida.
                </p>

            </section>


            <section>

                <h2>
                    9. Cambios en esta política
                </h2>

                <p>
                    Esta política podrá actualizarse para
                    adaptarse a cambios legales, técnicos o
                    funcionales. La versión vigente será la que
                    aparezca publicada en esta página.
                </p>

            </section>

        </div>


        <nav
            class="navegacion-legal"
            aria-label="Navegación legal"
        >

        <div class="boton-comenzar-contenedor">
            <a
                class="boton-legal boton-comenzar"
                href="comenzar.php"
            >
                COMENZAR A JUGAR
            </a>
        </div>

            <a
                class="boton-legal"
                href="politica-cookies.php"
            >
                POLÍTICA DE COOKIES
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