<?php

declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/conexion.php';


/* =====================================================
   RESPONDER ERROR
===================================================== */

function responderError(
    string $mensaje,
    int $codigo = 400
): never {

    http_response_code($codigo);

    echo json_encode(
        [
            'ok' => false,
            'mensaje' => $mensaje
        ],
        JSON_UNESCAPED_UNICODE
    );

    exit;
}


/* =====================================================
   DETECTAR CONEXIÓN
===================================================== */

$tipoConexion = null;
$db = null;


if (
    isset($pdo) &&
    $pdo instanceof PDO
) {

    $tipoConexion = 'pdo';
    $db = $pdo;

} elseif (
    isset($conexion) &&
    $conexion instanceof mysqli
) {

    $tipoConexion = 'mysqli';
    $db = $conexion;

    $db->set_charset('utf8mb4');

} elseif (
    isset($conn) &&
    $conn instanceof mysqli
) {

    $tipoConexion = 'mysqli';
    $db = $conn;

    $db->set_charset('utf8mb4');

} else {

    responderError(
        'No se ha encontrado la conexión con la base de datos.',
        500
    );

}


/* =====================================================
   RECIBIR CATEGORÍA
===================================================== */

$categoria = isset($_GET['categoria'])
    ? strtolower(
        trim(
            (string) $_GET['categoria']
        )
    )
    : '';


$mapaCategorias = [

    'mente' => 'MENTE',

    'sueno' => 'SUEÑO',

    'digestivo' => 'DIGESTIVO',

    'piel' => 'PIEL',

    'locomotor' => 'LOCOMOTOR',

    'genitalurinario' =>
        'GENITAL-URINARIO',

    'respiratorio' =>
        'RESPIRATORIO',

    'circulacion' =>
        'CIRCULACIÓN',

    'cabeza' =>
        'CABEZA/SENSORIAL',

    'general' =>
        'GENERAL',

    'antecedentes' =>
        'ANTECEDENTES'

];


if (
    $categoria === '' ||
    !array_key_exists(
        $categoria,
        $mapaCategorias
    )
) {

    responderError(
        'La categoría recibida no es válida.'
    );

}


$rubro =
    $mapaCategorias[$categoria];


/* =====================================================
   INICIAR LISTA DE PREGUNTAS USADAS
===================================================== */

if (
    !isset($_SESSION['preguntas_usadas']) ||
    !is_array(
        $_SESSION['preguntas_usadas']
    )
) {

    $_SESSION['preguntas_usadas'] = [];

}


/*
 * Normalizamos los ID guardados.
 */

$preguntasUsadas = array_values(
    array_unique(
        array_map(
            'intval',
            $_SESSION['preguntas_usadas']
        )
    )
);


/* =====================================================
   CONSTRUIR CONSULTA

   Si no hay preguntas usadas:
       WHERE rubro = ?

   Si ya hay preguntas usadas:
       WHERE rubro = ?
       AND id NOT IN (?, ?, ...)
===================================================== */

$columnas = '
    id,
    rubro,
    texto,
    psorica,
    psycotica,
    sifilitica,
    tuberculinica,
    carcinogenica
';


if (count($preguntasUsadas) === 0) {

    $sql = '
        SELECT
            ' . $columnas . '
        FROM preguntas
        WHERE rubro = ?
        ORDER BY RAND()
        LIMIT 1
    ';

} else {

    $marcadores = implode(
        ',',
        array_fill(
            0,
            count($preguntasUsadas),
            '?'
        )
    );


    $sql = '
        SELECT
            ' . $columnas . '
        FROM preguntas
        WHERE rubro = ?
        AND id NOT IN (
            ' . $marcadores . '
        )
        ORDER BY RAND()
        LIMIT 1
    ';

}


/* =====================================================
   EJECUTAR CON PDO
===================================================== */

if ($tipoConexion === 'pdo') {

    try {

        $consulta =
            $db->prepare($sql);


        $parametros = [
            $rubro,
            ...$preguntasUsadas
        ];


        $consulta->execute(
            $parametros
        );


        $pregunta =
            $consulta->fetch(
                PDO::FETCH_ASSOC
            );

    } catch (PDOException $error) {

        responderError(
            'No se pudo consultar la pregunta.',
            500
        );

    }


/* =====================================================
   EJECUTAR CON MYSQLI
===================================================== */

} else {

    $consulta =
        $db->prepare($sql);


    if (!$consulta) {

        responderError(
            'No se pudo preparar la consulta.',
            500
        );

    }


    /*
     * Primer parámetro:
     * rubro = string.
     *
     * El resto:
     * ID usados = integer.
     */

    $tipos =
        's' .
        str_repeat(
            'i',
            count($preguntasUsadas)
        );


    $parametros = [
        $rubro,
        ...$preguntasUsadas
    ];


    /*
     * bind_param necesita referencias.
     */

    $referencias = [];

    foreach (
        $parametros as
        $indice => $valor
    ) {

        $referencias[$indice] =
            &$parametros[$indice];

    }


    $consulta->bind_param(
        $tipos,
        ...$referencias
    );


    $consulta->execute();


    $resultado =
        $consulta->get_result();


    $pregunta =
        $resultado->fetch_assoc();


    $consulta->close();

}


/* =====================================================
   SI ESA CATEGORÍA YA NO TIENE PREGUNTAS
===================================================== */

if (!$pregunta) {

    responderError(
        'Ya no quedan preguntas nuevas para la categoría ' .
        $rubro .
        '.',
        404
    );

}


/* =====================================================
   GUARDAR PREGUNTA COMO USADA
===================================================== */

$preguntaId =
    (int) $pregunta['id'];


if (
    !in_array(
        $preguntaId,
        $_SESSION['preguntas_usadas'],
        true
    )
) {

    $_SESSION['preguntas_usadas'][] =
        $preguntaId;

}


/* =====================================================
   DESORDENAR RESPUESTAS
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


shuffle($respuestas);


/* =====================================================
   DEVOLVER JSON
===================================================== */

echo json_encode(
    [
        'ok' => true,

        'pregunta' => [

            'id' =>
                $preguntaId,

            'categoria' =>
                $categoria,

            'rubro' =>
                $pregunta['rubro'],

            'texto' =>
                $pregunta['texto'],

            'respuestas' =>
                $respuestas

        ]
    ],
    JSON_UNESCAPED_UNICODE
);