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

$tokenRecibido =
    isset($_POST['csrf_token'])
        ? (string) $_POST['csrf_token']
        : '';

$tokenSesion =
    isset($_SESSION['csrf_eliminar_pregunta'])
        ? (string) $_SESSION['csrf_eliminar_pregunta']
        : '';


/* =====================================================
   VALIDAR DATOS
===================================================== */

if ($idPregunta <= 0) {

    $_SESSION['mensaje_error_preguntas'] =
        'La pregunta seleccionada no es válida.';

    header('Location: preguntas.php');
    exit;

}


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

    $_SESSION['mensaje_error_preguntas'] =
        'La sesión de seguridad ha caducado. Vuelve a intentarlo.';

    header(
        'Location: eliminar-pregunta.php?id='
        .
        $idPregunta
    );

    exit;

}


/* =====================================================
   CONSULTAR PREGUNTA
===================================================== */

$consultaPregunta =
    $pdo->prepare(
        '
            SELECT
                id,
                numero,
                texto

            FROM preguntas

            WHERE id = :id

            LIMIT 1
        '
    );

$consultaPregunta->execute(
    [
        'id' =>
            $idPregunta
    ]
);

$pregunta =
    $consultaPregunta->fetch(PDO::FETCH_ASSOC);


if (!$pregunta) {

    $_SESSION['mensaje_error_preguntas'] =
        'La pregunta ya no existe o ha sido eliminada anteriormente.';

    header('Location: preguntas.php');
    exit;

}


/* =====================================================
   ELIMINAR PREGUNTA
===================================================== */

try {

    $pdo->beginTransaction();


    $consultaEliminar =
        $pdo->prepare(
            '
                DELETE FROM preguntas

                WHERE id = :id
            '
        );

    $consultaEliminar->execute(
        [
            'id' =>
                $idPregunta
        ]
    );


    if ($consultaEliminar->rowCount() !== 1) {

        throw new RuntimeException(
            'No se pudo eliminar la pregunta.'
        );

    }


    $pdo->commit();


    unset(
        $_SESSION['csrf_eliminar_pregunta']
    );


    $numeroPregunta =
        $pregunta['numero'] !== null
            ? (int) $pregunta['numero']
            : $idPregunta;


    $_SESSION['mensaje_exito_preguntas'] =
        'La pregunta '
        .
        $numeroPregunta
        .
        ' se ha eliminado correctamente.';


    header('Location: preguntas.php');
    exit;

} catch (Throwable $error) {

    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }


    $_SESSION['mensaje_error_preguntas'] =
        'No se ha podido eliminar la pregunta. Comprueba si está siendo utilizada por otros datos del sistema.';


    header(
        'Location: eliminar-pregunta.php?id='
        .
        $idPregunta
    );

    exit;

}