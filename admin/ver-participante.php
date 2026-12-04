<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   OBTENER ID DEL PARTICIPANTE
===================================================== */

$idParticipante =
    isset($_GET['id'])
        ? (int) $_GET['id']
        : 0;


if ($idParticipante <= 0) {

    header('Location: participantes.php');
    exit;

}


/* =====================================================
   CONSULTAR PARTICIPANTE
===================================================== */

$consultaParticipante = $pdo->prepare(
    '
        SELECT
            id,
            nombre,
            apellidos,
            documento,
            fecha_nacimiento,
            email,
            telefono,
            aceptacion_datos,
            fecha_aceptacion,
            fecha_registro

        FROM participantes

        WHERE id = :id

        LIMIT 1
    '
);


$consultaParticipante->execute(
    [
        'id' => $idParticipante
    ]
);


$participante =
    $consultaParticipante->fetch();


if (!$participante) {

    header('Location: participantes.php');
    exit;

}


/* =====================================================
   CONSULTAR HISTORIAL DE RESULTADOS
===================================================== */

$consultaResultados = $pdo->prepare(
    '
        SELECT
            resultados.id,
            resultados.modalidad,
            resultados.nombre_usuario,
            resultados.puntos_psorica,
            resultados.puntos_psicotica,
            resultados.puntos_sifilitica,
            resultados.puntos_tuberculinica,
            resultados.puntos_carcinogenica,
            resultados.fecha,

            perfiles.nombre AS nombre_perfil,
            perfiles.avatar AS avatar_perfil

        FROM resultados

        LEFT JOIN perfiles
            ON perfiles.id = resultados.perfil_ganador_id

        WHERE resultados.participante_id = :participante_id

        ORDER BY
            resultados.fecha DESC,
            resultados.id DESC
    '
);


$consultaResultados->execute(
    [
        'participante_id' => $idParticipante
    ]
);


$resultados =
    $consultaResultados->fetchAll();


$totalResultados =
    count($resultados);


/* =====================================================
   DATOS DEL PARTICIPANTE
===================================================== */

$nombreCompleto =
    trim(
        (string) $participante['nombre']
        .
        ' '
        .
        (string) $participante['apellidos']
    );


$edad = null;


if (!empty($participante['fecha_nacimiento'])) {

    try {

        $fechaNacimiento =
            new DateTime(
                (string) $participante['fecha_nacimiento']
            );

        $hoy =
            new DateTime();

        $edad =
            $hoy->diff($fechaNacimiento)->y;

    } catch (Throwable $error) {

        $edad = null;

    }

}


/* =====================================================
   FORMATEAR FECHAS
===================================================== */

function formatearFechaParticipante(
    ?string $fecha,
    bool $conHora = true
): string {

    if (
        $fecha === null
        ||
        $fecha === ''
    ) {

        return 'No disponible';

    }


    $marcaTiempo =
        strtotime($fecha);


    if ($marcaTiempo === false) {

        return $fecha;

    }


    return $conHora
        ? date('d/m/Y H:i', $marcaTiempo)
        : date('d/m/Y', $marcaTiempo);

}


/* =====================================================
   CALCULAR PUNTUACIÓN GANADORA
===================================================== */

