<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/conexion.php';


/* =====================================================
   COMPROBAR QUE EXISTEN PUNTUACIONES
===================================================== */

if (
    !isset($_SESSION['puntos']) ||
    !is_array($_SESSION['puntos'])
) {

    header('Location: ../index.php');
    exit;

}


/* =====================================================
   PERSONALIDADES
===================================================== */

$personalidades = [

    'psorica' => 'PSÓRICA',

    'psycotica' => 'PSICÓTICA',

    'sifilitica' => 'SIFILÍTICA',

    'tuberculinica' => 'TUBERCULÍNICA',

    'carcinogenica' => 'CARCINOGÉNICA'

];


/* =====================================================
   NORMALIZAR PUNTUACIONES
===================================================== */

$puntos = [];


foreach ($personalidades as $clave => $nombre) {

    $puntos[$clave] =
        isset($_SESSION['puntos'][$clave])
            ? max(
                0,
                (int) $_SESSION['puntos'][$clave]
            )
            : 0;

}


/* =====================================================
   COMPROBAR QUE HAYA ALGÚN PUNTO
===================================================== */

$totalPuntos = array_sum($puntos);


if ($totalPuntos <= 0) {

    header('Location: ../index.php');
    exit;

}


/* =====================================================
   ENCONTRAR LA PUNTUACIÓN MÁS ALTA
===================================================== */

$puntuacionMaxima = max($puntos);


/* =====================================================
   DETECTAR EMPATES
===================================================== */

$ganadoras = [];


foreach ($puntos as $clave => $puntuacion) {

    if ($puntuacion === $puntuacionMaxima) {

        $ganadoras[] = $clave;

    }

}


/* =====================================================
   ELEGIR GANADORA

   En caso de empate se elige aleatoriamente
   una de las personalidades empatadas.
===================================================== */

$indiceGanador = array_rand($ganadoras);

$claveGanadora = $ganadoras[$indiceGanador];


/* =====================================================
   GUARDAR RESULTADO EN SESIÓN
===================================================== */

$_SESSION['resultado'] = [

    'clave' =>
        $claveGanadora,

    'nombre' =>
        $personalidades[$claveGanadora],

    'puntuacion' =>
        $puntos[$claveGanadora],

    'puntos' =>
        $puntos,

    'empate' =>
        count($ganadoras) > 1,

    'empatadas' =>
        $ganadoras

];


/* =====================================================
   FUNCIÓN PARA NORMALIZAR EL NOMBRE DE UN PERFIL
===================================================== */

function normalizarNombrePerfil(
    string $nombre
): string {

    $nombre = trim($nombre);

    if (function_exists('mb_strtolower')) {

        $nombre = mb_strtolower(
            $nombre,
            'UTF-8'
        );

    } else {

        $nombre = strtolower($nombre);

    }


    $nombre = str_replace(
        [
            'á',
            'é',
            'í',
            'ó',
            'ú',
            'ü',
            'ñ'
        ],
        [
            'a',
            'e',
            'i',
            'o',
            'u',
            'u',
            'n'
        ],
        $nombre
    );


    $nombre = preg_replace(
        '/[^a-z]/',
        '',
        $nombre
    ) ?? '';


    /*
    La clave interna del juego utiliza "psycotica",
    pero en la base de datos podría aparecer como
    "psicótica".
    */

    if ($nombre === 'psicotica') {

        return 'psycotica';

    }


    return $nombre;

}


/* =====================================================
   GUARDAR LA PARTIDA EN LA BASE DE DATOS
===================================================== */

/*
Esta comprobación evita que la misma partida se inserte
dos veces si se vuelve a ejecutar este archivo.
*/

