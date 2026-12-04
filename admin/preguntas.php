<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   CONFIGURACIÓN
===================================================== */

$preguntasPorPagina = 12;

$busqueda =
    isset($_GET['buscar'])
        ? trim((string) $_GET['buscar'])
        : '';

$rubroSeleccionado =
    isset($_GET['rubro'])
        ? trim((string) $_GET['rubro'])
        : '';

$paginaActual =
    isset($_GET['pagina'])
        ? max(1, (int) $_GET['pagina'])
        : 1;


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
   CONSTRUIR FILTROS
===================================================== */

$condiciones = [];
$parametros = [];


if ($busqueda !== '') {

    $condiciones[] = '
        (
            preguntas.texto LIKE :busqueda_texto
            OR preguntas.rubro LIKE :busqueda_rubro
            OR preguntas.psorica LIKE :busqueda_psorica
            OR preguntas.psycotica LIKE :busqueda_psycotica
            OR preguntas.sifilitica LIKE :busqueda_sifilitica
            OR preguntas.tuberculinica LIKE :busqueda_tuberculinica
            OR preguntas.carcinogenica LIKE :busqueda_carcinogenica
        )
    ';

    $valorBusqueda =
        '%' . $busqueda . '%';

    $parametros['busqueda_texto'] =
        $valorBusqueda;

    $parametros['busqueda_rubro'] =
        $valorBusqueda;

    $parametros['busqueda_psorica'] =
        $valorBusqueda;

    $parametros['busqueda_psycotica'] =
        $valorBusqueda;

    $parametros['busqueda_sifilitica'] =
        $valorBusqueda;

    $parametros['busqueda_tuberculinica'] =
        $valorBusqueda;

    $parametros['busqueda_carcinogenica'] =
        $valorBusqueda;

}


if ($rubroSeleccionado !== '') {

    $condiciones[] =
        'preguntas.rubro = :rubro';

    $parametros['rubro'] =
        $rubroSeleccionado;

}


$sqlWhere =
    !empty($condiciones)
        ? 'WHERE ' . implode(' AND ', $condiciones)
        : '';


/* =====================================================
   CONTAR PREGUNTAS
===================================================== */

$consultaTotal =
    $pdo->prepare(
        '
            SELECT COUNT(*)

            FROM preguntas

            ' . $sqlWhere
    );

$consultaTotal->execute($parametros);

$totalPreguntas =
    (int) $consultaTotal->fetchColumn();


/* =====================================================
   PAGINACIÓN
===================================================== */

$totalPaginas =
    max(
        1,
        (int) ceil(
            $totalPreguntas
            /
            $preguntasPorPagina
        )
    );


if ($paginaActual > $totalPaginas) {

    $paginaActual =
        $totalPaginas;

}


$desplazamiento =
    ($paginaActual - 1)
    *
    $preguntasPorPagina;


/* =====================================================
   CONSULTAR PREGUNTAS
===================================================== */

$sqlPreguntas = '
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

    ' . $sqlWhere . '

    ORDER BY
        CASE
            WHEN numero IS NULL THEN 1
            ELSE 0
        END,
        numero ASC,
        id ASC

    LIMIT :limite
    OFFSET :desplazamiento
';


$consultaPreguntas =
    $pdo->prepare($sqlPreguntas);


foreach ($parametros as $clave => $valor) {

    $consultaPreguntas->bindValue(
        ':' . $clave,
        $valor,
        PDO::PARAM_STR
    );

}


$consultaPreguntas->bindValue(
    ':limite',
    $preguntasPorPagina,
    PDO::PARAM_INT
);

$consultaPreguntas->bindValue(
    ':desplazamiento',
    $desplazamiento,
    PDO::PARAM_INT
);

$consultaPreguntas->execute();

$preguntas =
    $consultaPreguntas->fetchAll();


/* =====================================================
   TOTAL GENERAL
===================================================== */

$consultaTotalGeneral =
    $pdo->query(
        '
            SELECT COUNT(*)
            FROM preguntas
        '
    );

$totalPreguntasGeneral =
    (int) $consultaTotalGeneral->fetchColumn();


/* =====================================================
   AVATARES
===================================================== */

$avatares = [

    'psorica' =>
        '../assets/imagenes/resultado/avatar-psorica.png',

    'psycotica' =>
        '../assets/imagenes/resultado/avatar-psycotica.png',

    'sifilitica' =>
        '../assets/imagenes/resultado/avatar-sifilitica.png',

    'tuberculinica' =>
        '../assets/imagenes/resultado/avatar-tuberculinica.png',

    'carcinogenica' =>
        '../assets/imagenes/resultado/avatar-carcinogenica.png'

];


