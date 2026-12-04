<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}


/* =====================================================
   TIEMPO MÁXIMO DE INACTIVIDAD
===================================================== */

$tiempoMaximoInactividad = 1800; // 30 minutos


/* =====================================================
   COMPROBAR SESIÓN
===================================================== */

if (!isset($_SESSION['admin_id'])) {

    header('Location: login.php');
    exit;
}


/* =====================================================
   COMPROBAR INACTIVIDAD
===================================================== */

if (
    isset($_SESSION['admin_ultimo_movimiento']) &&
    time() - (int) $_SESSION['admin_ultimo_movimiento']
        > $tiempoMaximoInactividad
) {

    session_unset();
    session_destroy();

    header('Location: login.php?sesion=expirada');
    exit;
}


/* =====================================================
   ACTUALIZAR ACTIVIDAD
===================================================== */

$_SESSION['admin_ultimo_movimiento'] = time();