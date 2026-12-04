<?php

declare(strict_types=1);

session_start();


/* =====================================================
   SOLO ACEPTAR POST
===================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ../identificacion.php');
    exit;

}


/* =====================================================
   COMPROBAR MODALIDAD
===================================================== */

if (
    !isset($_SESSION['modalidad_participacion']) ||
    $_SESSION['modalidad_participacion'] !== 'identificada'
) {

    header('Location: ../acceso-juego.php');
    exit;

}


/* =====================================================
   RECIBIR DATOS
===================================================== */

$nombre = isset($_POST['nombre'])
    ? trim((string) $_POST['nombre'])
    : '';


$apellidos = isset($_POST['apellidos'])
    ? trim((string) $_POST['apellidos'])
    : '';


$documento = isset($_POST['documento'])
    ? trim((string) $_POST['documento'])
    : '';


$fechaNacimiento = isset($_POST['fecha_nacimiento'])
    ? trim((string) $_POST['fecha_nacimiento'])
    : '';


$email = isset($_POST['email'])
    ? trim((string) $_POST['email'])
    : '';


$telefono = isset($_POST['telefono'])
    ? trim((string) $_POST['telefono'])
    : '';


$aceptaDatos =
    isset($_POST['acepta_datos']) &&
    $_POST['acepta_datos'] === '1';


/* =====================================================
   VALIDAR
===================================================== */

if (
    $nombre === '' ||
    $apellidos === ''
) {

    $_SESSION['error_identificacion'] =
        'Debes introducir al menos el nombre y los apellidos.';

    header('Location: ../identificacion.php');
    exit;

}


if (
    $email !== '' &&
    filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) === false
) {

    $_SESSION['error_identificacion'] =
        'El correo electrónico no tiene un formato válido.';

    header('Location: ../identificacion.php');
    exit;

}


if (!$aceptaDatos) {

    $_SESSION['error_identificacion'] =
        'Debes aceptar la información sobre el tratamiento de datos.';

    header('Location: ../identificacion.php');
    exit;

}


/* =====================================================
   GUARDAR TEMPORALMENTE EN SESIÓN
===================================================== */

$_SESSION['paciente_temporal'] = [

    'nombre' =>
        $nombre,

    'apellidos' =>
        $apellidos,

    'documento' =>
        $documento,

    'fecha_nacimiento' =>
        $fechaNacimiento,

    'email' =>
        $email,

    'telefono' =>
        $telefono,

    'aceptacion_datos' =>
        true,

    'fecha_aceptacion' =>
        date('Y-m-d H:i:s')

];


unset(
    $_SESSION['error_identificacion']
);


/* =====================================================
   IR AL JUEGO
===================================================== */

header('Location: ../ruleta.php');
exit;