/* =====================================================
   FUNCIÓN PARA CREAR URL DE PAGINACIÓN
===================================================== */

function crearUrlPaginaPreguntas(
    int $pagina,
    string $busqueda,
    string $rubro
): string {

    $parametros = [
        'pagina' => $pagina
    ];


    if ($busqueda !== '') {

        $parametros['buscar'] =
            $busqueda;

    }


    if ($rubro !== '') {

        $parametros['rubro'] =
            $rubro;

    }


    return
        'preguntas.php?'
        .
        http_build_query($parametros);

}


/* =====================================================
   FUNCIÓN DE TEXTO SEGURO
===================================================== */

function mostrarTextoPregunta(
    mixed $valor
): string {

    $texto =
        trim((string) ($valor ?? ''));


    return $texto !== ''
        ? $texto
        : 'Respuesta no indicada';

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
        Preguntas | Panel de administración
    </title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=9"
    >

    <link
        rel="stylesheet"
        href="../css/preguntas-admin.css?v=1"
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
                    Preguntas
                </h1>

                <p class="subtitulo-seccion-admin">
                    Consulta y administra las preguntas
                    y sus respuestas asociadas.
                </p>

            </div>


            <a
                href="nueva-pregunta.php"
                class="boton-nueva-pregunta-admin"
            >
                <span>＋</span>
                Nueva pregunta
            </a>

        </header>


        <section class="resumen-preguntas-admin">

            <article class="dato-preguntas-admin">

                <span>
                    Preguntas totales
                </span>

                <strong>
                    <?= $totalPreguntasGeneral ?>
                </strong>

            </article>


            <article class="dato-preguntas-admin">

                <span>
                    Resultados encontrados
                </span>

                <strong>
                    <?= $totalPreguntas ?>
                </strong>

            </article>


            <article class="dato-preguntas-admin">

                <span>
                    Rubros disponibles
                </span>

                <strong>
                    <?= count($rubros) ?>
                </strong>

            </article>

        </section>


        <section class="filtros-preguntas-admin">

            <form
                method="GET"
                action="preguntas.php"
                class="formulario-filtros-preguntas"
            >

                <div class="campo-filtro-preguntas campo-buscador-preguntas">

                    <label for="buscar">
                        Buscar
                    </label>

                    <input
                        type="search"
                        id="buscar"
                        name="buscar"
                        value="<?= htmlspecialchars(
                            $busqueda,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        placeholder="Pregunta, respuesta o rubro"
                    >

                </div>


                <div class="campo-filtro-preguntas">

                    <label for="rubro">
                        Rubro
                    </label>

                    <select
                        id="rubro"
                        name="rubro"
                    >

                        <option value="">
                            Todos los rubros
                        </option>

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


                <button
                    type="submit"
                    class="boton-filtrar-preguntas"
                >
                    Aplicar filtros
                </button>


                <?php if (
                    $busqueda !== ''
                    ||
                    $rubroSeleccionado !== ''
                ): ?>

                    <a
                        href="preguntas.php"
                        class="boton-limpiar-preguntas"
                    >
                        Limpiar
                    </a>

                <?php endif; ?>

            </form>

        </section>


        <?php if (empty($preguntas)): ?>

            <section class="sin-preguntas-admin">

                <span>
                    ❧
                </span>

                <h2>
                    No se han encontrado preguntas
                </h2>

                <p>
                    Prueba a modificar el texto
                    o el rubro seleccionado.
                </p>

            </section>

        <?php else: ?>

            <section class="rejilla-preguntas-admin">

                <?php foreach ($preguntas as $pregunta): ?>

                    <?php

                    $numeroPregunta =
                        $pregunta['numero'] !== null
                            ? (int) $pregunta['numero']
                            : (int) $pregunta['id'];

                    $respuestas = [

                        [
                            'clave' => 'psorica',
                            'nombre' => 'Psórica',
                            'texto' => mostrarTextoPregunta(
                                $pregunta['psorica']
                            )
                        ],

                        [
                            'clave' => 'psycotica',
                            'nombre' => 'Psicótica',
                            'texto' => mostrarTextoPregunta(
                                $pregunta['psycotica']
                            )
                        ],

                        [
                            'clave' => 'sifilitica',
                            'nombre' => 'Sifilítica',
                            'texto' => mostrarTextoPregunta(
                                $pregunta['sifilitica']
                            )
                        ],

                        [
                            'clave' => 'tuberculinica',
                            'nombre' => 'Tuberculínica',
                            'texto' => mostrarTextoPregunta(
                                $pregunta['tuberculinica']
                            )
                        ],

                        [
                            'clave' => 'carcinogenica',
                            'nombre' => 'Carcinogénica',
                            'texto' => mostrarTextoPregunta(
                                $pregunta['carcinogenica']
                            )
                        ]

                    ];

                    ?>

                    <article class="tarjeta-pregunta-admin">

                        <header class="cabecera-tarjeta-pregunta">

                            <div>

                                <span class="numero-pregunta-admin">

                                    Pregunta
                                    <?= $numeroPregunta ?>

                                </span>

                                <span class="rubro-pregunta-admin">

                                    <?= htmlspecialchars(
                                        mostrarTextoPregunta(
                                            $pregunta['rubro']
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                            </div>


                            <div class="acciones-pregunta-admin">

                                <a
                                    href="editar-pregunta.php?id=<?= (int) $pregunta['id'] ?>"
                                    class="accion-pregunta"
                                    title="Editar pregunta"
                                    aria-label="Editar pregunta <?= $numeroPregunta ?>"
                                >
                                    ✎
                                </a>

                                <a
                                    href="duplicar-pregunta.php?id=<?= (int) $pregunta['id'] ?>"
                                    class="accion-pregunta"
                                    title="Duplicar pregunta"
                                    aria-label="Duplicar pregunta <?= $numeroPregunta ?>"
                                >
                                    ◫
                                </a>

                                <a
                                    href="eliminar-pregunta.php?id=<?= (int) $pregunta['id'] ?>"
                                    class="accion-pregunta accion-eliminar"
                                    title="Eliminar pregunta"
                                    aria-label="Eliminar pregunta <?= $numeroPregunta ?>"
                                >
                                    🗑
                                </a>

                            </div>

                            </div>

                        </header>


                        <div class="texto-principal-pregunta">

                            <span>
                                Enunciado
                            </span>

                            <h2>

                                <?= nl2br(
                                    htmlspecialchars(
                                        mostrarTextoPregunta(
                                            $pregunta['texto']
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                ) ?>

                            </h2>

                        </div>


                        <div class="lista-respuestas-pregunta">

                            <?php foreach ($respuestas as $respuesta): ?>

                                <div class="respuesta-pregunta-admin">

                                    <div class="avatar-respuesta-pregunta">

                                        <img
                                            src="<?= htmlspecialchars(
                                                $avatares[$respuesta['clave']],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                            alt="<?= htmlspecialchars(
                                                $respuesta['nombre'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                    </div>


                                    <div class="contenido-respuesta-pregunta">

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

                                </div>

                            <?php endforeach; ?>

                        </div>


                        <footer class="pie-tarjeta-pregunta">

                            <span>
                                ID interno:
                                #<?= (int) $pregunta['id'] ?>
                            </span>

                            <span>
                                5 respuestas asociadas
                            </span>

                        </footer>

                    </article>

                <?php endforeach; ?>

            </section>


            <?php if ($totalPaginas > 1): ?>

                <nav
                    class="paginacion-preguntas-admin"
                    aria-label="Paginación de preguntas"
                >

                    <?php if ($paginaActual > 1): ?>

                        <a
                            href="<?= htmlspecialchars(
                                crearUrlPaginaPreguntas(
                                    $paginaActual - 1,
                                    $busqueda,
                                    $rubroSeleccionado
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            class="boton-pagina-anterior"
                        >
                            Anterior
                        </a>

                    <?php endif; ?>


                    <div class="numeros-paginacion-preguntas">

                        <?php

                        $paginaInicial =
                            max(
                                1,
                                $paginaActual - 2
                            );

                        $paginaFinal =
                            min(
                                $totalPaginas,
                                $paginaActual + 2
                            );

                        ?>


                        <?php for (
                            $pagina = $paginaInicial;
                            $pagina <= $paginaFinal;
                            $pagina++
                        ): ?>

                            <a
                                href="<?= htmlspecialchars(
                                    crearUrlPaginaPreguntas(
                                        $pagina,
                                        $busqueda,
                                        $rubroSeleccionado
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                class="
                                    numero-pagina-preguntas
                                    <?= $pagina === $paginaActual
                                        ? 'activo'
                                        : ''
                                    ?>
                                "
                            >
                                <?= $pagina ?>
                            </a>

                        <?php endfor; ?>

                    </div>


                    <?php if ($paginaActual < $totalPaginas): ?>

                        <a
                            href="<?= htmlspecialchars(
                                crearUrlPaginaPreguntas(
                                    $paginaActual + 1,
                                    $busqueda,
                                    $rubroSeleccionado
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            class="boton-pagina-siguiente"
                        >
                            Siguiente
                        </a>

                    <?php endif; ?>

                </nav>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</main>

</body>

</html>