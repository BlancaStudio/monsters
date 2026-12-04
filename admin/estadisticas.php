<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   TOTAL DE PARTICIPANTES
===================================================== */

$consultaTotalParticipantes =
    $pdo->query(
        '
            SELECT COUNT(*)
            FROM participantes
        '
    );

$totalParticipantes =
    (int) $consultaTotalParticipantes->fetchColumn();


/* =====================================================
   TOTAL DE RESULTADOS
===================================================== */

$consultaTotalResultados =
    $pdo->query(
        '
            SELECT COUNT(*)
            FROM resultados
        '
    );

$totalResultados =
    (int) $consultaTotalResultados->fetchColumn();


/* =====================================================
   RESULTADOS IDENTIFICADOS
===================================================== */

$consultaIdentificados =
    $pdo->query(
        "
            SELECT COUNT(*)
            FROM resultados
            WHERE modalidad = 'identificada'
        "
    );

$totalIdentificados =
    (int) $consultaIdentificados->fetchColumn();


/* =====================================================
   RESULTADOS ANÓNIMOS
===================================================== */

$consultaAnonimos =
    $pdo->query(
        "
            SELECT COUNT(*)
            FROM resultados
            WHERE modalidad = 'anonima'
        "
    );

$totalAnonimos =
    (int) $consultaAnonimos->fetchColumn();


/* =====================================================
   PARTICIPANTES CON MÁS DE UN RESULTADO
===================================================== */

$consultaParticipantesRepetidos =
    $pdo->query(
        '
            SELECT COUNT(*)

            FROM (
                SELECT participante_id

                FROM resultados

                WHERE participante_id IS NOT NULL

                GROUP BY participante_id

                HAVING COUNT(*) > 1
            ) AS participantes_repetidos
        '
    );

$totalParticipantesRepetidos =
    (int) $consultaParticipantesRepetidos->fetchColumn();


/* =====================================================
   RESULTADOS POR PERFIL
===================================================== */

$consultaPerfiles =
    $pdo->query(
        '
            SELECT
                perfiles.id,
                perfiles.nombre,
                perfiles.avatar,
                COUNT(resultados.id) AS total_resultados

            FROM perfiles

            LEFT JOIN resultados
                ON resultados.perfil_ganador_id = perfiles.id

            GROUP BY
                perfiles.id,
                perfiles.nombre,
                perfiles.avatar

            ORDER BY
                total_resultados DESC,
                perfiles.id ASC
        '
    );

$estadisticasPerfiles =
    $consultaPerfiles->fetchAll();


/* =====================================================
   PERFIL MÁS FRECUENTE
===================================================== */

$perfilMasFrecuente =
    'Sin resultados';

$totalPerfilMasFrecuente =
    0;

$avatarPerfilMasFrecuente =
    '';


if (!empty($estadisticasPerfiles)) {

    $primerPerfil =
        $estadisticasPerfiles[0];


    if ((int) $primerPerfil['total_resultados'] > 0) {

        $perfilMasFrecuente =
            (string) $primerPerfil['nombre'];

        $totalPerfilMasFrecuente =
            (int) $primerPerfil['total_resultados'];

        $avatarPerfilMasFrecuente =
            trim(
                (string) (
                    $primerPerfil['avatar']
                    ?? ''
                )
            );

    }

}


/* =====================================================
   ACTIVIDAD RECIENTE
===================================================== */

$consultaActividadReciente =
    $pdo->query(
        '
            SELECT
                resultados.id,
                resultados.modalidad,
                resultados.nombre_usuario,
                resultados.fecha,

                perfiles.nombre AS nombre_perfil,
                perfiles.avatar AS avatar_perfil,

                participantes.nombre AS nombre_participante,
                participantes.apellidos AS apellidos_participante

            FROM resultados

            LEFT JOIN perfiles
                ON perfiles.id = resultados.perfil_ganador_id

            LEFT JOIN participantes
                ON participantes.id = resultados.participante_id

            ORDER BY
                resultados.fecha DESC,
                resultados.id DESC

            LIMIT 5
        '
    );

$actividadReciente =
    $consultaActividadReciente->fetchAll();


/* =====================================================
   PORCENTAJES GENERALES
===================================================== */

