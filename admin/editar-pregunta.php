<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   TOKEN DE SEGURIDAD
===================================================== */

if (
    !isset($_SESSION['csrf_editar_pregunta'])
    ||
    !is_string($_SESSION['csrf_editar_pregunta'])
) {

    $_SESSION['csrf_editar_pregunta'] =
        bin2hex(random_bytes(32));

}

$tokenCsrf =
    $_SESSION['csrf_editar_pregunta'];


/* =====================================================
   OBTENER ID
===================================================== */

$idPregunta =
    isset($_GET['id'])
        ? (int) $_GET['id']
        : 0;


if ($idPregunta <= 0) {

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
        'id' => $idPregunta
    ]
);

$pregunta =
    $consultaPregunta->fetch();


if (!$pregunta) {

    header('Location: preguntas.php');
    exit;

}


/* =====================================================
   CONSULTAR RUBROS
===================================================== */

$consultaRubros =
    $pdo->query(
        '
            SELECT DISTINCT rubro

            FROM preguntas

            WHERE
                rubro IS NOT NULL
                AND TRIM(rubro) <> ""

            ORDER BY rubro ASC
        '
    );

$rubros =
    $consultaRubros->fetchAll(
        PDO::FETCH_COLUMN
    );


$rubroActual =
    trim(
        (string) (
            $pregunta['rubro']
            ?? ''
        )
    );


if (
    $rubroActual !== ''
    &&
    !in_array(
        $rubroActual,
        $rubros,
        true
    )
) {

    $rubros[] =
        $rubroActual;

    sort($rubros);

}


/* =====================================================
   MENSAJE DE ERROR
===================================================== */

$mensajeError =
    isset($_SESSION['error_editar_pregunta'])
        ? (string) $_SESSION['error_editar_pregunta']
        : '';

unset($_SESSION['error_editar_pregunta']);


/* =====================================================
   DATOS ANTERIORES DEL FORMULARIO
===================================================== */

$datosAnteriores =
    isset($_SESSION['datos_editar_pregunta'])
    &&
    is_array($_SESSION['datos_editar_pregunta'])
        ? $_SESSION['datos_editar_pregunta']
        : [];

unset($_SESSION['datos_editar_pregunta']);


