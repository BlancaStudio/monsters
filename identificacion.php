<?php

declare(strict_types=1);

session_start();


/* =====================================================
   COMPROBAR MODALIDAD
===================================================== */

if (
    !isset($_SESSION['modalidad_participacion']) ||
    $_SESSION['modalidad_participacion'] !== 'identificada'
) {

    header('Location: acceso-juego.php');
    exit;

}


/* =====================================================
   FECHA MÁXIMA PERMITIDA
   LA PERSONA DEBE TENER 18 AÑOS
===================================================== */

$fechaMaximaNacimiento = date(
    'Y-m-d',
    strtotime('-18 years')
);


/* =====================================================
   OBTENER ERROR
===================================================== */

$errorIdentificacion =
    isset($_SESSION['error_identificacion'])
        ? (string) $_SESSION['error_identificacion']
        : '';

unset($_SESSION['error_identificacion']);


/* =====================================================
   RECUPERAR DATOS ANTERIORES
===================================================== */

$datosAnteriores =
    isset($_SESSION['datos_identificacion']) &&
    is_array($_SESSION['datos_identificacion'])
        ? $_SESSION['datos_identificacion']
        : [];


$nombreAnterior =
    isset($datosAnteriores['nombre'])
        ? (string) $datosAnteriores['nombre']
        : '';


$apellidosAnteriores =
    isset($datosAnteriores['apellidos'])
        ? (string) $datosAnteriores['apellidos']
        : '';


$documentoAnterior =
    isset($datosAnteriores['documento'])
        ? (string) $datosAnteriores['documento']
        : '';


$fechaNacimientoAnterior =
    isset($datosAnteriores['fecha_nacimiento'])
        ? (string) $datosAnteriores['fecha_nacimiento']
        : '';


$emailAnterior =
    isset($datosAnteriores['email'])
        ? (string) $datosAnteriores['email']
        : '';


$telefonoAnterior =
    isset($datosAnteriores['telefono'])
        ? (string) $datosAnteriores['telefono']
        : '';

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Identificación del usuario
    </title>

    <link
        rel="stylesheet"
        href="css/identificacion.css?v=4"
    >

</head>

<body>

<main class="pagina-identificacion">

    <a
        class="boton-volver"
        href="acceso-juego.php"
    >
        ← CAMBIAR MODALIDAD
    </a>


    <section class="tarjeta-identificacion">

        <header class="cabecera-identificacion">

            <p class="etiqueta-superior">
                PARTICIPACIÓN IDENTIFICADA
            </p>

            <h1>
                Datos del participante
            </h1>

            <div class="separador">

                <span></span>

                <b>❧</b>

                <span></span>

            </div>

            <p class="introduccion">
                Introduce tus datos para asociar el resultado
                del cuestionario a tu ficha.
            </p>

        </header>


        <?php if ($errorIdentificacion !== ''): ?>

            <p class="mensaje-error">

                <?= htmlspecialchars(
                    $errorIdentificacion,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </p>

        <?php endif; ?>


        <form
            class="formulario-identificacion"
            method="POST"
            action="php/guardarIdentificacion.php"
            autocomplete="on"
        >

            <div class="rejilla-campos">

                <label class="campo-formulario">

                    <span>
                        Nombre *
                    </span>

                    <input
                        type="text"
                        name="nombre"
                        value="<?= htmlspecialchars(
                            $nombreAnterior,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        maxlength="80"
                        autocomplete="given-name"
                        required
                    >

                </label>


                <label class="campo-formulario">

                    <span>
                        Apellidos *
                    </span>

                    <input
                        type="text"
                        name="apellidos"
                        value="<?= htmlspecialchars(
                            $apellidosAnteriores,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        maxlength="120"
                        autocomplete="family-name"
                        required
                    >

                </label>


                <label class="campo-formulario">

                    <span>
                        DNI/NIE
                    </span>

                    <input
                        type="text"
                        name="documento"
                        value="<?= htmlspecialchars(
                            $documentoAnterior,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        maxlength="20"
                        autocomplete="off"
                    >

                </label>


                <label class="campo-formulario">

                    <span>
                        Fecha de nacimiento *
                    </span>

                    <input
                        type="date"
                        name="fecha_nacimiento"
                        value="<?= htmlspecialchars(
                            $fechaNacimientoAnterior,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        max="<?= htmlspecialchars(
                            $fechaMaximaNacimiento,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        autocomplete="bday"
                        required
                    >

                    <small class="ayuda-campo">
                        Debes tener al menos 18 años.
                    </small>

                </label>


                <label class="campo-formulario">

                    <span>
                        Correo electrónico
                    </span>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars(
                            $emailAnterior,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        maxlength="150"
                        autocomplete="email"
                    >

                </label>


                <label class="campo-formulario">

                    <span>
                        Teléfono
                    </span>

                    <input
                        type="tel"
                        name="telefono"
                        value="<?= htmlspecialchars(
                            $telefonoAnterior,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        minlength="9"
                        maxlength="15"
                        pattern="[0-9]{9,15}"
                        inputmode="numeric"
                        autocomplete="tel"
                        placeholder="612345678"
                        title="Introduce entre 9 y 15 números, sin espacios ni símbolos"
                        oninput="
                            this.value =
                            this.value.replace(/[^0-9]/g, '');
                        "
                    >

                    <small class="ayuda-campo">
                        Solo números, sin espacios ni símbolos.
                    </small>

                </label>

            </div>


            <label class="aceptacion-condiciones">

                <input
                    type="checkbox"
                    name="acepta_datos"
                    value="1"
                    required
                >

                <span class="casilla-personalizada"></span>

                <span class="texto-aceptacion">

                    He leído y acepto la

                    <a
                        href="politica-privacidad.php"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Política de Privacidad
                    </a>

                    y autorizo el tratamiento de mis datos para
                    asociar mis respuestas y el resultado del
                    cuestionario a mi ficha.

                </span>

            </label>


            <div class="acciones-identificacion">

                <button
                    class="boton-continuar"
                    type="submit"
                >
                    CONTINUAR AL JUEGO
                </button>

            </div>

        </form>

    </section>

</main>

</body>

</html>