$porcentajeIdentificados =
    $totalResultados > 0
        ? ($totalIdentificados / $totalResultados) * 100
        : 0;


$porcentajeAnonimos =
    $totalResultados > 0
        ? ($totalAnonimos / $totalResultados) * 100
        : 0;


/* =====================================================
   PROMEDIO DE CUESTIONARIOS POR PARTICIPANTE
===================================================== */

$promedioCuestionarios =
    $totalParticipantes > 0
        ? $totalResultados / $totalParticipantes
        : 0;


/* =====================================================
   FUNCIÓN PARA FORMATEAR PORCENTAJES
===================================================== */

function formatearPorcentaje(
    float $porcentaje
): string {

    return number_format(
        $porcentaje,
        1,
        ',',
        '.'
    );

}


/* =====================================================
   FUNCIÓN PARA FORMATEAR DECIMALES
===================================================== */

function formatearDecimal(
    float $numero
): string {

    return number_format(
        $numero,
        1,
        ',',
        '.'
    );

}


/* =====================================================
   FUNCIÓN PARA FORMATEAR FECHA
===================================================== */

function formatearFechaActividad(
    ?string $fecha
): string {

    if (
        $fecha === null
        ||
        $fecha === ''
    ) {

        return 'Fecha no disponible';

    }


    $marcaTiempo =
        strtotime($fecha);


    if ($marcaTiempo === false) {

        return $fecha;

    }


    return date(
        'd/m/Y H:i',
        $marcaTiempo
    );

}


/* =====================================================
   OBTENER NOMBRE DEL PARTICIPANTE
===================================================== */

