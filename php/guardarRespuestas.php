<?php

declare(strict_types=1);

session_start();


/* =====================================================
   SOLO ACEPTAR PETICIONES POST
===================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ../ruleta.php');
    exit;

}


/* =====================================================
   RECIBIR LOS DATOS DEL FORMULARIO
===================================================== */

$preguntaId = isset($_POST['pregunta_id'])
    ? (int) $_POST['pregunta_id']
    : 0;


$categoria = isset($_POST['categoria'])
    ? trim((string) $_POST['categoria'])
    : '';


$respuestas = isset($_POST['respuestas'])
    ? $_POST['respuestas']
    : [];


/* =====================================================
   VALIDAR LA PREGUNTA
===================================================== */

if ($preguntaId <= 0) {

    $_SESSION['error_juego'] =
        'No se ha recibido una pregunta válida.';

    header('Location: ../ruleta.php');
    exit;

}


/* =====================================================
   VALIDAR LAS RESPUESTAS
===================================================== */

if (!is_array($respuestas)) {

    $_SESSION['error_juego'] =
        'Las respuestas recibidas no son válidas.';

    header('Location: ../ruleta.php');
    exit;

}


/*
 * Limpiar textos, pasar las claves a minúsculas
 * y eliminar posibles respuestas duplicadas.
 */

$respuestas = array_values(
    array_unique(
        array_map(
            static function ($respuesta): string {

                return strtolower(
                    trim((string) $respuesta)
                );

            },
            $respuestas
        )
    )
);


if (count($respuestas) !== 2) {

    $_SESSION['error_juego'] =
        'Debes seleccionar exactamente dos respuestas.';

    header('Location: ../ruleta.php');
    exit;

}


/* =====================================================
   PERSONALIDADES PERMITIDAS
===================================================== */

$personalidadesValidas = [

    'psorica',
    'psycotica',
    'sifilitica',
    'tuberculinica',
    'carcinogenica'

];


foreach ($respuestas as $respuesta) {

    if (
        !in_array(
            $respuesta,
            $personalidadesValidas,
            true
        )
    ) {

        $_SESSION['error_juego'] =
            'Se ha recibido una respuesta no válida.';

        header('Location: ../ruleta.php');
        exit;

    }

}


/* =====================================================
   INICIAR EL TURNO SI NO EXISTE
===================================================== */

if (
    !isset($_SESSION['turno']) ||
    !is_numeric($_SESSION['turno'])
) {

    $_SESSION['turno'] = 1;

}


$turnoActual =
    max(
        1,
        (int) $_SESSION['turno']
    );


/* =====================================================
   INICIAR PUNTUACIONES
===================================================== */

if (
    !isset($_SESSION['puntos']) ||
    !is_array($_SESSION['puntos'])
) {

    $_SESSION['puntos'] = [

        'psorica' => 0,
        'psycotica' => 0,
        'sifilitica' => 0,
        'tuberculinica' => 0,
        'carcinogenica' => 0

    ];

}


/*
 * Comprobar que las cinco claves existan siempre.
 */

foreach ($personalidadesValidas as $personalidad) {

    if (
        !isset($_SESSION['puntos'][$personalidad]) ||
        !is_numeric($_SESSION['puntos'][$personalidad])
    ) {

        $_SESSION['puntos'][$personalidad] = 0;

    }

}


/* =====================================================
   IMPEDIR QUE EL MISMO TURNO SE GUARDE DOS VECES
===================================================== */

if (
    !isset($_SESSION['turnos_guardados']) ||
    !is_array($_SESSION['turnos_guardados'])
) {

    $_SESSION['turnos_guardados'] = [];

}


$claveTurno =
    $turnoActual . '-' . $preguntaId;


if (
    in_array(
        $claveTurno,
        $_SESSION['turnos_guardados'],
        true
    )
) {

    header('Location: ../ruleta.php');
    exit;

}


/* =====================================================
   SUMAR LOS DOS PUNTOS
===================================================== */

foreach ($respuestas as $respuesta) {

    $_SESSION['puntos'][$respuesta]++;

}


/* =====================================================
   GUARDAR HISTORIAL
===================================================== */

if (
    !isset($_SESSION['historial']) ||
    !is_array($_SESSION['historial'])
) {

    $_SESSION['historial'] = [];

}


$_SESSION['historial'][] = [

    'turno' =>
        $turnoActual,

    'pregunta_id' =>
        $preguntaId,

    'categoria' =>
        $categoria,

    'respuestas' =>
        $respuestas

];


$_SESSION['turnos_guardados'][] =
    $claveTurno;


/* =====================================================
   BORRAR POSIBLE ERROR ANTERIOR
===================================================== */

unset(
    $_SESSION['error_juego']
);


/* =====================================================
   AVANZAR O FINALIZAR LA PARTIDA
===================================================== */

$totalTurnos = 3;


/*
 * Si acabamos de responder el turno 22,
 * calculamos el resultado final.
 */

if ($turnoActual >= $totalTurnos) {

    $_SESSION['turno'] =
        $totalTurnos;

    header(
        'Location: calcularResultado.php'
    );

    exit;

}


/*
 * Si aún quedan preguntas,
 * avanzamos solamente un turno.
 */

$_SESSION['turno'] =
    $turnoActual + 1;


header('Location: ../ruleta.php');
exit;