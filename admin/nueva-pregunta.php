<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   TOKEN DE SEGURIDAD
===================================================== */

if (
    !isset($_SESSION['csrf_nueva_pregunta'])
    ||
    !is_string($_SESSION['csrf_nueva_pregunta'])
) {

    $_SESSION['csrf_nueva_pregunta'] =
        bin2hex(random_bytes(32));

}

$tokenCsrf =
    $_SESSION['csrf_nueva_pregunta'];


/* =====================================================
   CALCULAR SIGUIENTE NÚMERO
===================================================== */

$consultaSiguienteNumero =
    $pdo->query(
        '
            SELECT COALESCE(MAX(numero), 0) + 1
            FROM preguntas
        '
    );

$siguienteNumero =
    (int) $consultaSiguienteNumero->fetchColumn();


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


/* =====================================================
   RECUPERAR ERROR
===================================================== */

$mensajeError =
    isset($_SESSION['error_nueva_pregunta'])
        ? (string) $_SESSION['error_nueva_pregunta']
        : '';

unset($_SESSION['error_nueva_pregunta']);


/* =====================================================
   RECUPERAR DATOS ANTERIORES
===================================================== */

$datosAnteriores =
    isset($_SESSION['datos_nueva_pregunta'])
    &&
    is_array($_SESSION['datos_nueva_pregunta'])
        ? $_SESSION['datos_nueva_pregunta']
        : [];

unset($_SESSION['datos_nueva_pregunta']);


/* =====================================================
   FUNCIÓN PARA LOS CAMPOS
===================================================== */

function valorNuevaPregunta(
    array $datos,
    string $campo,
    string $valorPredeterminado = ''
): string {

    if (array_key_exists($campo, $datos)) {

        return (string) $datos[$campo];

    }

    return $valorPredeterminado;

}


$numeroFormulario =
    valorNuevaPregunta(
        $datosAnteriores,
        'numero',
        (string) $siguienteNumero
    );

$rubroFormulario =
    valorNuevaPregunta(
        $datosAnteriores,
        'rubro'
    );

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
        Nueva pregunta | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
    >

    <link
        rel="stylesheet"
        href="../css/nueva-pregunta-admin.css?v=1"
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
                    Nueva pregunta
                </h1>

                <p class="subtitulo-seccion-admin">
                    Añade un nuevo enunciado y las cinco respuestas
                    correspondientes a los perfiles.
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

            <div class="mensaje-error-nueva-pregunta">

                <strong>
                    No se ha podido crear la pregunta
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


        <section class="cabecera-nueva-pregunta">

            <div>

                <span>
                    Nueva entrada
                </span>

                <h2>
                    Pregunta <?= htmlspecialchars(
                        $numeroFormulario,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h2>

                <p>
                    El siguiente número disponible se ha asignado
                    automáticamente.
                </p>

            </div>


            <span class="estado-nueva-pregunta">
                Borrador
            </span>

        </section>


        <form
            method="POST"
            action="guardar-nueva-pregunta.php"
            class="formulario-nueva-pregunta"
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


            <section class="panel-nueva-pregunta">

                <header class="titulo-panel-nueva-pregunta">

                    <span>
                        ❧
                    </span>

                    <div>

                        <h2>
                            Datos principales
                        </h2>

                        <p>
                            Introduce el número, rubro y enunciado.
                        </p>

                    </div>

                </header>


                <div class="contenido-panel-nueva-pregunta">

                    <div class="fila-principal-nueva-pregunta">

                        <div class="campo-nueva-pregunta">

                            <label for="numero">
                                Número
                            </label>

                            <input
                                type="number"
                                id="numero"
                                name="numero"
                                min="1"
                                value="<?= htmlspecialchars(
                                    $numeroFormulario,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                required
                            >

                        </div>


                        <div class="campo-nueva-pregunta">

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

                                <?php foreach ($rubros as $rubro): ?>

                                    <option
                                        value="<?= htmlspecialchars(
                                            (string) $rubro,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        <?= $rubroFormulario === (string) $rubro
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


                    <div class="campo-nueva-pregunta">

                        <label for="texto">
                            Enunciado
                        </label>

                        <textarea
                            id="texto"
                            name="texto"
                            rows="4"
                            placeholder="Escribe aquí la nueva pregunta..."
                            required
                        ><?= htmlspecialchars(
                            valorNuevaPregunta(
                                $datosAnteriores,
                                'texto'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </div>

                </div>

            </section>


            <section class="panel-nueva-pregunta">

                <header class="titulo-panel-nueva-pregunta">

                    <span>
                        ❧
                    </span>

                    <div>

                        <h2>
                            Respuestas por personalidad
                        </h2>

                        <p>
                            Completa una respuesta para cada perfil.
                        </p>

                    </div>

                </header>


                <div class="rejilla-respuestas-nueva-pregunta">

                    <article class="tarjeta-respuesta-nueva">

                        <div class="cabecera-respuesta-nueva">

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
                            valorNuevaPregunta(
                                $datosAnteriores,
                                'psorica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="tarjeta-respuesta-nueva">

                        <div class="cabecera-respuesta-nueva">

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
                            valorNuevaPregunta(
                                $datosAnteriores,
                                'psycotica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="tarjeta-respuesta-nueva">

                        <div class="cabecera-respuesta-nueva">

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
                            valorNuevaPregunta(
                                $datosAnteriores,
                                'sifilitica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="tarjeta-respuesta-nueva">

                        <div class="cabecera-respuesta-nueva">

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
                            valorNuevaPregunta(
                                $datosAnteriores,
                                'tuberculinica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>


                    <article class="
                        tarjeta-respuesta-nueva
                        tarjeta-respuesta-nueva-completa
                    ">

                        <div class="cabecera-respuesta-nueva">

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
                            valorNuevaPregunta(
                                $datosAnteriores,
                                'carcinogenica'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?></textarea>

                    </article>

                </div>

            </section>


            <footer class="acciones-nueva-pregunta">

                <a
                    href="preguntas.php"
                    class="boton-cancelar-nueva"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="boton-crear-pregunta"
                >
                    Crear pregunta
                </button>

            </footer>

        </form>

    </section>

</main>

</body>

</html>