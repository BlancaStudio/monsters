<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   OBTENER ID
===================================================== */

$idPregunta =
    isset($_GET['id'])
        ? (int) $_GET['id']
        : 0;


if ($idPregunta <= 0) {

    $_SESSION['mensaje_error_preguntas'] =
        'La pregunta seleccionada no es válida.';

    header('Location: preguntas.php');
    exit;

}


/* =====================================================
   CONSULTAR PREGUNTA
===================================================== */

$consultaPregunta =
    $pdo->prepare(
        '
            SELECT
                id,
                numero,
                rubro,
                texto,
                psorica,
                psycotica,
                sifilitica,
                tuberculinica,
                carcinogenica

            FROM preguntas

            WHERE id = :id

            LIMIT 1
        '
    );

$consultaPregunta->execute(
    [
        'id' =>
            $idPregunta
    ]
);

$pregunta =
    $consultaPregunta->fetch(PDO::FETCH_ASSOC);


if (!$pregunta) {

    $_SESSION['mensaje_error_preguntas'] =
        'La pregunta que intentas eliminar no existe.';

    header('Location: preguntas.php');
    exit;

}


/* =====================================================
   CREAR TOKEN CSRF
===================================================== */

if (
    !isset($_SESSION['csrf_eliminar_pregunta'])
    ||
    !is_string($_SESSION['csrf_eliminar_pregunta'])
) {

    $_SESSION['csrf_eliminar_pregunta'] =
        bin2hex(random_bytes(32));

}

$tokenCsrf =
    $_SESSION['csrf_eliminar_pregunta'];


/* =====================================================
   DATOS PARA MOSTRAR
===================================================== */

$numeroPregunta =
    $pregunta['numero'] !== null
        ? (int) $pregunta['numero']
        : (int) $pregunta['id'];


$respuestas = [

    [
        'nombre' =>
            'Psórica',

        'avatar' =>
            '../assets/imagenes/resultado/avatar-psorica.png',

        'texto' =>
            (string) $pregunta['psorica']
    ],

    [
        'nombre' =>
            'Psicótica',

        'avatar' =>
            '../assets/imagenes/resultado/avatar-psycotica.png',

        'texto' =>
            (string) $pregunta['psycotica']
    ],

    [
        'nombre' =>
            'Sifilítica',

        'avatar' =>
            '../assets/imagenes/resultado/avatar-sifilitica.png',

        'texto' =>
            (string) $pregunta['sifilitica']
    ],

    [
        'nombre' =>
            'Tuberculínica',

        'avatar' =>
            '../assets/imagenes/resultado/avatar-tuberculinica.png',

        'texto' =>
            (string) $pregunta['tuberculinica']
    ],

    [
        'nombre' =>
            'Carcinogénica',

        'avatar' =>
            '../assets/imagenes/resultado/avatar-carcinogenica.png',

        'texto' =>
            (string) $pregunta['carcinogenica']
    ]

];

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
        Eliminar pregunta | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
    >

    <link
        rel="stylesheet"
        href="../css/eliminar-pregunta-admin.css?v=1"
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
                class="enlace-admin activo"
            >
                Preguntas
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
                    Gestión del cuestionario
                </p>

                <h1>
                    Eliminar pregunta
                </h1>

                <p class="subtitulo-seccion-admin">
                    Revisa cuidadosamente la información antes de continuar.
                </p>

            </div>


            <a
                href="preguntas.php"
                class="boton-volver-eliminar"
            >
                Volver a preguntas
            </a>

        </header>


        <section class="advertencia-eliminacion">

            <div class="icono-advertencia-eliminacion">
                !
            </div>

            <div>

                <span>
                    Acción irreversible
                </span>

                <h2>
                    Esta pregunta se eliminará definitivamente
                </h2>

                <p>
                    Una vez confirmada la eliminación, la pregunta y sus cinco
                    respuestas desaparecerán de la base de datos.
                </p>

            </div>

        </section>


        <section class="resumen-pregunta-eliminar">

            <header class="cabecera-resumen-eliminar">

                <div>

                    <span>
                        Pregunta seleccionada
                    </span>

                    <h2>
                        Pregunta <?= $numeroPregunta ?>
                    </h2>

                </div>


                <span class="rubro-eliminar">

                    <?= htmlspecialchars(
                        (string) $pregunta['rubro'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </header>


            <div class="enunciado-eliminar">

                <span>
                    Enunciado
                </span>

                <p>

                    <?= nl2br(
                        htmlspecialchars(
                            (string) $pregunta['texto'],
                            ENT_QUOTES,
                            'UTF-8'
                        )
                    ) ?>

                </p>

            </div>


            <div class="respuestas-eliminar">

                <?php foreach ($respuestas as $respuesta): ?>

                    <article class="respuesta-eliminar">

                        <img
                            src="<?= htmlspecialchars(
                                $respuesta['avatar'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            alt="<?= htmlspecialchars(
                                $respuesta['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                        <div>

                            <strong>

                                <?= htmlspecialchars(
                                    $respuesta['nombre'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </strong>

                            <p>

                                <?= nl2br(
                                    htmlspecialchars(
                                        $respuesta['texto'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                ) ?>

                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <section class="confirmacion-eliminar">

            <div>

                <span>
                    Confirmación
                </span>

                <h2>
                    ¿Quieres eliminar esta pregunta?
                </h2>

                <p>
                    Comprueba que has seleccionado la pregunta correcta.
                </p>

            </div>


            <form
                method="POST"
                action="borrar-pregunta.php"
                class="formulario-eliminar-pregunta"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $pregunta['id'] ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $tokenCsrf,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <a
                    href="preguntas.php"
                    class="boton-cancelar-eliminacion"
                >
                    Cancelar
                </a>


                <button
                    type="submit"
                    class="boton-confirmar-eliminacion"
                >
                    Eliminar definitivamente
                </button>

            </form>

        </section>

    </section>

</main>

</body>

</html>