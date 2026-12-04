<?php

declare(strict_types=1);

session_start();


/* =====================================================
   ELIMINAR DATOS DE SESIÓN
===================================================== */

$_SESSION = [];


/* =====================================================
   ELIMINAR COOKIE DE SESIÓN
===================================================== */

if (ini_get('session.use_cookies')) {

    $parametrosCookie = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametrosCookie['path'],
        $parametrosCookie['domain'],
        $parametrosCookie['secure'],
        $parametrosCookie['httponly']
    );
}


/* =====================================================
   DESTRUIR SESIÓN
===================================================== */

session_destroy();


/* =====================================================
   VOLVER AL LOGIN
===================================================== */

header('Location: login.php?sesion=cerrada');
exit;