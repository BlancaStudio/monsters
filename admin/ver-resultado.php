<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   OBTENER ID
===================================================== */

$idResultado =
    isset($_GET['id'])
        ? (int) $_GET['id']
        : 0;


if ($idResultado <= 0) {

    header('Location: resultados.php');
    exit;

}


/* =====================================================
   CONSULTAR RESULTADO
===================================================== */

$consulta = $pdo->prepare(
    '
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
            perfiles.descripcion AS descripcion_perfil,
            perfiles.avatar AS avatar_perfil,

            participantes.nombre AS nombre_participante,
            participantes.apellidos AS apellidos_participante,
            participantes.documento,
            participantes.fecha_nacimiento,
            participantes.email,
            participantes.telefono,
            participantes.fecha_aceptacion,
            participantes.fecha_registro

        FROM resultados

        LEFT JOIN perfiles
            ON perfiles.id = resultados.perfil_ganador_id

        LEFT JOIN participantes
            ON participantes.id = resultados.participante_id

        WHERE resultados.id = :id

        LIMIT 1
    '
);

$consulta->execute(
    [
        'id' => $idResultado
    ]
);

$resultado = $consulta->fetch();


if (!$resultado) {

    header('Location: resultados.php');
    exit;

}


/* =====================================================
   DATOS PRINCIPALES
===================================================== */

$nombreCompleto =
    trim(
        (string) ($resultado['nombre_participante'] ?? '')
        .
        ' '
        .
        (string) ($resultado['apellidos_participante'] ?? '')
    );


if ($nombreCompleto === '') {

    $nombreCompleto =
        (string) ($resultado['nombre_usuario'] ?? 'Anónimo');

}


$modalidad =
    $resultado['modalidad'] === 'identificada'
        ? 'Identificada'
        : 'Anónima';


$nombrePerfil =
    (string) ($resultado['nombre_perfil'] ?? 'Sin perfil');


$avatarPerfil =
    (string) ($resultado['avatar_perfil'] ?? '');


$rutaAvatar =
    $avatarPerfil !== ''
        ? '../assets/imagenes/resultado/' . $avatarPerfil
        : '';


/* =====================================================
   PUNTUACIONES
===================================================== */

$puntuaciones = [

    'Psórica' =>
        (int) $resultado['puntos_psorica'],

    'Psicótica' =>
        (int) $resultado['puntos_psicotica'],

    'Sifilítica' =>
        (int) $resultado['puntos_sifilitica'],

    'Tuberculínica' =>
        (int) $resultado['puntos_tuberculinica'],

    'Carcinogénica' =>
        (int) $resultado['puntos_carcinogenica']

];


$puntuacionMaxima =
    max($puntuaciones);


/* =====================================================
   EDAD
===================================================== */

$edad = null;


if (
    !empty($resultado['fecha_nacimiento'])
) {

    try {

        $fechaNacimiento =
            new DateTime(
                (string) $resultado['fecha_nacimiento']
            );

        $hoy =
            new DateTime();

        $edad =
            $hoy->diff(
                $fechaNacimiento
            )->y;

    } catch (Throwable $error) {

        $edad = null;

    }

}


/* =====================================================
   FORMATEAR FECHA
===================================================== */

function formatearFechaFicha(
    ?string $fecha,
    bool $conHora = true
): string {

    if ($fecha === null || $fecha === '') {

        return 'No disponible';

    }

    $marcaTiempo = strtotime($fecha);

    if ($marcaTiempo === false) {

        return $fecha;

    }

    return $conHora
        ? date('d/m/Y H:i', $marcaTiempo)
        : date('d/m/Y', $marcaTiempo);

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
        Ficha de resultado
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=7"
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


    <section class="contenido-admin">

        <header class="cabecera-admin">

            <div>

                <p class="texto-bienvenida">
                    Detalle del cuestionario
                </p>

                <h1>
                    Ficha de resultado
                </h1>

                <p class="subtitulo-seccion-admin">

                    Resultado número
                    #<?= (int) $resultado['id'] ?>

                </p>

            </div>


            <a
                href="resultados.php"
                class="boton-ver-juego"
            >
                Volver a resultados
            </a>

        </header>


        <section class="cabecera-ficha-admin">

            <div class="datos-principales-ficha">

                <span class="etiqueta-ficha-admin">
                    Participante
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
                        <?= htmlspecialchars(
                            $modalidad,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            formatearFechaFicha(
                                (string) $resultado['fecha']
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                </div>

            </div>


            <div class="resultado-principal-ficha">

                <span>
                    Perfil predominante
                </span>

                <strong>

                    <?= htmlspecialchars(
                        $nombrePerfil,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </strong>

            </div>

        </section>


        <section class="rejilla-ficha-admin">

            <article class="tarjeta-avatar-ficha">

                <?php if ($rutaAvatar !== ''): ?>

                    <img
                        src="<?= htmlspecialchars(
                            $rutaAvatar,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="Avatar de <?= htmlspecialchars(
                            $nombrePerfil,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                <?php else: ?>

                    <div class="avatar-no-disponible">
                        Sin avatar
                    </div>

                <?php endif; ?>

            </article>


            <article class="tarjeta-datos-ficha">

                <h3>
                    Datos del participante
                </h3>

                <dl class="lista-datos-ficha">

                    <div>

                        <dt>
                            Nombre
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
                                    $resultado['documento']
                                    ?: 'No indicado'
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </dd>

                    </div>


                    <div>

                        <dt>
                            Nacimiento
                        </dt>

                        <dd>

                            <?= htmlspecialchars(
                                formatearFechaFicha(
                                    $resultado['fecha_nacimiento']
                                        ? (string) $resultado['fecha_nacimiento']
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
                            Correo
                        </dt>

                        <dd>
                            <?= htmlspecialchars(
                                (string) (
                                    $resultado['email']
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
                                    $resultado['telefono']
                                    ?: 'No indicado'
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </dd>

                    </div>


                    <div>

                        <dt>
                            Consentimiento
                        </dt>

                        <dd>
                            <?= htmlspecialchars(
                                formatearFechaFicha(
                                    $resultado['fecha_aceptacion']
                                        ? (string) $resultado['fecha_aceptacion']
                                        : null
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </dd>

                    </div>

                </dl>

            </article>

        </section>


        <section class="seccion-puntuaciones-ficha">

            <div class="cabecera-puntuaciones-ficha">

                <div>

                    <span class="etiqueta-ficha-admin">
                        Distribución
                    </span>

                    <h2>
                        Puntuaciones del cuestionario
                    </h2>

                </div>


                <div class="puntuacion-destacada-ficha">

                    <span>
                        Puntuación predominante
                    </span>

                    <strong>
                        <?= $puntuacionMaxima ?>
                    </strong>

                </div>

            </div>


            <div class="lista-puntuaciones-ficha">

                <?php foreach ($puntuaciones as $perfil => $puntuacion): ?>

                    <?php

                    $porcentaje =
                        $puntuacionMaxima > 0
                            ? (
                                $puntuacion
                                /
                                $puntuacionMaxima
                            ) * 100
                            : 0;

                    ?>

                    <div class="fila-puntuacion-ficha">

                        <div class="texto-puntuacion-ficha">

                            <span>
                                <?= htmlspecialchars(
                                    $perfil,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </span>

                            <strong>
                                <?= $puntuacion ?>
                            </strong>

                        </div>


                        <div class="barra-puntuacion-ficha">

                            <span
                                style="width: <?= number_format(
                                    $porcentaje,
                                    2,
                                    '.',
                                    ''
                                ) ?>%;"
                            ></span>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </section>

</main>

</body>

</html>