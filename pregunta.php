<?php

session_start();

require_once __DIR__ . '/php/conexion.php';


/* =====================================================
   DETECTAR EL TIPO DE CONEXIÓN
===================================================== */

$dbTipo = null;
$db = null;

if (isset($pdo) && $pdo instanceof PDO) {

    $dbTipo = 'pdo';
    $db = $pdo;

} elseif (isset($conexion) && $conexion instanceof mysqli) {

    $dbTipo = 'mysqli';
    $db = $conexion;
    $db->set_charset('utf8mb4');

} elseif (isset($conn) && $conn instanceof mysqli) {

    $dbTipo = 'mysqli';
    $db = $conn;
    $db->set_charset('utf8mb4');

} else {

    exit(
        'No se ha encontrado la conexión. ' .
        'Revisa el contenido de php/conexion.php.'
    );

}


/* =====================================================
   RECIBIR LA CATEGORÍA DESDE LA RULETA
===================================================== */

$categoriaRecibida = isset($_GET['categoria'])
    ? strtolower(trim($_GET['categoria']))
    : '';


/* =====================================================
   MAPA ENTRE EL JS Y LA BASE DE DATOS
===================================================== */

$mapaCategorias = [

    'mente' => 'MENTE',

    'sueno' => 'SUEÑO',

    'digestivo' => 'DIGESTIVO',

    'piel' => 'PIEL',

    'locomotor' => 'LOCOMOTOR',

    'genitalurinario' => 'GENITAL-URINARIO',

    'respiratorio' => 'RESPIRATORIO',

    'circulacion' => 'CIRCULACIÓN',

    'cabeza' => 'CABEZA/SENSORIAL',

    'general' => 'GENERAL',

    'antecedentes' => 'ANTECEDENTES'

];


/* =====================================================
   VALIDAR LA CATEGORÍA
===================================================== */

if (
    $categoriaRecibida === '' ||
    !array_key_exists($categoriaRecibida, $mapaCategorias)
) {

    header('Location: ruleta.php');
    exit;

}

$rubroBaseDatos = $mapaCategorias[$categoriaRecibida];


/* =====================================================
   CONSULTA ALEATORIA
===================================================== */

$sql = "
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
    WHERE rubro = ?
    ORDER BY RAND()
    LIMIT 1
";


/* =====================================================
   EJECUTAR CON PDO
===================================================== */

if ($dbTipo === 'pdo') {

    try {

        $consulta = $db->prepare($sql);

        $consulta->execute([
            $rubroBaseDatos
        ]);

        $pregunta = $consulta->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $error) {

        exit(
            'Error consultando la pregunta: ' .
            htmlspecialchars(
                $error->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            )
        );

    }


/* =====================================================
   EJECUTAR CON MYSQLI
===================================================== */

} else {

    $consulta = $db->prepare($sql);

    if (!$consulta) {

        exit(
            'Error preparando la consulta: ' .
            htmlspecialchars(
                $db->error,
                ENT_QUOTES,
                'UTF-8'
            )
        );

    }

    $consulta->bind_param(
        's',
        $rubroBaseDatos
    );

    $consulta->execute();

    $resultado = $consulta->get_result();

    $pregunta = $resultado->fetch_assoc();

    $consulta->close();

}


/* =====================================================
   COMPROBAR QUE EXISTE UNA PREGUNTA
===================================================== */

if (!$pregunta) {

    exit(
        'No hay preguntas guardadas para la categoría: ' .
        htmlspecialchars(
            $rubroBaseDatos,
            ENT_QUOTES,
            'UTF-8'
        )
    );

}


/* =====================================================
   PREPARAR LAS RESPUESTAS
===================================================== */

$respuestas = [

    [
        'personalidad' => 'psorica',
        'texto' => $pregunta['psorica']
    ],

    [
        'personalidad' => 'psycotica',
        'texto' => $pregunta['psycotica']
    ],

    [
        'personalidad' => 'sifilitica',
        'texto' => $pregunta['sifilitica']
    ],

    [
        'personalidad' => 'tuberculinica',
        'texto' => $pregunta['tuberculinica']
    ],

    [
        'personalidad' => 'carcinogenica',
        'texto' => $pregunta['carcinogenica']
    ]

];


/*
 * Las respuestas aparecen en distinto orden.
 */

shuffle($respuestas);


/* =====================================================
   GUARDAR LA PREGUNTA ACTUAL
===================================================== */

$_SESSION['pregunta_actual'] = (int) $pregunta['id'];

