<?php

declare(strict_types=1);

session_start();


/* =====================================================
   CONSERVAR DATOS DE PARTICIPACIÓN
===================================================== */

$modalidad = isset($_SESSION['modalidad_participacion'])
    ? (string) $_SESSION['modalidad_participacion']
    : '';

$codigoAnonimo = isset($_SESSION['codigo_anonimo'])
    ? (string) $_SESSION['codigo_anonimo']
    : '';

$pacienteTemporal =
    isset($_SESSION['paciente_temporal']) &&
    is_array($_SESSION['paciente_temporal'])
        ? $_SESSION['paciente_temporal']
        : null;

$aceptacion =
    isset($_SESSION['aceptacion']) &&
    is_array($_SESSION['aceptacion'])
        ? $_SESSION['aceptacion']
        : null;


/* =====================================================
   BORRAR SOLO LOS DATOS DE LA PARTIDA ANTERIOR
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

    /*
    Imprescindible para permitir que la siguiente partida
    vuelva a guardarse en la base de datos.
    */

    $_SESSION['resultado_guardado_id'],
    $_SESSION['participante_guardado_id'],
    $_SESSION['error_guardado_resultado']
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
   RESTAURAR MODALIDAD
===================================================== */

if (
    in_array(
        $modalidad,
        [
            'anonima',
            'identificada'
        ],
        true
    )
) {

    $_SESSION['modalidad_participacion'] =
        $modalidad;

}


if ($codigoAnonimo !== '') {

    $_SESSION['codigo_anonimo'] =
        $codigoAnonimo;

}


if ($pacienteTemporal !== null) {

    $_SESSION['paciente_temporal'] =
        $pacienteTemporal;

}


if ($aceptacion !== null) {

    $_SESSION['aceptacion'] =
        $aceptacion;

}


/* =====================================================
   VOLVER DIRECTAMENTE A LA RULETA
===================================================== */

header('Location: ../ruleta.php');
exit;