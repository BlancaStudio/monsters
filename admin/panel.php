<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';

$nombreAdministrador =
    $_SESSION['admin_nombre'] ?? 'Aida';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Panel de administración</title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=2"
    >

</head>

<body>

<main class="panel-admin">

    <aside class="barra-lateral">

        <div class="marca-admin">

            <img
                src="../assets/imagenes/instrucciones/logo-instrucciones.png"
                alt="Essentia"
            >

            <p>
                Panel privado
            </p>

        </div>


        <nav class="menu-admin">

            <a
                href="panel.php"
                class="enlace-admin activo"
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
                class="enlace-admin"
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
                    Panel de administración
                </p>

                <h1>
                    Hola,
                    <?= htmlspecialchars(
                        $nombreAdministrador,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h1>

            </div>


            <a
                href="../index.php"
                class="boton-ver-juego"
                target="_blank"
                rel="noopener noreferrer"
            >
                Ver juego
            </a>

        </header>


        <section class="bienvenida-panel">

            <div class="ornamento-panel">
                ❧
            </div>

            <h2>
                Bienvenida al panel de Essentia
            </h2>

            <p>
                Desde aquí podrás consultar las partidas,
                revisar los resultados y descargar los informes.
            </p>

        </section>


        <section class="tarjetas-resumen">

            <article class="tarjeta-resumen">

                <span class="numero-resumen">
                    —
                </span>

                <h3>
                    Participantes
                </h3>

                <p>
                    Próximamente aparecerá aquí el número total.
                </p>

            </article>


            <article class="tarjeta-resumen">

                <span class="numero-resumen">
                    —
                </span>

                <h3>
                    Resultados
                </h3>

                <p>
                    Aquí podrás ver todas las partidas realizadas.
                </p>

            </article>


            <article class="tarjeta-resumen">

                <span class="numero-resumen">
                    —
                </span>

                <h3>
                    Informes
                </h3>

                <p>
                    Más adelante podrás descargar informes en PDF.
                </p>

            </article>

        </section>

    </section>

</main>

</body>

</html>