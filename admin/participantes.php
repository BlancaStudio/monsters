<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   BUSCADOR
===================================================== */

$busqueda =
    isset($_GET['buscar'])
        ? trim((string) $_GET['buscar'])
        : '';


/* =====================================================
   CONSULTA DE PARTICIPANTES
===================================================== */

$sql = '
    SELECT
        participantes.id,
        participantes.nombre,
        participantes.apellidos,
        participantes.fecha_nacimiento,
        participantes.email,
        participantes.telefono,
        participantes.fecha_registro,

        COUNT(resultados.id) AS total_resultados,

        MAX(resultados.fecha) AS fecha_ultimo_resultado,

        (
            SELECT perfiles.nombre
            FROM resultados AS ultimo_resultado

            LEFT JOIN perfiles
                ON perfiles.id = ultimo_resultado.perfil_ganador_id

            WHERE ultimo_resultado.participante_id = participantes.id

            ORDER BY ultimo_resultado.fecha DESC,
                     ultimo_resultado.id DESC

            LIMIT 1
        ) AS ultimo_perfil

    FROM participantes

    LEFT JOIN resultados
        ON resultados.participante_id = participantes.id
';


$parametros = [];


if ($busqueda !== '') {

    $sql .= '
        WHERE
            participantes.nombre LIKE :busqueda
            OR participantes.apellidos LIKE :busqueda
            OR participantes.email LIKE :busqueda
            OR participantes.telefono LIKE :busqueda
    ';

    $parametros['busqueda'] =
        '%' . $busqueda . '%';

}


$sql .= '
    GROUP BY
        participantes.id,
        participantes.nombre,
        participantes.apellidos,
        participantes.fecha_nacimiento,
        participantes.email,
        participantes.telefono,
        participantes.fecha_registro

    ORDER BY
        fecha_ultimo_resultado DESC,
        participantes.fecha_registro DESC
';


$consultaParticipantes =
    $pdo->prepare($sql);

$consultaParticipantes->execute($parametros);

$participantes =
    $consultaParticipantes->fetchAll();


$totalParticipantes =
    count($participantes);


/* =====================================================
   FUNCIÓN PARA CALCULAR EDAD
===================================================== */

function calcularEdadParticipante(
    ?string $fechaNacimiento
): ?int {

    if (
        $fechaNacimiento === null ||
        $fechaNacimiento === ''
    ) {

        return null;

    }


    try {

        $nacimiento =
            new DateTime($fechaNacimiento);

        $hoy =
            new DateTime();

        return $hoy->diff($nacimiento)->y;

    } catch (Throwable $error) {

        return null;

    }

}


/* =====================================================
   FUNCIÓN PARA FORMATEAR FECHA
===================================================== */

function formatearFechaParticipante(
    ?string $fecha
): string {

    if (
        $fecha === null ||
        $fecha === ''
    ) {

        return 'Sin resultados';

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
        Participantes | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=8"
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
                class="enlace-admin activo"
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


    <section class="contenido-admin">

        <header class="cabecera-admin">

            <div>

                <p class="texto-bienvenida">
                    Panel de administración
                </p>

                <h1>
                    Participantes
                </h1>

                <p class="subtitulo-seccion-admin">
                    Consulta las personas registradas
                    y su historial de cuestionarios.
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


        <section class="resumen-resultados-admin">

            <article class="dato-resumen-admin">

                <span>
                    Participantes encontrados
                </span>

                <strong>
                    <?= $totalParticipantes ?>
                </strong>

            </article>


            <article class="dato-resumen-admin">

                <span>
                    Tipo de participación
                </span>

                <strong class="nombre-administradora">
                    Identificada
                </strong>

            </article>

        </section>


        <section class="panel-buscador-admin">

            <form
                method="GET"
                action="participantes.php"
                class="formulario-buscador-admin"
            >

                <label for="buscar">
                    Buscar participantes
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
                        placeholder="Nombre, correo o teléfono"
                    >

                    <button type="submit">
                        Buscar
                    </button>


                    <?php if ($busqueda !== ''): ?>

                        <a
                            href="participantes.php"
                            class="boton-limpiar-admin"
                        >
                            Limpiar
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>


        <section class="contenedor-tabla-admin">

            <?php if ($totalParticipantes === 0): ?>

                <div class="sin-resultados-admin">

                    <span class="ornamento-sin-resultados">
                        ❧
                    </span>

                    <h2>
                        No se han encontrado participantes
                    </h2>

                    <p>
                        No hay personas que coincidan
                        con la búsqueda realizada.
                    </p>

                </div>

            <?php else: ?>

                <div class="tabla-responsive-admin">

                    <table class="tabla-resultados-admin">

                        <thead>

                            <tr>

                                <th>
                                    Participante
                                </th>

                                <th>
                                    Edad
                                </th>

                                <th>
                                    Contacto
                                </th>

                                <th>
                                    Cuestionarios
                                </th>

                                <th>
                                    Último perfil
                                </th>

                                <th>
                                    Último resultado
                                </th>

                                <th>
                                    Acción
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($participantes as $participante): ?>

                                <?php

                                $nombreCompleto =
                                    trim(
                                        (string) $participante['nombre']
                                        .
                                        ' '
                                        .
                                        (string) $participante['apellidos']
                                    );


                                $edad =
                                    calcularEdadParticipante(
                                        $participante['fecha_nacimiento']
                                            ? (string) $participante['fecha_nacimiento']
                                            : null
                                    );


                                $email =
                                    trim(
                                        (string) (
                                            $participante['email']
                                            ?? ''
                                        )
                                    );


                                $telefono =
                                    trim(
                                        (string) (
                                            $participante['telefono']
                                            ?? ''
                                        )
                                    );


                                $ultimoPerfil =
                                    trim(
                                        (string) (
                                            $participante['ultimo_perfil']
                                            ?? ''
                                        )
                                    );

                                ?>

                                <tr>

                                    <td data-label="Participante">

                                        <strong class="nombre-participante-admin">

                                            <?= htmlspecialchars(
                                                $nombreCompleto,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td data-label="Edad">

                                        <?= $edad !== null
                                            ? $edad . ' años'
                                            : 'No disponible'
                                        ?>

                                    </td>


                                    <td data-label="Contacto">

                                        <div class="contacto-participante-admin">

                                            <span>

                                                <?= htmlspecialchars(
                                                    $email !== ''
                                                        ? $email
                                                        : 'Sin correo',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </span>

                                            <small>

                                                <?= htmlspecialchars(
                                                    $telefono !== ''
                                                        ? $telefono
                                                        : 'Sin teléfono',
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </small>

                                        </div>

                                    </td>


                                    <td data-label="Cuestionarios">

                                        <span class="contador-cuestionarios-admin">

                                            <?= (int) $participante['total_resultados'] ?>

                                        </span>

                                    </td>


                                    <td data-label="Último perfil">

                                        <span class="perfil-resultado-admin">

                                            <?= htmlspecialchars(
                                                $ultimoPerfil !== ''
                                                    ? $ultimoPerfil
                                                    : 'Sin resultado',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    </td>


                                    <td data-label="Último resultado">

                                        <?= htmlspecialchars(
                                            formatearFechaParticipante(
                                                $participante['fecha_ultimo_resultado']
                                                    ? (string) $participante['fecha_ultimo_resultado']
                                                    : null
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>


                                    <td data-label="Acción">

                                        <a
                                            href="ver-participante.php?id=<?= (int) $participante['id'] ?>"
                                            class="boton-ver-resultado-admin"
                                        >
                                            Ver historial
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