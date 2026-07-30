<?php

declare(strict_types=1);

session_start();


/* =====================================================
   COMPROBAR QUE EXISTE UN RESULTADO
===================================================== */

if (
    !isset($_SESSION['resultado']) ||
    !is_array($_SESSION['resultado'])
) {

    header('Location: index.php');
    exit;

}


/* =====================================================
   OBTENER LA CLAVE DEL RESULTADO
===================================================== */

$claveResultado = '';

if (
    isset($_SESSION['resultado']['clave']) &&
    is_string($_SESSION['resultado']['clave'])
) {

    $claveResultado =
        strtolower(
            trim(
                $_SESSION['resultado']['clave']
            )
        );

} elseif (
    isset($_SESSION['resultado']['resultado']) &&
    is_string($_SESSION['resultado']['resultado'])
) {

    $claveResultado =
        strtolower(
            trim(
                $_SESSION['resultado']['resultado']
            )
        );

} elseif (
    isset($_SESSION['resultado']['personalidad']) &&
    is_string($_SESSION['resultado']['personalidad'])
) {

    $claveResultado =
        strtolower(
            trim(
                $_SESSION['resultado']['personalidad']
            )
        );

}


/* =====================================================
   NORMALIZAR POSIBLES VARIANTES
===================================================== */

$equivalencias = [

    'psórica' =>
        'psorica',

    'psorica' =>
        'psorica',

    'psicótica' =>
        'psycotica',

    'psicotica' =>
        'psycotica',

    'psycótica' =>
        'psycotica',

    'psycotica' =>
        'psycotica',

    'sifilítica' =>
        'sifilitica',

    'sifilitica' =>
        'sifilitica',

    'tuberculínica' =>
        'tuberculinica',

    'tuberculinica' =>
        'tuberculinica',

    'carcinogénica' =>
        'carcinogenica',

    'carcinogenica' =>
        'carcinogenica'

];


if (
    isset(
        $equivalencias[$claveResultado]
    )
) {

    $claveResultado =
        $equivalencias[$claveResultado];

}


/* =====================================================
   INFORMACIÓN DE LAS PERSONALIDADES
===================================================== */

$personalidades = [

    'psorica' => [

        'nombre' =>
            'PSÓRICA',

        'imagen' =>
            'assets/imagenes/resultado/avatar-psorica.png',

        'descripcion' =>
            'Tu personalidad refleja una naturaleza sensible, activa y en constante búsqueda de equilibrio. Tiendes a observar profundamente lo que ocurre a tu alrededor y a reaccionar con intensidad ante los cambios.',

        'descripcion_secundaria' =>
            'Tu forma de sentir puede impulsarte a explorar, comprender y mejorar. El reto está en encontrar momentos de calma y seguridad que te permitan canalizar toda esa energía interior.'

    ],


    'psycotica' => [

        'nombre' =>
            'PSICÓTICA',

        'imagen' =>
            'assets/imagenes/resultado/avatar-psycotica.png',

        'descripcion' =>
            'Tu personalidad muestra una tendencia a proteger, controlar y mantener bajo dominio aquello que consideras importante. Puedes vivir tus emociones con profundidad, aunque no siempre las expreses abiertamente.',

        'descripcion_secundaria' =>
            'Tu perseverancia y tu capacidad para sostener situaciones complejas son grandes fortalezas. El equilibrio aparece cuando permites que las emociones fluyan sin necesidad de controlarlo todo.'

    ],


    'sifilitica' => [

        'nombre' =>
            'SIFILÍTICA',

        'imagen' =>
            'assets/imagenes/resultado/avatar-sifilitica.png',

        'descripcion' =>
            'Tu personalidad se caracteriza por una gran intensidad emocional y una necesidad profunda de transformación. No sueles conformarte con respuestas superficiales y puedes experimentar los cambios de forma muy marcada.',

        'descripcion_secundaria' =>
            'Posees una enorme capacidad para romper con aquello que ya no funciona y comenzar de nuevo. Tu reto consiste en transformar esa intensidad en una fuerza constructiva.'

    ],


    'tuberculinica' => [

        'nombre' =>
            'TUBERCULÍNICA',

        'imagen' =>
            'assets/imagenes/resultado/avatar-tuberculinica.png',

        'descripcion' =>
            'Tu personalidad refleja una fuerte necesidad de movimiento, libertad y renovación. La rutina puede resultarte pesada y buscas experiencias que te permitan sentirte vivo, inspirado y en constante evolución.',

        'descripcion_secundaria' =>
            'Tu curiosidad y tu capacidad de adaptación te ayudan a descubrir nuevos caminos. El equilibrio se encuentra al combinar esa necesidad de cambio con una base estable.'

    ],


    'carcinogenica' => [

        'nombre' =>
            'CARCINOGÉNICA',

        'imagen' =>
            'assets/imagenes/resultado/avatar-carcinogenica.png',

        'descripcion' =>
            'Tu personalidad muestra sensibilidad, responsabilidad y una gran necesidad de hacer las cosas correctamente. Sueles cuidar mucho de los demás y puedes exigirte más de lo que realmente necesitas.',

        'descripcion_secundaria' =>
            'Tu capacidad de compromiso y empatía es una gran fortaleza. El reto está en permitirte descansar, poner límites y aceptar que no todo tiene que ser perfecto.'

    ]

];