if (!isset($_SESSION['resultado_guardado_id'])) {

    try {

        $pdo->beginTransaction();


        /* =================================================
           OBTENER LOS PERFILES DE LA BASE DE DATOS
        ================================================= */

        $consultaPerfiles = $pdo->query(
            '
                SELECT
                    id,
                    nombre
                FROM perfiles
            '
        );

        $perfilesBaseDeDatos =
            $consultaPerfiles->fetchAll();


        $idsPerfiles = [];


        foreach (
            $perfilesBaseDeDatos
            as $perfilBaseDeDatos
        ) {

            $clavePerfil =
                normalizarNombrePerfil(
                    (string) $perfilBaseDeDatos['nombre']
                );


            $idsPerfiles[$clavePerfil] =
                (int) $perfilBaseDeDatos['id'];

        }


        if (
            !isset(
                $idsPerfiles[$claveGanadora]
            )
        ) {

            throw new RuntimeException(
                'No se ha encontrado el perfil ganador en la base de datos.'
            );

        }


        $perfilGanadorId =
            $idsPerfiles[$claveGanadora];


        /* =================================================
           MODALIDAD DE PARTICIPACIÓN
        ================================================= */

        $modalidad =
            isset($_SESSION['modalidad_participacion'])
                ? (string) $_SESSION['modalidad_participacion']
                : 'anonima';


        if (
            $modalidad !== 'identificada' &&
            $modalidad !== 'anonima'
        ) {

            $modalidad = 'anonima';

        }


        $participanteId = null;
        $nombreUsuario = 'Anónimo';


        /* =================================================
           PARTICIPACIÓN IDENTIFICADA
        ================================================= */

        if (
            $modalidad === 'identificada' &&
            isset($_SESSION['paciente_temporal']) &&
            is_array($_SESSION['paciente_temporal'])
        ) {

            $paciente =
                $_SESSION['paciente_temporal'];


            $nombre =
                trim(
                    (string) (
                        $paciente['nombre'] ?? ''
                    )
                );


            $apellidos =
                trim(
                    (string) (
                        $paciente['apellidos'] ?? ''
                    )
                );


            $documento =
                trim(
                    (string) (
                        $paciente['documento'] ?? ''
                    )
                );


            $fechaNacimiento =
                trim(
                    (string) (
                        $paciente['fecha_nacimiento'] ?? ''
                    )
                );


            $email =
                trim(
                    (string) (
                        $paciente['email'] ?? ''
                    )
                );


            $telefono =
                trim(
                    (string) (
                        $paciente['telefono'] ?? ''
                    )
                );


            $fechaAceptacion =
                trim(
                    (string) (
                        $paciente['fecha_aceptacion'] ?? ''
                    )
                );


            if (
                $nombre === '' ||
                $apellidos === '' ||
                $fechaNacimiento === ''
            ) {

                throw new RuntimeException(
                    'Faltan datos obligatorios del paciente.'
                );

            }


            if ($fechaAceptacion === '') {

                $fechaAceptacion =
                    date('Y-m-d H:i:s');

            }


            $nombreUsuario =
                trim(
                    $nombre . ' ' . $apellidos
                );


            /* =============================================
               BUSCAR UN PARTICIPANTE YA EXISTENTE

               Primero por DNI/NIE y después por correo.
            ============================================= */

            $participanteExistente = null;


            if ($documento !== '') {

                $buscarParticipante =
                    $pdo->prepare(
                        '
                            SELECT id
                            FROM participantes
                            WHERE documento = :documento
                            LIMIT 1
                        '
                    );


                $buscarParticipante->execute(
                    [
                        'documento' =>
                            $documento
                    ]
                );


                $participanteExistente =
                    $buscarParticipante->fetch();

            }


            if (
                !$participanteExistente &&
                $email !== ''
            ) {

                $buscarParticipante =
                    $pdo->prepare(
                        '
                            SELECT id
                            FROM participantes
                            WHERE email = :email
                            LIMIT 1
                        '
                    );


                $buscarParticipante->execute(
                    [
                        'email' =>
                            $email
                    ]
                );


                $participanteExistente =
                    $buscarParticipante->fetch();

            }


            /* =============================================
               ACTUALIZAR PARTICIPANTE EXISTENTE
            ============================================= */

            if ($participanteExistente) {

                $participanteId =
                    (int) $participanteExistente['id'];


                $actualizarParticipante =
                    $pdo->prepare(
                        '
                            UPDATE participantes
                            SET
                                nombre = :nombre,
                                apellidos = :apellidos,
                                documento = :documento,
                                fecha_nacimiento = :fecha_nacimiento,
                                email = :email,
                                telefono = :telefono,
                                aceptacion_datos = 1,
                                fecha_aceptacion = :fecha_aceptacion
                            WHERE id = :id
                        '
                    );


                $actualizarParticipante->execute(
                    [
                        'nombre' =>
                            $nombre,

                        'apellidos' =>
                            $apellidos,

                        'documento' =>
                            $documento !== ''
                                ? $documento
                                : null,

                        'fecha_nacimiento' =>
                            $fechaNacimiento,

                        'email' =>
                            $email !== ''
                                ? $email
                                : null,

                        'telefono' =>
                            $telefono !== ''
                                ? $telefono
                                : null,

                        'fecha_aceptacion' =>
                            $fechaAceptacion,

                        'id' =>
                            $participanteId
                    ]
                );

            } else {

                /* =========================================
                   CREAR NUEVO PARTICIPANTE
                ========================================= */

                $insertarParticipante =
                    $pdo->prepare(
                        '
                            INSERT INTO participantes (
                                nombre,
                                apellidos,
                                documento,
                                fecha_nacimiento,
                                email,
                                telefono,
                                aceptacion_datos,
                                fecha_aceptacion
                            )
                            VALUES (
                                :nombre,
                                :apellidos,
                                :documento,
                                :fecha_nacimiento,
                                :email,
                                :telefono,
                                1,
                                :fecha_aceptacion
                            )
                        '
                    );


                $insertarParticipante->execute(
                    [
                        'nombre' =>
                            $nombre,

                        'apellidos' =>
                            $apellidos,

                        'documento' =>
                            $documento !== ''
                                ? $documento
                                : null,

                        'fecha_nacimiento' =>
                            $fechaNacimiento,

                        'email' =>
                            $email !== ''
                                ? $email
                                : null,

                        'telefono' =>
                            $telefono !== ''
                                ? $telefono
                                : null,

                        'fecha_aceptacion' =>
                            $fechaAceptacion
                    ]
                );


                $participanteId =
                    (int) $pdo->lastInsertId();

            }

        }


        /* =================================================
           GUARDAR RESULTADO
        ================================================= */

        $insertarResultado =
            $pdo->prepare(
                '
                    INSERT INTO resultados (
                        participante_id,
                        modalidad,
                        nombre_usuario,
                        perfil_ganador_id,
                        puntos_psorica,
                        puntos_psicotica,
                        puntos_sifilitica,
                        puntos_tuberculinica,
                        puntos_carcinogenica
                    )
                    VALUES (
                        :participante_id,
                        :modalidad,
                        :nombre_usuario,
                        :perfil_ganador_id,
                        :puntos_psorica,
                        :puntos_psicotica,
                        :puntos_sifilitica,
                        :puntos_tuberculinica,
                        :puntos_carcinogenica
                    )
                '
            );


        $insertarResultado->execute(
            [
                'participante_id' =>
                    $participanteId,

                'modalidad' =>
                    $modalidad,

                'nombre_usuario' =>
                    $nombreUsuario,

                'perfil_ganador_id' =>
                    $perfilGanadorId,

                'puntos_psorica' =>
                    $puntos['psorica'],

                'puntos_psicotica' =>
                    $puntos['psycotica'],

                'puntos_sifilitica' =>
                    $puntos['sifilitica'],

                'puntos_tuberculinica' =>
                    $puntos['tuberculinica'],

                'puntos_carcinogenica' =>
                    $puntos['carcinogenica']
            ]
        );


        $resultadoGuardadoId =
            (int) $pdo->lastInsertId();


        $pdo->commit();


        /* =================================================
           GUARDAR IDENTIFICADORES EN LA SESIÓN
        ================================================= */

        $_SESSION['resultado_guardado_id'] =
            $resultadoGuardadoId;


        $_SESSION['participante_guardado_id'] =
            $participanteId;


        unset(
            $_SESSION['error_guardado_resultado']
        );

    } catch (Throwable $error) {

        if ($pdo->inTransaction()) {

            $pdo->rollBack();

        }


        /*
        El usuario podrá ver su resultado aunque falle
        momentáneamente el guardado en la base de datos.
        */

        $_SESSION['error_guardado_resultado'] =
            'El resultado se ha calculado, pero no se ha podido guardar en el historial.';


        error_log(
            'Error guardando el resultado: ' .
            $error->getMessage()
        );

    }

}


/* =====================================================
   IR A LA PANTALLA DE RESULTADO
===================================================== */

header('Location: ../resultado.php');
exit;