function valorCampoPregunta(
    array $datosAnteriores,
    array $pregunta,
    string $campo
): string {

    if (array_key_exists($campo, $datosAnteriores)) {

        return (string) $datosAnteriores[$campo];

    }


    return (string) (
        $pregunta[$campo]
        ?? ''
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
        Editar pregunta | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
    >

    <link
        rel="stylesheet"
        href="../css/editar-pregunta-admin.css?v=1"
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
                    Editar pregunta
                </h1>

                <p class="subtitulo-seccion-admin">

                    Modifica el enunciado y las respuestas
                    asociadas a cada perfil.

                </p>

            </div>


            <a
                href="preguntas.php"
                class="boton-ver-juego"
            >
                Volver a preguntas
            </a>

        </header>


        <?php if ($mensajeError !== ''): ?>

            <div class="mensaje-error-edicion">

                <strong>
                    No se han podido guardar los cambios
                </strong>

                <p>

                    <?= htmlspecialchars(
                        $mensajeError,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

            </div>

        <?php endif; ?>


        <section class="cabecera-editar-pregunta">

            <div>

                <span>
                    Pregunta seleccionada
                </span>

                <h2>

                    Pregunta

                    <?= htmlspecialchars(
                        (string) (
                            $pregunta['numero']
                            ?? $pregunta['id']
                        ),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h2>

                <p>

                    ID interno:

                    #<?= (int) $pregunta['id'] ?>

                </p>

            </div>


            <span class="rubro-edicion-pregunta">

                <?= htmlspecialchars(
                    $rubroActual !== ''
                        ? $rubroActual
                        : 'Sin rubro',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </span>

        </section>


        <form
            method="POST"
            action="guardar-edicion-pregunta.php"
            class="formulario-editar-pregunta"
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


            <section class="panel-datos-pregunta">

                <header class="titulo-panel-edicion">

                    <span>
                        ❧
                    </span>

                    <div>

                        <h2>
                            Datos principales
                        </h2>

                        <p>
                            Número, rubro y enunciado de la pregunta.
                        </p>

                    </div>

                </header>


                <div class="contenido-panel-edicion">

                    <div class="fila-datos-principales">

                        <div class="campo-editar-pregunta">

                            <label for="numero">
                                Número
                            </label>

                            <input
                                type="number"
                                id="numero"
                                name="numero"
                                min="1"
                                value="<?= htmlspecialchars(
                                    valorCampoPregunta(
                                        $datosAnteriores,
                                        $pregunta,
                                        'numero'
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                required
                            >

                        </div>


                        <div class="campo-editar-pregunta">

                            <label for="rubro">
                                Rubro
                            </label>

                            <select
                                id="rubro"
                                name="rubro"
                                required
                            >

                                <option value="">
                                    Selecciona un rubro
                                </option>

                                <?php

                                $rubroSeleccionado =
                                    valorCampoPregunta(
                                        $datosAnteriores,
                                        $pregunta,
                                        'rubro'
                                    );

                                ?>

                                <?php foreach ($rubros as $rubro): ?>

                                    <option
                                        value="<?= htmlspecialchars(
                                            (string) $rubro,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        <?= $rubroSeleccionado === (string) $rubro
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >

                                        <?= htmlspecialchars(
                                            (string) $rubro,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>


                    <div class="campo-editar-pregunta">

                        <label for="texto">
                            Enunciado
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            rows="4"
                            required
                        ><?= htmlspecialchars(
                            valorCampoPregunta(
                                $datosAnteriores,
                                $pregunta,
                                'texto'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </div>

                </div>

            </section>


            <section class="panel-respuestas-edicion">

                <header class="titulo-panel-edicion">

                    <span>
                        ❧
                    </span>

                    <div>

                        <h2>
                            Respuestas por personalidad
                        </h2>

                        <p>
                            Cada respuesta debe corresponder
                            con el perfil indicado.
                        </p>

                    </div>

                </header>


                <div class="rejilla-respuestas-edicion">

                    <article class="tarjeta-respuesta-edicion">

                        <div class="cabecera-respuesta-edicion">

                            <img
                                src="../assets/imagenes/resultado/avatar-psorica.png"
                                alt="Avatar Psórica"
                            >

                            <div>

                                <span>
                                    Perfil
                                </span>

                                <h3>
                                    Psórica
                                </h3>

                            </div>

                        </div>

                        <label for="psorica">
                            Respuesta psórica
                        </label>

                        <textarea
                            id="psorica"
                            name="psorica"
                            rows="5"
                            required
                        ><?= htmlspecialchars(
                            valorCampoPregunta(
                                $datosAnteriores,
                                $pregunta,
                                'psorica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="tarjeta-respuesta-edicion">

                        <div class="cabecera-respuesta-edicion">

                            <img
                                src="../assets/imagenes/resultado/avatar-psycotica.png"
                                alt="Avatar Psicótica"
                            >

                            <div>

                                <span>
                                    Perfil
                                </span>

                                <h3>
                                    Psicótica
                                </h3>

                            </div>

                        </div>

                        <label for="psycotica">
                            Respuesta psicótica
                        </label>

                        <textarea
                            id="psycotica"
                            name="psycotica"
                            rows="5"
                            required
                        ><?= htmlspecialchars(
                            valorCampoPregunta(
                                $datosAnteriores,
                                $pregunta,
                                'psycotica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="tarjeta-respuesta-edicion">

                        <div class="cabecera-respuesta-edicion">

                            <img
                                src="../assets/imagenes/resultado/avatar-sifilitica.png"
                                alt="Avatar Sifilítica"
                            >

                            <div>

                                <span>
                                    Perfil
                                </span>

                                <h3>
                                    Sifilítica
                                </h3>

                            </div>

                        </div>

                        <label for="sifilitica">
                            Respuesta sifilítica
                        </label>

                        <textarea
                            id="sifilitica"
                            name="sifilitica"
                            rows="5"
                            required
                        ><?= htmlspecialchars(
                            valorCampoPregunta(
                                $datosAnteriores,
                                $pregunta,
                                'sifilitica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="tarjeta-respuesta-edicion">

                        <div class="cabecera-respuesta-edicion">

                            <img
                                src="../assets/imagenes/resultado/avatar-tuberculinica.png"
                                alt="Avatar Tuberculínica"
                            >

                            <div>

                                <span>
                                    Perfil
                                </span>

                                <h3>
                                    Tuberculínica
                                </h3>

                            </div>

                        </div>

                        <label for="tuberculinica">
                            Respuesta tuberculínica
                        </label>

                        <textarea
                            id="tuberculinica"
                            name="tuberculinica"
                            rows="5"
                            required
                        ><?= htmlspecialchars(
                            valorCampoPregunta(
                                $datosAnteriores,
                                $pregunta,
                                'tuberculinica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="
                        tarjeta-respuesta-edicion
                        tarjeta-respuesta-completa
                    ">

                        <div class="cabecera-respuesta-edicion">

                            <img
                                src="../assets/imagenes/resultado/avatar-carcinogenica.png"
                                alt="Avatar Carcinogénica"
                            >

                            <div>

                                <span>
                                    Perfil
                                </span>

                                <h3>
                                    Carcinogénica
                                </h3>

                            </div>

                        </div>

                        <label for="carcinogenica">
                            Respuesta carcinogénica
                        </label>

                        <textarea
                            id="carcinogenica"
                            name="carcinogenica"
                            rows="5"
                            required
                        ><?= htmlspecialchars(
                            valorCampoPregunta(
                                $datosAnteriores,
                                $pregunta,
                                'carcinogenica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>

                </div>

            </section>


            <footer class="acciones-formulario-edicion">

                <a
                    href="preguntas.php"
                    class="boton-cancelar-edicion"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="boton-guardar-edicion"
                >
                    Guardar cambios
                </button>

            </footer>

        </form>

    </section>

</main>

</body>

</html>