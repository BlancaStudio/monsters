<?php

declare(strict_types=1);

require_once __DIR__ . '/proteger-admin.php';
require_once __DIR__ . '/../php/conexion.php';


/* =====================================================
   NOMBRE DEL ARCHIVO
===================================================== */

$nombreArchivo =
    'resultados_homeopatia_'
    .
    date('Y-m-d_H-i')
    .
    '.csv';


/* =====================================================
   CABECERAS DE DESCARGA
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


/*
 * BOM UTF-8 para que Excel muestre correctamente
 * tildes, eñes y caracteres especiales.
 */

fwrite(
    $salida,
    "\xEF\xBB\xBF"
);


/* =====================================================
   CABECERA DEL CSV
===================================================== */

fputcsv(
    $salida,
    [
        'ID resultado',
        'ID participante',
        'Nombre',
        'Apellidos',
        'Documento',
        'Fecha de nacimiento',
        'Email',
        'Teléfono',
        'Aceptación de datos',
        'Fecha de aceptación',
        'Fecha de registro',
        'Modalidad',
        'Nombre mostrado',
        'Perfil ganador',
        'Puntos Psórica',
        'Puntos Psicótica',
        'Puntos Sifilítica',
        'Puntos Tuberculínica',
        'Puntos Carcinogénica',
        'Fecha del resultado'
    ],
    ';'
);


/* =====================================================
   CONSULTAR RESULTADOS
===================================================== */

$consulta =
    $pdo->query(
        '
            SELECT
                r.id AS resultado_id,
                r.participante_id,
                p.nombre,
                p.apellidos,
                p.documento,
                p.fecha_nacimiento,
                p.email,
                p.telefono,
                p.aceptacion_datos,
                p.fecha_aceptacion,
                p.fecha_registro,
                r.modalidad,
                r.nombre_usuario,
                pf.nombre AS perfil_ganador,
                r.puntos_psorica,
                r.puntos_psicotica,
                r.puntos_sifilitica,
                r.puntos_tuberculinica,
                r.puntos_carcinogenica,
                r.fecha

            FROM resultados AS r

            LEFT JOIN participantes AS p
                ON p.id = r.participante_id

            LEFT JOIN perfiles AS pf
                ON pf.id = r.perfil_ganador_id

            ORDER BY
                r.fecha DESC,
                r.id DESC
        '
    );


/* =====================================================
   ESCRIBIR FILAS
===================================================== */

while (
    $fila =
        $consulta->fetch(PDO::FETCH_ASSOC)
) {

    fputcsv(
        $salida,
        [
            $fila['resultado_id'],
            $fila['participante_id'],
            $fila['nombre'],
            $fila['apellidos'],
            $fila['documento'],
            $fila['fecha_nacimiento'],
            $fila['email'],
            $fila['telefono'],
            (int) $fila['aceptacion_datos'] === 1
                ? 'Sí'
                : 'No',
            $fila['fecha_aceptacion'],
            $fila['fecha_registro'],
            $fila['modalidad'],
            $fila['nombre_usuario'],
            $fila['perfil_ganador'],
            $fila['puntos_psorica'],
            $fila['puntos_psicotica'],
            $fila['puntos_sifilitica'],
            $fila['puntos_tuberculinica'],
            $fila['puntos_carcinogenica'],
            $fila['fecha']
        ],
        ';'
    );

}


fclose($salida);
exit;