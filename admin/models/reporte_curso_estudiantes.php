<?php
require '../../config/init_db.php';

class Reporte
{
  // FUNCION QUE RETORNA TODA LA DATA PARA EL REPORTE EN EXCEL
  public static function mdlResultado($curso, $fecha)
  {
    $schedulesCurso   = Reporte::mdlSchedule($curso, $fecha); // PROGRAMACIONES ID POR FECHA DEL CURSO
    $usuarios         = Reporte::mdlUsuarioCurso($schedulesCurso["schedules"]); // USUARIOS INVITADOS AL CURSO EN ESTAS PROGRAMACIONES
    $modulos          = Reporte::mdlModulosCursos($curso); // MODULOS DEL CURSO
    $activiadesCurso  = Reporte::mdlActividadesModuloCurso($curso, $schedulesCurso["schedules"]); // ACTIVIDADES DEL CURSO
    foreach (@$usuarios as $key => $value) {
      foreach ($activiadesCurso as $key2 => $value2) {
        $activiadesCurso[$key2]["nota"] = DB::queryFirstField("SELECT
                        mru.score
                    FROM
                        ludus_invitation i
                    INNER JOIN ludus_modules_results_usr mru ON
                        mru.invitation_id = i.invitation_id
                    WHERE
                        mru.user_id ='{$value["user_id"]}' 
                        AND i.schedule_id = '{$value2["schedule_id"]}' 
                        AND mru.module_id = '{$value2["module_id"]}'");
      }
      $usuarios[$key]["modulos"] = $activiadesCurso;
    }
    
    $data["header_modulos"] = @$activiadesCurso;
    $data["reporte"] = @$usuarios;
    return $data;
  }

  // USUARIOS INVITADOS A LA PROGRAMACION DEL CURSO SEGUN LA FECHA ESCOGIDA
  public static function mdlUsuarioCurso($schedules)
  {
    return DB::query("SELECT
                          u.user_id,
                          CONCAT(
                              UPPER(u.first_name),
                              ' ',
                              UPPER(u.last_name)
                          ) nombre_completo,
                          u.identification,
                          GROUP_CONCAT(i.invitation_id) invitaciones
                      FROM
                          ludus_invitation i
                      INNER JOIN ludus_users u ON
                          u.user_id = i.user_id
                      WHERE
                          i.schedule_id IN($schedules)
                      GROUP BY
                          i.user_id
                      ORDER BY
                          nombre_completo ASC");
  }

  // LISTADO DE TODO LOS CURSOS
  public static function mdlCursos()
  {
    $cursos = DB::query("SELECT course_id, concat(upper(course),' - ', newcode) course FROM ludus_courses ORDER BY course;");
    return $cursos;
  }

  // FECHAS DE TODAS LAS PROGRAMACIONES DE UN CURSO
  public static function mdlProgramacionesCurso($curso)
  {
    $fechas = DB::query("SELECT
                            DATE_FORMAT(date_creation, '%Y-%m-%d') fecha
                        FROM
                            ludus_schedule
                        WHERE
                            course_id = $curso
                        GROUP BY
                            fecha
                        ORDER BY
                            fecha
                        DESC");
    return $fechas;
  }

  // PROGRAMACIONES ID POR FECHA DEL CURSO
  public static function mdlSchedule($curso, $fecha)
  {
    $fechas = DB::queryFirstRow("SELECT
                            GROUP_CONCAT(schedule_id) schedules
                        FROM
                            ludus_schedule
                        WHERE
                            course_id = $curso
                            AND date_format(date_creation, '%Y-%m-%d') = '$fecha'");
    return $fechas;
  }

  // RESULTADOS DE LA EVALUACION DE CADA ESTUDIANTE
  public static function mdlResultadoEvaluacionEstudiante($eval, $usuario)
  {
    $data = DB::query("SELECT
                        a.review_id,
                        a.reviews_answer_id,
                        -- ad.result,
                        -- q.question,
                        -- q.code,
                        -- ans.answer,
                        -- ans.result AS res_ans,
                        -- rq.value AS valor,
                        COUNT(*) AS total,
                        (CASE WHEN ans.result = 'SI' THEN (SUM(rq.value)) ELSE 0 END) buenas,
                        (CASE WHEN ans.result = 'NO' THEN (SUM(rq.value)) ELSE 0 END) malas
                    FROM
                        ludus_reviews_answer a 
                        INNER JOIN ludus_reviews_answer_detail ad ON ad.reviews_answer_id = a.reviews_answer_id
                        INNER JOIN ludus_questions q ON q.question_id = ad.question_id  
                        INNER JOIN ludus_answers ans ON ans.answer_id = ad.answer_id 
                        INNER JOIN ludus_reviews_questions rq ON rq.question_id = ad.question_id
                    WHERE
                        a.review_id = $eval 
                        AND a.user_id = $usuario  
                        AND rq.review_id = $eval 
                        -- AND ad.reviews_answer_id = 264 
                        GROUP BY 
                        ad.result;");
    return $data;
  }

  // MODULOS DEL CURSO
  public static function mdlModulosCursos($curso)
  {
    $modulos = DB::query("SELECT module_id, module FROM ludus_modules WHERE course_id = $curso");
    return $modulos;
  }

  // ACTIVIDADES DEL CURSO POR MODULOS
  public static function mdlActividadesModuloCurso($curso, $schedule)
  {
    $actividades =  DB::query("SELECT
                                    acs.activity_schedule_id,
                                    acs.activity_id,
                                    acs.schedule_id,
                                    mac.module_id,
                                    upper(m.module) modulo,
                                    upper(mac.tipo) tipo
                                FROM
                                    ludus_activities_schedule acs
                                INNER JOIN ludus_modules_activities mac ON
                                    mac.activity_id = acs.activity_id
                                INNER JOIN ludus_modules m ON
                                    m.module_id = mac.module_id
                                WHERE
                                    acs.schedule_id IN($schedule) AND mac.module_id IN(
                                    SELECT
                                        module_id
                                    FROM
                                        ludus_modules
                                    WHERE
                                        course_id = $curso
                                )
                                GROUP BY
                                    mac.activity_id,
                                    mac.module_id
                                ORDER BY
                                    mac.orden");
    return $actividades;
  }

}
// echo '<pre>';
// $reporte = Reporte::mdlResultadoEvaluacionEstudiante(7, 934); //evaluacion por usuario
// $reporte = Reporte::mdlCursos(); //Todos los cursos
// $reporte = Reporte::mdlProgramacionesCurso(82); // fecha de programaciones del curso
// $reporte = Reporte::mdlResultado(82, '2022-02-24'); // fecha de programaciones del curso
// return $reporte;