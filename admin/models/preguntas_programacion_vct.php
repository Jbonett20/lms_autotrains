<?php

declare(strict_types=1);
class Preguntasvct
{

    public static function getPregunta(int $question_id, int $userId, int $schedule_id): array
    {
        include_once('../../config/init_db.php');
        DB::$error_handler = false; // since we're catching errors, don't need error handler
        DB::$throw_exception_on_error = true;

        $data = [];
        try {
            $existePreguntaVct = DB::queryFirstRow("SELECT  *
                                                FROM
                                                    ludus_preguntas_programacion_vct
                                                WHERE
                                                    schedule_id = $schedule_id
                                                AND
                                                    user_id = $userId
                                                AND 
                                                    question_id = $question_id");
            if (empty($existePreguntaVct) || is_null($existePreguntaVct)) {
                return  [];
            } else {
                return  $existePreguntaVct;
            }
        } catch (MeekroDBException $e) {
            echo "Error: " . $e->getMessage() . "<br>\n"; // something about duplicate keys
            echo "SQL Query: " . $e->getQuery() . "<br>\n"; // INSERT INTO accounts...
        }
        DB::disconnect();
        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        return $data;
    }

    public static function addPregunta(int $question_id, int $userId, int $schedule_id): array
    {
        include_once('../../config/init_db.php');
        DB::$error_handler = false; // since we're catching errors, don't need error handler
        DB::$throw_exception_on_error = true;

        try {
            $data = [];
            $addPregunta = DB::insert('ludus_preguntas_programacion_vct', [
                'schedule_id' => $schedule_id,
                'user_id' => $userId,
                'question_id' => $question_id,
            ]);

            if (!empty($addPregunta)) {
                $data['error'] = false;
                $data['msg'] = "datos Guardados Correctamente";
            }

            return $data;
        } catch (MeekroDBException $e) {
            $data['error'] = true;
            $data['msg'] = "Error al Guardar los Datos";
            echo "Error: " . $e->getMessage() . "<br>\n"; // something about duplicate keys
            echo "SQL Query: " . $e->getQuery() . "<br>\n"; // INSERT INTO accounts...
        }
        DB::disconnect();
        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
    }

    public static function updatePregunta(int $question_id, int $userId, int $schedule_id)
    {
        include_once('../../config/init_db.php');
        DB::$error_handler = false; // since we're catching errors, don't need error handler
        DB::$throw_exception_on_error = true;
        try {
            $consultarIdpregunta = Preguntasvct::getPregunta($question_id,  $userId,  $schedule_id);

            if (!empty($consultarIdpregunta)) {
                $data = [];
                $preguntaId = $consultarIdpregunta['pregunta_programacion_vct_id'];
                $fechaInicio  = $consultarIdpregunta['fecha_inicio'];
                $fechaFin = date("Y-m-d h:s:i");
                
                  $conectadosSoket = Preguntasvct::getConectados($fechaInicio,$fechaFin,$schedule_id);
                    

                $updatePregunta = DB::update('ludus_preguntas_programacion_vct', [
                    'fecha_fin' => $fechaFin, //TODO:FECHA FIN 
                    'estado' => 1,
                    'conectados' =>  $conectadosSoket['cantidad'],
                    'conectados_ids' => $conectadosSoket['conectados_id']
                ], 'pregunta_programacion_vct_id=%i', $preguntaId);

                if (!empty($updatePregunta)) {
                    $data['error'] = false;
                    $data['msg'] = "datos Editados Correctamente";
                }
                return $data;
            }
        } catch (MeekroDBException $e) {
            $data['error'] = true;
            $data['msg'] = "Error al Guardar los Datos";
            echo "Error: " . $e->getMessage() . "<br>\n"; // something about duplicate keys
            echo "SQL Query: " . $e->getQuery() . "<br>\n"; // INSERT INTO accounts...
        }
        DB::disconnect();
        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
    }

    /* consultar  */ // TODO: REVISAR

    public static function getConectados(string $fechaInicio, string $fechaFin, int $schedule):array
    {
        include_once('../../config/init_db.php');
        $conectados = DB::queryFirstRow ("SELECT
                                    COUNT(DISTINCT user_id) AS cantidad,
                                    GROUP_CONCAT(DISTINCT user_id) AS conectados_id
                                FROM
                                    ludus_conect_socket_vct
                                WHERE
                                    shedule_id = $schedule AND(
                                                        fecha_desconectado IS NULL
                                                        OR fecha_desconectado BETWEEN '{$fechaInicio}'
                                                        AND '{$fechaFin}'
        )");
      
        return   $conectados;
    }
}