/* =====================================================
   COMPROBAR QUE EL RESULTADO ES VÁLIDO
===================================================== */

if (
    !isset(
        $personalidades[$claveResultado]
    )
) {

    header('Location: index.php');
    exit;

}


/* =====================================================
   DATOS QUE SE MOSTRARÁN
===================================================== */

$personalidad =
    $personalidades[$claveResultado];

$nombreResultado =
    $personalidad['nombre'];

$imagenResultado =
    $personalidad['imagen'];

$descripcionResultado =
    $personalidad['descripcion'];

$descripcionSecundaria =
    $personalidad['descripcion_secundaria'];


/* =====================================================
   INFORMACIÓN DE PARTICIPACIÓN
===================================================== */

$modalidad =
    isset($_SESSION['modalidad_participacion'])
        ? (string) $_SESSION['modalidad_participacion']
        : '';


$codigoAnonimo =
    isset($_SESSION['codigo_anonimo'])
        ? (string) $_SESSION['codigo_anonimo']
        : '';


$nombrePaciente = '';

if (
    isset($_SESSION['paciente_temporal']) &&
    is_array($_SESSION['paciente_temporal'])
) {

    $nombre =
        isset($_SESSION['paciente_temporal']['nombre'])
            ? trim(
                (string)
                $_SESSION['paciente_temporal']['nombre']
            )
            : '';

    $apellidos =
        isset($_SESSION['paciente_temporal']['apellidos'])
            ? trim(
                (string)
                $_SESSION['paciente_temporal']['apellidos']
            )
            : '';

    $nombrePaciente =
        trim(
            $nombre . ' ' . $apellidos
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
        Resultado | Juego de la Homeopatía
    </title>

    <link
        rel="stylesheet"
        href="css/resultado.css?v=8"
    >

</head>

<body>

<main class="pagina-resultado">

    <section class="tarjeta-resultado">

        <!-- =================================================
             CABECERA
        ================================================== -->

        <header class="cabecera-resultado">

            <p class="etiqueta-resultado">
                TU PERSONALIDAD PREDOMINANTE ES
            </p>

            <h1>

                <?= htmlspecialchars(
                    $nombreResultado,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </h1>

            <div class="separador-resultado">

                <span></span>

                <b>❧</b>

                <span></span>

            </div>

        </header>


        <!-- =================================================
             RESULTADO
        ================================================== -->

        <div class="contenido-resultado">

            <!-- Avatar -->

            <div class="zona-avatar">

                <div class="marco-avatar">

                    <img
                        src="<?= htmlspecialchars(
                            $imagenResultado,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="Avatar de la personalidad <?= htmlspecialchars(
                            $nombreResultado,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                </div>

            </div>


            <!-- Descripción -->

            <article class="zona-descripcion">

                <div class="adorno-descripcion">
                    ✦
                </div>

                <p class="descripcion-principal">

                    <?= htmlspecialchars(
                        $descripcionResultado,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p class="descripcion-secundaria">

                    <?= htmlspecialchars(
                        $descripcionSecundaria,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <div class="adorno-final">
                    ❧
                </div>

            </article>

        </div>


        <!-- =================================================
             INFORMACIÓN DE PARTICIPACIÓN
        ================================================== -->

        <?php if (
            $modalidad === 'anonima' &&
            $codigoAnonimo !== ''
        ): ?>

            <div class="informacion-participacion">

                <span>
                    Participación anónima
                </span>

                <strong>

                    Código:

                    <?= htmlspecialchars(
                        $codigoAnonimo,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </strong>

            </div>

        <?php elseif (
            $modalidad === 'identificada'
        ): ?>

            <div class="informacion-participacion">

                <?php if ($nombrePaciente !== ''): ?>

                    <span>
                        Resultado asociado a:
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $nombrePaciente,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </strong>

                <?php else: ?>

                    <span>
                        Resultado asociado a la ficha del paciente
                    </span>

                <?php endif; ?>

            </div>

        <?php endif; ?>


        <!-- =================================================
             BOTONES
        ================================================== -->

        <div class="acciones-resultado">

            <a
                class="
                    boton-resultado
                    boton-repetir
                "
                href="php/reiniciarJuego.php"
            >

                <span class="icono-boton">
                    ↻
                </span>

                <span>
                    REPETIR CUESTIONARIO
                </span>

            </a>


            <a
                class="
                    boton-resultado
                    boton-nueva-participacion
                "
                href="php/nuevaParticipacion.php"
            >

                <span class="icono-boton">
                    ◌
                </span>

                <span>
                    NUEVA PARTICIPACIÓN
                </span>

            </a>


            <a
                class="
                    boton-resultado
                    boton-inicio
                "
                href="index.php"
            >

                <span class="icono-boton">
                    ⌂
                </span>

                <span>
                    MENÚ PRINCIPAL
                </span>

            </a>

        </div>

    </section>

</main>

</body>

</html>