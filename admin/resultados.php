<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   DATOS DEL ADMINISTRADOR
===================================================== */

$nombreAdministrador =
    isset($_SESSION['admin_nombre'])
        ? (string) $_SESSION['admin_nombre']
        : 'Aida';


/* =====================================================
   BUSCADOR
===================================================== */

$busqueda =
    isset($_GET['buscar'])
        ? trim((string) $_GET['buscar'])
        : '';


/* =====================================================
   CONSULTAR RESULTADOS
===================================================== */

$sql = '
    SELECT
        resultados.id,
        resultados.participante_id,
        resultados.modalidad,
        resultados.nombre_usuario,
        resultados.perfil_ganador_id,
        resultados.puntos_psorica,
        resultados.puntos_psicotica,
        resultados.puntos_sifilitica,
        resultados.puntos_tuberculinica,
        resultados.puntos_carcinogenica,
        resultados.fecha,

        perfiles.nombre AS nombre_perfil,

        participantes.nombre AS nombre_participante,
        participantes.apellidos AS apellidos_participante,
        participantes.fecha_nacimiento,
        participantes.email,
        participantes.telefono

    FROM resultados

    LEFT JOIN perfiles
        ON perfiles.id = resultados.perfil_ganador_id

    LEFT JOIN participantes
        ON participantes.id = resultados.participante_id
';


$parametros = [];


if ($busqueda !== '') {

    $sql .= '
        WHERE
            resultados.nombre_usuario LIKE :busqueda
            OR participantes.nombre LIKE :busqueda
            OR participantes.apellidos LIKE :busqueda
            OR perfiles.nombre LIKE :busqueda
            OR resultados.modalidad LIKE :busqueda
    ';

    $parametros['busqueda'] =
        '%' . $busqueda . '%';

}


$sql .= '
    ORDER BY resultados.fecha DESC
';


$consultaResultados =
    $pdo->prepare($sql);

$consultaResultados->execute($parametros);

$resultados =
    $consultaResultados->fetchAll();


/* =====================================================
   TOTAL DE RESULTADOS
===================================================== */

$totalResultados =
    count($resultados);


/* =====================================================
   FUNCIÓN PARA MOSTRAR LA MODALIDAD
===================================================== */

function obtenerNombreModalidad(
    string $modalidad
): string {

    if ($modalidad === 'identificada') {

        return 'Identificada';

    }

    return 'Anónima';

}


/* =====================================================
   FUNCIÓN PARA FORMATEAR FECHA
===================================================== */

