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
        $_SESSION['csrf_nueva_pregunta']
        ?? ''
    );


/* =====================================================
   CONSERVAR DATOS
===================================================== */

$_SESSION['datos_nueva_pregunta'] = [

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
   VOLVER CON ERROR
===================================================== */

function volverConErrorNuevaPregunta(
    string $mensaje
): never {

    $_SESSION['error_nueva_pregunta'] =
        $mensaje;

    header('Location: nueva-pregunta.php');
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

    volverConErrorNuevaPregunta(
        'La sesión del formulario ha caducado. Vuelve a intentarlo.'
    );

}


/* =====================================================
   VALIDAR NÚMERO
===================================================== */

if ($numero <= 0) {

    volverConErrorNuevaPregunta(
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

        volverConErrorNuevaPregunta(
            'Debes completar el campo '
            .
            $nombreCampo
            .
            '.'
        );

    }

}


/* =====================================================
   COMPROBAR NÚMERO DUPLICADO
===================================================== */

$consultaNumero =
    $pdo->prepare(
        '
            SELECT id

            FROM preguntas

            WHERE numero = :numero

            LIMIT 1
        '
    );

$consultaNumero->execute(
    [
        'numero' =>
            $numero
    ]
);


if ($consultaNumero->fetchColumn()) {

    volverConErrorNuevaPregunta(
        'Ya existe una pregunta con el número '
        .
        $numero
        .
        '.'
    );

}


/* =====================================================
   INSERTAR PREGUNTA
===================================================== */

try {

    $consultaInsertar =
        $pdo->prepare(
            '
                INSERT INTO preguntas
                (
                    numero,
                    rubro,
                    texto,
                    psorica,
                    psycotica,
                    sifilitica,
                    tuberculinica,
                    carcinogenica
                )

                VALUES
                (
                    :numero,
                    :rubro,
                    :texto,
                    :psorica,
                    :psycotica,
                    :sifilitica,
                    :tuberculinica,
                    :carcinogenica
                )
            '
        );


    $consultaInsertar->execute(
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
                $carcinogenica
        ]
    );


    unset(
        $_SESSION['datos_nueva_pregunta'],
        $_SESSION['error_nueva_pregunta']
    );


    $_SESSION['pregunta_creada'] =
        'Pregunta '
        .
        $numero
        .
        ' creada correctamente.';


    header(
        'Location: preguntas.php?buscar='
        .
        urlencode((string) $numero)
    );

    exit;

} catch (Throwable $error) {

    volverConErrorNuevaPregunta(
        'Se ha producido un error al crear la pregunta.'
    );

}