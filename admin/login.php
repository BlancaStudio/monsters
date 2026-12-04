<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   SI YA HA INICIADO SESIÓN
===================================================== */

if (isset($_SESSION['admin_id'])) {

    header('Location: panel.php');
    exit;
}


/* =====================================================
   VARIABLES
===================================================== */

$error = '';
$usuarioIntroducido = '';


/* =====================================================
   PROCESAR FORMULARIO
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuarioIntroducido = trim(
        $_POST['usuario'] ?? ''
    );

    $contrasenaIntroducida =
        $_POST['contrasena'] ?? '';


    if (
        $usuarioIntroducido === '' ||
        $contrasenaIntroducida === ''
    ) {

        $error = 'Debes completar el usuario y la contraseña.';

    } else {

        $consulta = $pdo->prepare(
            '
                SELECT
                    id,
                    usuario,
                    password_hash,
                    nombre,
                    activo
                FROM administradores
                WHERE usuario = :usuario
                LIMIT 1
            '
        );

        $consulta->execute(
            [
                'usuario' => $usuarioIntroducido
            ]
        );

        $administrador = $consulta->fetch();


        $credencialesCorrectas =
            $administrador &&
            (int) $administrador['activo'] === 1 &&
            password_verify(
                $contrasenaIntroducida,
                $administrador['password_hash']
            );


        if (!$credencialesCorrectas) {

            $error = 'El usuario o la contraseña no son correctos.';

        } else {

            session_regenerate_id(true);

            $_SESSION['admin_id'] =
                (int) $administrador['id'];

            $_SESSION['admin_usuario'] =
                $administrador['usuario'];

            $_SESSION['admin_nombre'] =
                $administrador['nombre'];

            $_SESSION['admin_ultimo_movimiento'] =
                time();


            $actualizarAcceso = $pdo->prepare(
                '
                    UPDATE administradores
                    SET ultimo_acceso = NOW()
                    WHERE id = :id
                '
            );

            $actualizarAcceso->execute(
                [
                    'id' => $administrador['id']
                ]
            );


            header('Location: panel.php');
            exit;
        }

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Acceso privado</title>

    <link
        rel="stylesheet"
        href="../css/admin.css?v=1"
    >

</head>

<body>

<main class="pantalla-login">

    <img
        class="fondo-login"
        src="../assets/imagenes/instrucciones/fondo-inicio-instrucciones.png"
        alt=""
    >

    <img
        class="logo-login"
        src="../assets/imagenes/instrucciones/logo-instrucciones.png"
        alt="Essentia"
    >


    <section class="tarjeta-login">

        <div class="ornamento-login">
            ❧
        </div>

        <h1>
            Acceso privado
        </h1>

        <p class="subtitulo-login">
            Panel de administración de Aida
        </p>


        <?php if ($error !== ''): ?>

            <div class="mensaje-error">

                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action=""
            class="formulario-login"
        >

            <div class="campo-login">

                <label for="usuario">
                    Usuario
                </label>

                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    value="<?= htmlspecialchars(
                        $usuarioIntroducido,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    autocomplete="username"
                    required
                    autofocus
                >

            </div>


            <div class="campo-login">

                <label for="contrasena">
                    Contraseña
                </label>

                <input
                    type="password"
                    id="contrasena"
                    name="contrasena"
                    autocomplete="current-password"
                    required
                >

            </div>


            <button
                type="submit"
                class="boton-acceso"
            >
                Entrar
            </button>

        </form>


        <a
            href="../index.php"
            class="volver-inicio"
        >
            Volver al menú principal
        </a>

    </section>

</main>

</body>

</html>