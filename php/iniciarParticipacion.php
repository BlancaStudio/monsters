<?php

declare(strict_types=1);

session_start();


/* =====================================================
   SOLO ACEPTAR POST
===================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ../acceso-juego.php');
    exit;

}


/* =====================================================
   COMPROBAR CONSENTIMIENTO PREVIO
===================================================== */

if (
    !isset($_SESSION['consentimiento_inicial']) ||
    $_SESSION['consentimiento_inicial'] !== true
) {

    $_SESSION['error_consentimiento'] =
        'Debes confirmar la información previa antes de continuar.';

    header('Location: ../consentimiento.php');
    exit;

}


/* =====================================================
   RECIBIR MODALIDAD
===================================================== */

$modalidad = isset($_POST['modalidad'])
    ? strtolower(
        trim(
            (string) $_POST['modalidad']
        )
    )
    : '';


/* =====================================================
   VALIDAR MODALIDAD
===================================================== */

$modalidadesValidas = [
    'anonima',
    'identificada'
];


if (
    !in_array(
        $modalidad,
        $modalidadesValidas,
        true
    )
) {

    $_SESSION['error_acceso'] =
        'Selecciona una modalidad válida.';

    header('Location: ../acceso-juego.php');
    exit;

}


/* =====================================================
   LIMPIAR DATOS DE UNA PARTIDA ANTERIOR
===================================================== */

unset(
    $_SESSION['turno'],
    $_SESSION['puntos'],
    $_SESSION['historial'],
    $_SESSION['preguntas_usadas'],
    $_SESSION['turnos_guardados'],
    $_SESSION['resultado'],
    $_SESSION['error_juego'],
    $_SESSION['partida_id'],
    $_SESSION['codigo_anonimo'],
    $_SESSION['paciente_id'],
    $_SESSION['datos_identificacion'],
    $_SESSION['error_identificacion']
);


/* =====================================================
   INICIAR NUEVA PARTIDA
===================================================== */

$_SESSION['turno'] = 1;


$_SESSION['puntos'] = [

    'psorica' => 0,
    'psycotica' => 0,
    'sifilitica' => 0,
    'tuberculinica' => 0,
    'carcinogenica' => 0

];


$_SESSION['historial'] = [];

$_SESSION['preguntas_usadas'] = [];

$_SESSION['turnos_guardados'] = [];


/* =====================================================
   GUARDAR MODALIDAD
===================================================== */

$_SESSION['modalidad_participacion'] =
    $modalidad;


/* =====================================================
   GUARDAR ACEPTACIÓN INICIAL
===================================================== */

$_SESSION['aceptacion'] = [

    'aceptada' => true,

    'fecha' =>
        isset($_SESSION['fecha_consentimiento_inicial'])
            ? (string) $_SESSION['fecha_consentimiento_inicial']
            : date('Y-m-d H:i:s'),

    /*
     * Cambia esta versión cuando modifiques
     * sustancialmente la información previa.
     */

    'version' =>
        '1.0'

];


/* =====================================================
   PARTICIPACIÓN ANÓNIMA
===================================================== */

if ($modalidad === 'anonima') {

    /*
     * Este código no contiene nombre, correo ni DNI.
     */

    try {

        $_SESSION['codigo_anonimo'] =
            'AN-' .
            strtoupper(
                bin2hex(
                    random_bytes(4)
                )
            );

    } catch (Throwable $error) {

        $_SESSION['error_acceso'] =
            'No se ha podido iniciar la participación anónima. Inténtalo de nuevo.';

        header('Location: ../acceso-juego.php');
        exit;

    }


    header('Location: ../ruleta.php');
    exit;

}


/* =====================================================
   PARTICIPACIÓN IDENTIFICADA
===================================================== */

header('Location: ../identificacion.php');
exit;