$_SESSION['categoria_actual'] = $categoriaRecibida;

$_SESSION['rubro_actual'] = $rubroBaseDatos;


/* =====================================================
   TURNO
===================================================== */

if (!isset($_SESSION['turno'])) {

    $_SESSION['turno'] = 1;

}

$turnoActual = (int) $_SESSION['turno'];

$totalTurnos = 22;


/* =====================================================
   FUNCIÓN PARA ESCAPAR TEXTO
===================================================== */

function escapar(string $texto): string
{
    return htmlspecialchars(
        $texto,
        ENT_QUOTES,
        'UTF-8'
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

    <title>Pregunta | Juego de la Homeopatía</title>

    <link
        rel="stylesheet"
        href="css/pregunta.css?v=30"
    >

    <script
        src="js/pregunta.js?v=30"
        defer
    ></script>

</head>

<body>

<main class="pagina-pregunta">

    <!-- =================================================
         FONDO
    ================================================== -->

    <img
        class="fondo-pregunta"
        src="assets/imagenes/ruleta/fondo-ruleta-nuevo.png?v=30"
        alt=""
        draggable="false"
    >


    <!-- =================================================
         LETRERO SUPERIOR
    ================================================== -->

    <img
        class="letrero-turno"
        src="assets/imagenes/ruleta/letrero-turno.png?v=30"
        alt="Turno actual"
        draggable="false"
    >


    <!-- =================================================
         BOTÓN INSTRUCCIONES
    ================================================== -->

    <a
        class="enlace-instrucciones"
        href="instrucciones.php"
        aria-label="Abrir instrucciones"
    >

        <img
            src="assets/imagenes/ruleta/boton-instrucciones.png?v=30"
            alt="Instrucciones"
            draggable="false"
        >

    </a>


    <!-- =================================================
         PANEL BASE
    ================================================== -->

    <img
        class="panel-pregunta-respuestas"
        src="assets/imagenes/ruleta/preguntayrespuestas.png?v=30"
        alt=""
        draggable="false"
    >


    <!-- =================================================
         NOMBRE DEL RUBRO
    ================================================== -->

    <div class="nombre-rubro">

        <?= escapar($pregunta['rubro']) ?>

    </div>


    <!-- =================================================
         TEXTO DE LA PREGUNTA
    ================================================== -->

    <div class="texto-pregunta">

        <?= escapar($pregunta['texto']) ?>

    </div>


    <!-- =================================================
         RESPUESTAS
    ================================================== -->

    <form
        id="formularioPregunta"
        class="formulario-respuestas"
        action="php/guardarRespuestas.php"
        method="POST"
    >

        <input
            type="hidden"
            name="pregunta_id"
            value="<?= (int) $pregunta['id'] ?>"
        >

        <input
            type="hidden"
            name="categoria"
            value="<?= escapar($categoriaRecibida) ?>"
        >


        <?php foreach ($respuestas as $indice => $respuesta): ?>

            <?php $numeroRespuesta = $indice + 1; ?>

            <label
                class="opcion-respuesta opcion-<?= $numeroRespuesta ?>"
            >

                <input
                    class="checkbox-respuesta"
                    type="checkbox"
                    name="respuestas[]"
                    value="<?= escapar($respuesta['personalidad']) ?>"
                >

                <span class="texto-respuesta">

                    <?= escapar($respuesta['texto']) ?>

                </span>

            </label>

        <?php endforeach; ?>


        <p
            id="avisoRespuestas"
            class="aviso-respuestas"
            aria-live="polite"
        ></p>


        <button
            id="botonContinuar"
            class="boton-continuar"
            type="submit"
            disabled
        >
            CONTINUAR
        </button>

    </form>


    <!-- =================================================
         TURNO
    ================================================== -->

    <div class="contenedor-turno">

        <img
            class="imagen-turno"
            src="assets/imagenes/ruleta/turno-posicion-nuevo.png?v=30"
            alt="Turno actual"
            draggable="false"
        >

        <span class="numero-turno">

            <?= str_pad(
                (string) $turnoActual,
                2,
                '0',
                STR_PAD_LEFT
            ) ?>

            /

            <?= $totalTurnos ?>

        </span>

    </div>


    <!-- =================================================
         INSTRUCCIÓN INFERIOR
    ================================================== -->

    <img
        class="instruccion-respuestas"
        src="assets/imagenes/ruleta/respuestas-instrucciones.png?v=30"
        alt="Selecciona exactamente dos respuestas"
        draggable="false"
    >

</main>

</body>

</html>