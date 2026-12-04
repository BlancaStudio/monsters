<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   CONTADORES
===================================================== */

$totalParticipantes =
    (int) $pdo
        ->query('SELECT COUNT(*) FROM participantes')
        ->fetchColumn();

$totalResultados =
    (int) $pdo
        ->query('SELECT COUNT(*) FROM resultados')
        ->fetchColumn();

$totalPreguntas =
    (int) $pdo
        ->query('SELECT COUNT(*) FROM preguntas')
        ->fetchColumn();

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
        Exportar datos | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
    >

    <link
        rel="stylesheet"
        href="../css/exportaciones-admin.css?v=1"
    >

</head>

<body>

<main class="panel-admin">

    <aside class="barra-lateral">

        <div class="marca-admin">

            <img
                src="../assets/imagenes/instrucciones/logo-instrucciones.png"
                alt="Juego de la Homeopatía"
            >

            <p>
                Panel privado
            </p>

        </div>


        <nav class="menu-admin">

            <a
                href="panel.php"
                class="enlace-admin"
            >
                Inicio
            </a>

            <a
                href="resultados.php"
                class="enlace-admin"
            >
                Resultados
            </a>

            <a
                href="participantes.php"
                class="enlace-admin"
            >
                Participantes
            </a>

            <a
                href="estadisticas.php"
                class="enlace-admin"
            >
                Estadísticas
            </a>

            <a
                href="preguntas.php"
                class="enlace-admin"
            >
                Preguntas
            </a>

            <a
                href="exportaciones.php"
                class="enlace-admin activo"
            >
                Exportar datos
            </a>

        </nav>


        <a
            href="cerrar-sesion.php"
            class="cerrar-sesion"
        >
            Cerrar sesión
        </a>

    </aside>


    <section class="contenido-admin">

        <header class="cabecera-admin">

            <div>

                <p class="texto-bienvenida">
                    Copias y análisis
                </p>

                <h1>
                    Exportar datos
                </h1>

                <p class="subtitulo-seccion-admin">
                    Descarga los datos del cuestionario para abrirlos
                    en Excel, analizarlos o conservar una copia.
                </p>

            </div>

        </header>


        <section class="resumen-exportaciones">

            <article>

                <span>
                    Participantes
                </span>

                <strong>
                    <?= $totalParticipantes ?>
                </strong>

            </article>


            <article>

                <span>
                    Resultados
                </span>

                <strong>
                    <?= $totalResultados ?>
                </strong>

            </article>


            <article>

                <span>
                    Preguntas
                </span>

                <strong>
                    <?= $totalPreguntas ?>
                </strong>

            </article>

        </section>


        <section class="rejilla-exportaciones">

            <article class="tarjeta-exportacion">

                <div class="icono-exportacion">
                    ↓
                </div>

                <div class="contenido-exportacion">

                    <span class="tipo-exportacion">
                        Datos de investigación
                    </span>

                    <h2>
                        Participantes y resultados
                    </h2>

                    <p>
                        Incluye los datos del participante, la fecha del
                        cuestionario, el perfil ganador y las puntuaciones
                        de los cinco perfiles.
                    </p>


                    <div class="detalle-exportacion">

                        <span>
                            <?= $totalResultados ?> resultados
                        </span>

                        <span>
                            Formato CSV
                        </span>

                    </div>


                    <a
                        href="exportar-resultados.php"
                        class="boton-exportar"
                    >
                        Descargar resultados
                    </a>

                </div>

            </article>


            <article class="tarjeta-exportacion">

                <div class="icono-exportacion">
                    ↓
                </div>

                <div class="contenido-exportacion">

                    <span class="tipo-exportacion">
                        Copia del cuestionario
                    </span>

                    <h2>
                        Banco de preguntas
                    </h2>

                    <p>
                        Incluye el número, rubro, enunciado y las cinco
                        respuestas asociadas a cada personalidad.
                    </p>


                    <div class="detalle-exportacion">

                        <span>
                            <?= $totalPreguntas ?> preguntas
                        </span>

                        <span>
                            Formato CSV
                        </span>

                    </div>


                    <a
                        href="exportar-preguntas.php"
                        class="boton-exportar"
                    >
                        Descargar preguntas
                    </a>

                </div>

            </article>

        </section>


        <section class="aviso-exportaciones">

            <strong>
                Importante
            </strong>

            <p>
                El archivo de resultados contiene información personal.
                Debe conservarse en un lugar seguro y utilizarse únicamente
                para la finalidad autorizada por los participantes.
            </p>

        </section>

    </section>

</main>

</body>

</html>