function obtenerNombreActividad(
    array $resultado
): string {

    $nombreCompleto =
        trim(
            (string) (
                $resultado['nombre_participante']
                ?? ''
            )
            .
            ' '
            .
            (string) (
                $resultado['apellidos_participante']
                ?? ''
            )
        );


    if ($nombreCompleto !== '') {

        return $nombreCompleto;

    }


    $nombreUsuario =
        trim(
            (string) (
                $resultado['nombre_usuario']
                ?? ''
            )
        );


    return $nombreUsuario !== ''
        ? $nombreUsuario
        : 'Participante anónimo';

}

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
        Estadísticas | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
    >

    <link
        rel="stylesheet"
        href="../css/estadisticas-admin.css?v=2"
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
                class="enlace-admin activo"
            >
                Estadísticas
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
                    Estadísticas
                </h1>

                <p class="subtitulo-seccion-admin">
                    Resumen general de participantes,
                    cuestionarios y perfiles predominantes.
                </p>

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


        <section class="tarjetas-estadisticas-admin">

            <article class="tarjeta-estadistica-admin">

                <span class="etiqueta-estadistica-admin">
                    Participantes
                </span>

                <strong>
                    <?= $totalParticipantes ?>
                </strong>

                <p>
                    Personas identificadas registradas.
                </p>

            </article>


            <article class="tarjeta-estadistica-admin">

                <span class="etiqueta-estadistica-admin">
                    Cuestionarios
                </span>

                <strong>
                    <?= $totalResultados ?>
                </strong>

                <p>
                    Resultados guardados en total.
                </p>

            </article>


            <article class="
                tarjeta-estadistica-admin
                tarjeta-perfil-frecuente-admin
            ">

                <?php if ($avatarPerfilMasFrecuente !== ''): ?>

                    <img
                        src="../assets/imagenes/resultado/<?= htmlspecialchars(
                            $avatarPerfilMasFrecuente,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="Avatar de <?= htmlspecialchars(
                            $perfilMasFrecuente,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="avatar-perfil-frecuente-admin"
                    >

                <?php endif; ?>


                <div>

                    <span class="etiqueta-estadistica-admin">
                        Perfil más frecuente
                    </span>

                    <strong class="nombre-perfil-destacado-admin">

                        <?= htmlspecialchars(
                            $perfilMasFrecuente,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </strong>

                    <p>

                        <?php if ($totalPerfilMasFrecuente > 0): ?>

                            <?= $totalPerfilMasFrecuente ?>

                            <?= $totalPerfilMasFrecuente === 1
                                ? 'resultado'
                                : 'resultados'
                            ?>

                        <?php else: ?>

                            Todavía no hay datos suficientes.

                        <?php endif; ?>

                    </p>

                </div>

            </article>


            <article class="tarjeta-estadistica-admin">

                <span class="etiqueta-estadistica-admin">
                    Promedio
                </span>

                <strong>
                    <?= formatearDecimal($promedioCuestionarios) ?>
                </strong>

                <p>
                    Cuestionarios por participante.
                </p>

            </article>

        </section>


        <section class="rejilla-estadisticas-admin">

            <article class="panel-estadistica-admin">

                <header class="cabecera-panel-estadistica-admin">

                    <div>

                        <span class="ornamento-estadistica-admin">
                            ❧
                        </span>

                        <h2>
                            Distribución de perfiles
                        </h2>

                        <p>
                            Número de veces que cada perfil
                            ha aparecido como predominante.
                        </p>

                    </div>

                </header>


                <div class="lista-perfiles-estadisticas-admin">

                    <?php foreach ($estadisticasPerfiles as $perfil): ?>

                        <?php

                        $totalPerfil =
                            (int) $perfil['total_resultados'];


                        $porcentajePerfil =
                            $totalResultados > 0
                                ? ($totalPerfil / $totalResultados) * 100
                                : 0;


                        $avatarPerfil =
                            trim(
                                (string) (
                                    $perfil['avatar']
                                    ?? ''
                                )
                            );

                        ?>

                        <div class="fila-perfil-estadistica-admin">

                            <div class="cabecera-fila-perfil-admin">

                                <div class="identidad-perfil-estadistica-admin">

                                    <?php if ($avatarPerfil !== ''): ?>

                                        <img
                                            src="../assets/imagenes/resultado/<?= htmlspecialchars(
                                                $avatarPerfil,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            alt="Avatar de <?= htmlspecialchars(
                                                (string) $perfil['nombre'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                    <?php else: ?>

                                        <span class="avatar-vacio-estadistica-admin">
                                            ❧
                                        </span>

                                    <?php endif; ?>


                                    <span>

                                        <?= htmlspecialchars(
                                            (string) $perfil['nombre'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </div>


                                <strong>

                                    <?= $totalPerfil ?>

                                    <small>

                                        <?= formatearPorcentaje(
                                            $porcentajePerfil
                                        ) ?> %

                                    </small>

                                </strong>

                            </div>


                            <div class="barra-estadistica-admin">

                                <span
                                    style="width: <?= number_format(
                                        $porcentajePerfil,
                                        2,
                                        '.',
                                        ''
                                    ) ?>%;"
                                ></span>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </article>


            <div class="columna-estadisticas-admin">

                <article class="panel-estadistica-admin">

                    <header class="cabecera-panel-estadistica-admin">

                        <div>

                            <span class="ornamento-estadistica-admin">
                                ❧
                            </span>

                            <h2>
                                Modalidades
                            </h2>

                            <p>
                                Participaciones identificadas
                                y anónimas.
                            </p>

                        </div>

                    </header>


                    <div class="modalidades-estadisticas-admin">

                        <div class="modalidad-estadistica-admin">

                            <div class="datos-modalidad-estadistica-admin">

                                <span>
                                    Identificadas
                                </span>

                                <strong>
                                    <?= $totalIdentificados ?>
                                </strong>

                            </div>


                            <div class="barra-estadistica-admin">

                                <span
                                    style="width: <?= number_format(
                                        $porcentajeIdentificados,
                                        2,
                                        '.',
                                        ''
                                    ) ?>%;"
                                ></span>

                            </div>


                            <small>

                                <?= formatearPorcentaje(
                                    $porcentajeIdentificados
                                ) ?> % del total

                            </small>

                        </div>


                        <div class="modalidad-estadistica-admin">

                            <div class="datos-modalidad-estadistica-admin">

                                <span>
                                    Anónimas
                                </span>

                                <strong>
                                    <?= $totalAnonimos ?>
                                </strong>

                            </div>


                            <div class="barra-estadistica-admin">

                                <span
                                    style="width: <?= number_format(
                                        $porcentajeAnonimos,
                                        2,
                                        '.',
                                        ''
                                    ) ?>%;"
                                ></span>

                            </div>


                            <small>

                                <?= formatearPorcentaje(
                                    $porcentajeAnonimos
                                ) ?> % del total

                            </small>

                        </div>

                    </div>

                </article>


                <article class="panel-estadistica-admin">

                    <header class="cabecera-panel-estadistica-admin">

                        <div>

                            <span class="ornamento-estadistica-admin">
                                ❧
                            </span>

                            <h2>
                                Seguimiento
                            </h2>

                            <p>
                                Participantes que han repetido
                                el cuestionario.
                            </p>

                        </div>

                    </header>


                    <div class="dato-seguimiento-admin">

                        <strong>
                            <?= $totalParticipantesRepetidos ?>
                        </strong>

                        <span>

                            <?= $totalParticipantesRepetidos === 1
                                ? 'participante ha realizado más de un cuestionario'
                                : 'participantes han realizado más de un cuestionario'
                            ?>

                        </span>

                    </div>

                </article>

            </div>

        </section>


        <section class="
            panel-estadistica-admin
            panel-actividad-reciente-admin
        ">

            <header class="
                cabecera-panel-estadistica-admin
                cabecera-actividad-reciente-admin
            ">

                <div>

                    <span class="ornamento-estadistica-admin">
                        ❧
                    </span>

                    <h2>
                        Actividad reciente
                    </h2>

                    <p>
                        Últimos cuestionarios registrados
                        en la plataforma.
                    </p>

                </div>


                <a
                    href="resultados.php"
                    class="enlace-ver-todos-admin"
                >
                    Ver todos los resultados
                </a>

            </header>


            <?php if (empty($actividadReciente)): ?>

                <div class="actividad-vacia-admin">

                    <span>
                        ❧
                    </span>

                    <p>
                        Todavía no se ha registrado ninguna actividad.
                    </p>

                </div>

            <?php else: ?>

                <div class="lista-actividad-reciente-admin">

                    <?php foreach ($actividadReciente as $actividad): ?>

                        <?php

                        $nombreActividad =
                            obtenerNombreActividad(
                                $actividad
                            );


                        $nombrePerfilActividad =
                            trim(
                                (string) (
                                    $actividad['nombre_perfil']
                                    ?? 'Sin perfil'
                                )
                            );


                        $avatarActividad =
                            trim(
                                (string) (
                                    $actividad['avatar_perfil']
                                    ?? ''
                                )
                            );


                        $modalidadActividad =
                            $actividad['modalidad'] === 'identificada'
                                ? 'Identificada'
                                : 'Anónima';

                        ?>

                        <article class="elemento-actividad-reciente-admin">

                            <div class="avatar-actividad-admin">

                                <?php if ($avatarActividad !== ''): ?>

                                    <img
                                        src="../assets/imagenes/resultado/<?= htmlspecialchars(
                                            $avatarActividad,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        alt="Avatar de <?= htmlspecialchars(
                                            $nombrePerfilActividad,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                    >

                                <?php else: ?>

                                    <span>
                                        ❧
                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="informacion-actividad-admin">

                                <strong>

                                    <?= htmlspecialchars(
                                        $nombreActividad,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </strong>

                                <p>

                                    Resultado:

                                    <span>

                                        <?= htmlspecialchars(
                                            $nombrePerfilActividad,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </p>

                            </div>


                            <div class="metadatos-actividad-admin">

                                <span class="
                                    etiqueta-modalidad-admin
                                    <?= $actividad['modalidad'] === 'identificada'
                                        ? 'modalidad-identificada'
                                        : 'modalidad-anonima'
                                    ?>
                                ">

                                    <?= htmlspecialchars(
                                        $modalidadActividad,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                                <time>

                                    <?= htmlspecialchars(
                                        formatearFechaActividad(
                                            (string) $actividad['fecha']
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </time>

                            </div>


                            <a
                                href="ver-resultado.php?id=<?= (int) $actividad['id'] ?>"
                                class="boton-actividad-admin"
                                aria-label="Ver resultado de <?= htmlspecialchars(
                                    $nombreActividad,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >
                                Ver resultado
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </section>

</main>

</body>

</html>