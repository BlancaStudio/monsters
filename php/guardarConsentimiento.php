<?php

declare(strict_types=1);

session_start();


/* =====================================================
   COMPROBAR MÉTODO
===================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ../consentimiento.php');
    exit;

}


/* =====================================================
   COMPROBAR ACEPTACIÓN
===================================================== */

$aceptaInformacion =
    isset($_POST['acepta_informacion']) &&
    (string) $_POST['acepta_informacion'] === '1';


if (!$aceptaInformacion) {

    $_SESSION['error_consentimiento'] =
        'Debes confirmar que eres mayor de 18 años y que has comprendido la información antes de continuar.';

    header('Location: ../consentimiento.php');
    exit;

}


/* =====================================================
   GUARDAR ACEPTACIÓN EN LA SESIÓN
===================================================== */

$_SESSION['consentimiento_inicial'] = true;

$_SESSION['fecha_consentimiento_inicial'] =
    date('Y-m-d H:i:s');


/* =====================================================
   LIMPIAR POSIBLES DATOS DE UNA PARTIDA ANTERIOR
===================================================== */

unset(
    $_SESSION['modalidad_participacion'],
    $_SESSION['datos_identificacion'],
    $_SESSION['error_identificacion'],
    $_SESSION['resultado'],
    $_SESSION['turno'],
    $_SESSION['puntos']
);


/* =====================================================
   CONTINUAR A LA ELECCIÓN DE MODALIDAD
===================================================== */

header('Location: ../acceso-juego.php');
exit;