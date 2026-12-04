<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   COMPROBAR MÉTODO
===================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: preguntas.php');
    exit;

}


/* =====================================================
   RECOGER DATOS
===================================================== */

$idPregunta =
    isset($_POST['id'])
        ? (int) $_POST['id']
        : 0;

$numero =
    isset($_POST['numero'])
        ? (int) $_POST['numero']
        : 0;

$rubro =
    trim(
        (string) (
            $_POST['rubro']
            ?? ''
        )
    );

$texto =
    trim(
        (string) (
            $_POST['texto']
            ?? ''
        )
    );

$psorica =
    trim(
        (string) (
            $_POST['psorica']
            ?? ''
        )
    );

$psycotica =
    trim(
        (string) (
            $_POST['psycotica']
            ?? ''
        )
    );

$sifilitica =
    trim(
        (string) (
            $_POST['sifilitica']
            ?? ''
        )
    );

$tuberculinica =
    trim(
        (string) (
            $_POST['tuberculinica']
            ?? ''
        )
    );

$carcinogenica =
    trim(
        (string) (
            $_POST['carcinogenica']
            ?? ''
        )
    );

$tokenRecibido =
    (string) (
        $_POST['csrf_token']
        ?? ''
    );

$tokenSesion =
    (string) (
        $_SESSION['csrf_editar_pregunta']
        ?? ''
    );


/* =====================================================
   CONSERVAR DATOS SI HAY ERROR
===================================================== */

$_SESSION['datos_editar_pregunta'] = [

    'numero' =>
        $numero,

    'rubro' =>
        $rubro,

    'texto' =>
        $texto,

    'psorica' =>
        $psorica,

    'psycotica' =>
        $psycotica,

    'sifilitica' =>
        $sifilitica,

    'tuberculinica' =>
        $tuberculinica,

    'carcinogenica' =>
        $carcinogenica

];


/* =====================================================
   FUNCIÓN DE ERROR
===================================================== */

function volverConErrorPregunta(
    int $idPregunta,
    string $mensaje
): never {

    $_SESSION['error_editar_pregunta'] =
        $mensaje;

    header(
        'Location: editar-pregunta.php?id='
        .
        $idPregunta
    );

    exit;

}


/* =====================================================
   VALIDAR TOKEN
===================================================== */

if (
    $tokenSesion === ''
    ||
    $tokenRecibido === ''
    ||
    !hash_equals(
        $tokenSesion,
        $tokenRecibido
    )
) {

    volverConErrorPregunta(
        $idPregunta,
        'La sesión del formulario ha caducado. Vuelve a intentarlo.'
    );

}


/* =====================================================
   VALIDAR ID Y NÚMERO
===================================================== */

if ($idPregunta <= 0) {

    header('Location: preguntas.php');
    exit;

}


if ($numero <= 0) {

    volverConErrorPregunta(
        $idPregunta,
        'El número de la pregunta debe ser mayor que cero.'
    );

}


/* =====================================================
   VALIDAR CAMPOS
===================================================== */

$camposObligatorios = [

    'rubro' =>
        $rubro,

    'enunciado' =>
        $texto,

    'respuesta psórica' =>
        $psorica,

    'respuesta psicótica' =>
        $psycotica,

    'respuesta sifilítica' =>
        $sifilitica,

    'respuesta tuberculínica' =>
        $tuberculinica,

    'respuesta carcinogénica' =>
        $carcinogenica

];


foreach ($camposObligatorios as $nombreCampo => $valorCampo) {

    if ($valorCampo === '') {

        volverConErrorPregunta(
            $idPregunta,
            'Debes completar el campo '
            .
            $nombreCampo
            .
            '.'
        );

    }

}


/* =====================================================
   COMPROBAR QUE LA PREGUNTA EXISTE
===================================================== */

$consultaExistencia =
    $pdo->prepare(
        '
            SELECT id

            FROM preguntas

            WHERE id = :id

            LIMIT 1
        '
    );

$consultaExistencia->execute(
    [
        'id' => $idPregunta
    ]
);


if (!$consultaExistencia->fetchColumn()) {

    header('Location: preguntas.php');
    exit;

}


/* =====================================================
   COMPROBAR NÚMERO DUPLICADO
===================================================== */

$consultaNumero =
    $pdo->prepare(
        '
            SELECT id

            FROM preguntas

            WHERE
                numero = :numero
                AND id <> :id

            LIMIT 1
        '
    );

$consultaNumero->execute(
    [
        'numero' =>
            $numero,

        'id' =>
            $idPregunta
    ]
);


if ($consultaNumero->fetchColumn()) {

    volverConErrorPregunta(
        $idPregunta,
        'Ya existe otra pregunta con el número '
        .
        $numero
        .
        '.'
    );

}


/* =====================================================
   ACTUALIZAR PREGUNTA
===================================================== */

try {

    $consultaActualizar =
        $pdo->prepare(
            '
                UPDATE preguntas

                SET
                    numero = :numero,
                    rubro = :rubro,
                    texto = :texto,
                    psorica = :psorica,
                    psycotica = :psycotica,
                    sifilitica = :sifilitica,
                    tuberculinica = :tuberculinica,
                    carcinogenica = :carcinogenica

                WHERE id = :id
            '
        );


    $consultaActualizar->execute(
        [
            'numero' =>
                $numero,

            'rubro' =>
                $rubro,

            'texto' =>
                $texto,

            'psorica' =>
                $psorica,

            'psycotica' =>
                $psycotica,

            'sifilitica' =>
                $sifilitica,

            'tuberculinica' =>
                $tuberculinica,

            'carcinogenica' =>
                $carcinogenica,

            'id' =>
                $idPregunta
        ]
    );


    unset(
        $_SESSION['datos_editar_pregunta'],
        $_SESSION['error_editar_pregunta']
    );


    $_SESSION['pregunta_actualizada'] =
        'Pregunta '
        .
        $numero
        .
        ' actualizada correctamente.';


    header('Location: preguntas.php');
    exit;

} catch (Throwable $error) {

    volverConErrorPregunta(
        $idPregunta,
        'Se ha producido un error al guardar la pregunta.'
    );

}