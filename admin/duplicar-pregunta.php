<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($id <= 0) {

    header('Location: preguntas.php');
    exit;

}

/* Obtener pregunta */

$consulta = $pdo->prepare("
    SELECT *
    FROM preguntas
    WHERE id = :id
    LIMIT 1
");

$consulta->execute([
    'id' => $id
]);

$pregunta = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$pregunta) {

    header('Location: preguntas.php');
    exit;

}

/* Obtener siguiente número */

$siguienteNumero = (int) $pdo
    ->query("
        SELECT COALESCE(MAX(numero),0)+1
        FROM preguntas
    ")
    ->fetchColumn();

/* Insertar copia */

$insertar = $pdo->prepare("
INSERT INTO preguntas
(
    numero,
    rubro,
    texto,
    psorica,
    psycotica,
    sifilitica,
    tuberculinica,
    carcinogenica
)
VALUES
(
    :numero,
    :rubro,
    :texto,
    :psorica,
    :psycotica,
    :sifilitica,
    :tuberculinica,
    :carcinogenica
)
");

$insertar->execute([

    'numero' => $siguienteNumero,

    'rubro' => $pregunta['rubro'],

    'texto' => $pregunta['texto'],

    'psorica' => $pregunta['psorica'],

    'psycotica' => $pregunta['psycotica'],

    'sifilitica' => $pregunta['sifilitica'],

    'tuberculinica' => $pregunta['tuberculinica'],

    'carcinogenica' => $pregunta['carcinogenica']

]);

$nuevoId = (int) $pdo->lastInsertId();

/* Mensaje */

$_SESSION['mensaje_admin'] =
    'Pregunta duplicada correctamente.';

/* Abrir directamente la copia */

header(
    'Location: editar-pregunta.php?id=' . $nuevoId
);

exit;