function formatearFechaResultado(
    string $fecha
): string {

    $marcaTiempo = strtotime($fecha);

    if ($marcaTiempo === false) {

        return $fecha;

    }

    return date(
        'd/m/Y H:i',
        $marcaTiempo
    );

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
        Resultados | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=6"
    >

</head>

<body>

<main class="panel-admin">

    <!-- =================================================
         BARRA LATERAL
    ================================================== -->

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
                class="enlace-admin activo"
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
                href="#"
                class="enlace-admin bloqueado"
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


    <!-- =================================================
         CONTENIDO
    ================================================== -->

    <section class="contenido-admin">

        <header class="cabecera-admin">

            <div>

                <p class="texto-bienvenida">
                    Panel de administración
                </p>

                <h1>
                    Resultados
                </h1>

                <p class="subtitulo-seccion-admin">
                    Consulta los cuestionarios realizados
                    y sus puntuaciones.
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


        <!-- =================================================
             RESUMEN
        ================================================== -->

        <section class="resumen-resultados-admin">

            <article class="dato-resumen-admin">

                <span>
                    Resultados encontrados
                </span>

                <strong>
                    <?= $totalResultados ?>
                </strong>

            </article>


            <article class="dato-resumen-admin">

                <span>
                    Administradora
                </span>

                <strong class="nombre-administradora">

                    <?= htmlspecialchars(
                        $nombreAdministrador,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </strong>

            </article>

        </section>


        <!-- =================================================
             BUSCADOR
        ================================================== -->

        <section class="panel-buscador-admin">

            <form
                method="GET"
                action="resultados.php"
                class="formulario-buscador-admin"
            >

                <label for="buscar">
                    Buscar resultados
                </label>

                <div class="fila-buscador-admin">

                    <input
                        type="search"
                        id="buscar"
                        name="buscar"
                        value="<?= htmlspecialchars(
                            $busqueda,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        placeholder="Nombre, perfil o modalidad"
                    >

                    <button type="submit">
                        Buscar
                    </button>

                    <?php if ($busqueda !== ''): ?>

                        <a
                            href="resultados.php"
                            class="boton-limpiar-admin"
                        >
                            Limpiar
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>


        <!-- =================================================
             TABLA DE RESULTADOS
        ================================================== -->

        <section class="contenedor-tabla-admin">

            <?php if ($totalResultados === 0): ?>

                <div class="sin-resultados-admin">

                    <span class="ornamento-sin-resultados">
                        ❧
                    </span>

                    <h2>
                        No se han encontrado resultados
                    </h2>

                    <p>
                        Todavía no hay cuestionarios que coincidan
                        con la búsqueda realizada.
                    </p>

                </div>

            <?php else: ?>

                <div class="tabla-responsive-admin">

                    <table class="tabla-resultados-admin">

                        <thead>

                            <tr>

                                <th>
                                    Fecha
                                </th>

                                <th>
                                    Participante
                                </th>

                                <th>
                                    Modalidad
                                </th>

                                <th>
                                    Resultado
                                </th>

                                <th>
                                    Puntuación
                                </th>

                                <th>
                                    Acción
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($resultados as $resultado): ?>

                                <?php

                                $nombreCompleto =
                                    trim(
                                        (
                                            (string) (
                                                $resultado['nombre_participante']
                                                ?? ''
                                            )
                                        )
                                        .
                                        ' '
                                        .
                                        (
                                            (string) (
                                                $resultado['apellidos_participante']
                                                ?? ''
                                            )
                                        )
                                    );


                                if ($nombreCompleto === '') {

                                    $nombreCompleto =
                                        trim(
                                            (string) (
                                                $resultado['nombre_usuario']
                                                ?? 'Anónimo'
                                            )
                                        );

                                }


                                $modalidadResultado =
                                    obtenerNombreModalidad(
                                        (string) $resultado['modalidad']
                                    );


                                $nombrePerfil =
                                    isset($resultado['nombre_perfil'])
                                        ? (string) $resultado['nombre_perfil']
                                        : 'Sin resultado';


                                $puntuaciones = [

                                    (int) $resultado['puntos_psorica'],

                                    (int) $resultado['puntos_psicotica'],

                                    (int) $resultado['puntos_sifilitica'],

                                    (int) $resultado['puntos_tuberculinica'],

                                    (int) $resultado['puntos_carcinogenica']

                                ];


                                $puntuacionGanadora =
                                    max($puntuaciones);

                                ?>

                                <tr>

                                    <td
                                        data-label="Fecha"
                                        class="celda-fecha-admin"
                                    >

                                        <?= htmlspecialchars(
                                            formatearFechaResultado(
                                                (string) $resultado['fecha']
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>


                                    <td data-label="Participante">

                                        <strong class="nombre-participante-admin">

                                            <?= htmlspecialchars(
                                                $nombreCompleto,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td data-label="Modalidad">

                                        <span class="
                                            etiqueta-modalidad-admin
                                            <?= $resultado['modalidad'] === 'identificada'
                                                ? 'modalidad-identificada'
                                                : 'modalidad-anonima'
                                            ?>
                                        ">

                                            <?= htmlspecialchars(
                                                $modalidadResultado,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    </td>


                                    <td data-label="Resultado">

                                        <span class="perfil-resultado-admin">

                                            <?= htmlspecialchars(
                                                $nombrePerfil,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    </td>


                                    <td data-label="Puntuación">

                                        <strong class="puntuacion-admin">

                                            <?= $puntuacionGanadora ?>

                                        </strong>

                                    </td>


                                    <td data-label="Acción">

                                        <a
                                            href="ver-resultado.php?id=<?= (int) $resultado['id'] ?>"
                                            class="boton-ver-resultado-admin"
                                        >
                                            Ver ficha
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    </section>

</main>

</body>

</html>