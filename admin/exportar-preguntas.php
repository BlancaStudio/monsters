<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   NOMBRE DEL ARCHIVO
===================================================== */

$nombreArchivo =
    'preguntas_homeopatia_'
    .
    date('Y-m-d_H-i')
    .
    '.csv';


/* =====================================================
   CABECERAS
===================================================== */

header('Content-Type: text/csv; charset=UTF-8');

header(
    'Content-Disposition: attachment; filename="'
    .
    $nombreArchivo
    .
    '"'
);

header('Pragma: no-cache');
header('Expires: 0');


/* =====================================================
   ABRIR SALIDA
===================================================== */

$salida =
    fopen(
        'php://output',
        'wb'
    );


if ($salida === false) {

    exit('No se pudo generar el archivo.');

}


fwrite(
    $salida,
    "\xEF\xBB\xBF"
);


/* =====================================================
   ENCABEZADOS
===================================================== */

fputcsv(
    $salida,
    [
        'ID',
        'Número',
        'Rubro',
        'Enunciado',
        'Respuesta Psórica',
        'Respuesta Psicótica',
        'Respuesta Sifilítica',
        'Respuesta Tuberculínica',
        'Respuesta Carcinogénica'
    ],
    ';'
);


/* =====================================================
   CONSULTAR PREGUNTAS
===================================================== */

$consulta =
    $pdo->query(
        '
            SELECT
                id,
                numero,
                rubro,
                texto,
                psorica,
                psycotica,
                sifilitica,
                tuberculinica,
                carcinogenica

            FROM preguntas

            ORDER BY
                CASE
                    WHEN numero IS NULL THEN 1
                    ELSE 0
                END,
                numero ASC,
                id ASC
        '
    );


/* =====================================================
   ESCRIBIR FILAS
===================================================== */

while (
    $pregunta =
        $consulta->fetch(PDO::FETCH_ASSOC)
) {

    fputcsv(
        $salida,
        [
            $pregunta['id'],
            $pregunta['numero'],
            $pregunta['rubro'],
            $pregunta['texto'],
            $pregunta['psorica'],
            $pregunta['psycotica'],
            $pregunta['sifilitica'],
            $pregunta['tuberculinica'],
            $pregunta['carcinogenica']
        ],
        ';'
    );

}


fclose($salida);
exit;