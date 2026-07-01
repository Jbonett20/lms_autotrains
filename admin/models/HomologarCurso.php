<?php

class HomologarCurso
{
    public static function consultaCursoHomologado($module_result_usr_id, $usuarioid, $score)
    {
        include_once('../../config/init_db.php');

        try {
            if($score<80){
                return null;
            }
            $moduleid = DB::queryFirstField("SELECT
                            lmur.module_id
                        FROM
                            ludus_modules_results_usr lmur
                        WHERE
                            lmur.module_result_usr_id = %i
                            ", $module_result_usr_id);
            if (empty($moduleid)) {
                return null;
            }
            $cursoid = DB::queryFirstField("SELECT
                            m.course_id
                        FROM
                            ludus_modules m
                        WHERE
                            m.module_id = %i
                            ", $moduleid);
            if (empty($cursoid)) {
                return null;
            }


            $query_sql = "SELECT
                            lch.module_id
                        FROM
                            ludus_courses c
                        INNER JOIN(
                            SELECT
                                lc.course_id,
                                lc.course,
                                lm.module_id,
                                lm.module
                            FROM
                                ludus_courses lc
                            INNER JOIN ludus_modules lm ON
                                lm.course_id = lc.course_id
                            WHERE
                                lc.type IN('VCT', 'ILT')
                        ) AS lch
                        ON
                            lch.course_id = c.homologar_curso_id
                        WHERE
                            c.course_id = %i";
            $result = DB::queryFirstRow($query_sql, $cursoid);
            if (empty($result)) {
                return null;
            }
            $insertUpdate = self::obtenerNotaHomologada(['user_id' => $usuarioid, 'module_id' => $result['module_id']]);
            return  empty($insertUpdate) ? self::insertarNota(['user_id' => $usuarioid, 'module_id' => $result['module_id'], 'nota' => $score]) : self::actulaizarNota(['user_id' => $usuarioid, 'module_result_usr_id' => $insertUpdate['module_result_usr_id'], 'nota' => $score]);
        } catch (Exception $e) {
            throw new Exception("Error al consultar curso homologado: " . $e->getMessage());
        }
    }
    public static function obtenerNotaHomologada($data)
    {
        include_once('../../config/init_db.php');

        try {
            $query_sql = "SELECT
                            lmur.module_result_usr_id,
                            lmur.score
                        FROM
                            ludus_modules_results_usr lmur
                        WHERE
                            lmur.user_id = %i
                            AND lmur.module_id = %i";
            $result = DB::queryFirstRow($query_sql, $data['user_id'], $data['module_id']);
            if (empty($result)) {
                return null;
            }
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error al obtener nota del curso homologado: " . $e->getMessage());
        }
    }
    public static function insertarNota($data)
    {
        include_once('../../config/init_db.php');

        try {
            DB::insert('ludus_modules_results_usr', [
                'user_id' => $data['user_id'],
                'module_id' => $data['module_id'],
                'score' => $data['nota'],
                'approval' => ($data['nota'] >= 80) ? 'SI' : 'NO',
                'status_id' => 5
            ]);
            return true;
        } catch (Exception $e) {
            throw new Exception("Error al insertar nota del curso homologado: " . $e->getMessage());
        }
    }
    public static function actulaizarNota($data)
    {
        include_once('../../config/init_db.php');

        try {
            DB::update('ludus_modules_results_usr', [
                'score' => $data['nota'],
                'approval' => ($data['nota'] >= 80) ? 'SI' : 'NO',
            ], "user_id=%i AND module_result_usr_id=%i", $data['user_id'], $data['module_result_usr_id']);
            return true;
        } catch (Exception $e) {
            throw new Exception("Error al actualizar nota del curso homologado: " . $e->getMessage());
        }
    }
}
