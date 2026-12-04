<?php

declare(strict_types=1);


/* =====================================================
   INICIAR SESIÓN SI TODAVÍA NO ESTÁ INICIADA
===================================================== */

if (session_status() !== PHP_SESSION_ACTIVE) {

    session_start();

}


/* =====================================================
   COMPROBAR ACEPTACIÓN PREVIA
===================================================== */

if (
    !isset($_SESSION['consentimiento_inicial']) ||
    $_SESSION['consentimiento_inicial'] !== true
) {

    header('Location: consentimiento.php');
    exit;

}