function obtenerPuntuacionGanadora(
    array $resultado
): int {

    return max(
        [
            (int) $resultado['puntos_psorica'],
            (int) $resultado['puntos_psicotica'],
            (int) $resultado['puntos_sifilitica'],
            (int) $resultado['puntos_tuberculinica'],
            (int) $resultado['puntos_carcinogenica']
        ]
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
        Historial del participante
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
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
                    Ficha del participante
                </p>

                <h1>

                    <?= htmlspecialchars(
                        $nombreCompleto,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h1>

                <p class="subtitulo-seccion-admin">

                    Consulta sus datos personales
                    y todos los cuestionarios realizados.

                </p>

            </div>


            <a
                href="participantes.php"
                class="boton-ver-juego"
            >
                Volver a participantes
            </a>

        </header>


        <section class="cabecera-ficha-admin">

            <div class="datos-principales-ficha">

                <span class="etiqueta-ficha-admin">
                    Participante identificado
                </span>

                <h2>

                    <?= htmlspecialchars(
                        $nombreCompleto,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h2>

                <div class="metadatos-ficha-admin">

                    <span>

                        <?= $edad !== null
                            ? $edad . ' años'
                            : 'Edad no disponible'
                        ?>

                    </span>

                    <span>

                        Registrado el

                        <?= htmlspecialchars(
                            formatearFechaParticipante(
                                $participante['fecha_registro']
                                    ? (string) $participante['fecha_registro']
                                    : null
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>

            </div>


            <div class="resultado-principal-ficha">

                <span>
                    Cuestionarios realizados
                </span>

                <strong>
                    <?= $totalResultados ?>
                </strong>

            </div>

        </section>


        <section class="rejilla-datos-participante-admin">

            <article class="tarjeta-datos-ficha">

                <h3>
                    Datos personales
                </h3>

                <dl class="lista-datos-ficha">

                    <div>

                        <dt>
                            Nombre completo
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                $nombreCompleto,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            DNI/NIE
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                (string) (
                                    $participante['documento']
                                    ?: 'No indicado'
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            Fecha de nacimiento
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                formatearFechaParticipante(
                                    $participante['fecha_nacimiento']
                                        ? (string) $participante['fecha_nacimiento']
                                        : null,
                                    false
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                            <?php if ($edad !== null): ?>

                                (<?= $edad ?> años)

                            <?php endif; ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            Correo electrónico
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                (string) (
                                    $participante['email']
                                    ?: 'No indicado'
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            Teléfono
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                (string) (
                                    $participante['telefono']
                                    ?: 'No indicado'
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>

                </dl>

            </article>


            <article class="tarjeta-datos-ficha">

                <h3>
                    Registro y consentimiento
                </h3>

                <dl class="lista-datos-ficha">

                    <div>

                        <dt>
                            Consentimiento de datos
                        </dt>

                        <dd>

                            <?= (int) $participante['aceptacion_datos'] === 1
                                ? 'Aceptado'
                                : 'No aceptado'
                            ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            Fecha de aceptación
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                formatearFechaParticipante(
                                    $participante['fecha_aceptacion']
                                        ? (string) $participante['fecha_aceptacion']
                                        : null
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            Fecha de registro
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                formatearFechaParticipante(
                                    $participante['fecha_registro']
                                        ? (string) $participante['fecha_registro']
                                        : null
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>


                    <div>

                        <dt>
                            Total de cuestionarios
                        </dt>

                        <dd>
                            <?= $totalResultados ?>
                        </dd>

                    </div>

                </dl>

            </article>

        </section>


        <section class="seccion-historial-participante-admin">

            <div class="cabecera-historial-participante">

                <div>

                    <span class="etiqueta-ficha-admin">
                        Evolución
                    </span>

                    <h2>
                        Historial de cuestionarios
                    </h2>

                </div>


                <span class="contador-historial-admin">

                    <?= $totalResultados ?>

                    <?= $totalResultados === 1
                        ? 'resultado'
                        : 'resultados'
                    ?>

                </span>

            </div>


            <?php if ($totalResultados === 0): ?>

                <div class="sin-resultados-admin">

                    <span class="ornamento-sin-resultados">
                        ❧
                    </span>

                    <h2>
                        No hay cuestionarios registrados
                    </h2>

                    <p>
                        Este participante todavía no ha completado
                        ningún cuestionario.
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
                                    Perfil predominante
                                </th>

                                <th>
                                    Puntuación
                                </th>

                                <th>
                                    Modalidad
                                </th>

                                <th>
                                    Acción
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($resultados as $resultado): ?>

                                <?php

                                $nombrePerfil =
                                    trim(
                                        (string) (
                                            $resultado['nombre_perfil']
                                            ?? ''
                                        )
                                    );


                                $puntuacionGanadora =
                                    obtenerPuntuacionGanadora(
                                        $resultado
                                    );


                                $modalidad =
                                    $resultado['modalidad'] === 'identificada'
                                        ? 'Identificada'
                                        : 'Anónima';

                                ?>

                                <tr>

                                    <td
                                        data-label="Fecha"
                                        class="celda-fecha-admin"
                                    >

                                        <?= htmlspecialchars(
                                            formatearFechaParticipante(
                                                (string) $resultado['fecha']
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </td>


                                    <td data-label="Perfil predominante">

                                        <span class="perfil-resultado-admin">

                                            <?= htmlspecialchars(
                                                $nombrePerfil !== ''
                                                    ? $nombrePerfil
                                                    : 'Sin perfil',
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


                                    <td data-label="Modalidad">

                                        <span class="
                                            etiqueta-modalidad-admin
                                            <?= $resultado['modalidad'] === 'identificada'
                                                ? 'modalidad-identificada'
                                                : 'modalidad-anonima'
                                            ?>
                                        ">

                                            <?= htmlspecialchars(
                                                $modalidad,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </span>

                                    </td>


                                    <td data-label="Acción">

                                        <a
                                            href="ver-resultado.php?id=<?= (int) $resultado['id'] ?>"
                                            class="boton-ver-resultado-admin"
                                        >
                                            Ver resultado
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