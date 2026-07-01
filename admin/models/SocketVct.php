<?php

declare(strict_types=1);
require_once("../../config/init_db.php");
class SocketVct
{
    public static function mdlConectados(String $schedule): array
    {
        DB::$error_handler = false; 
        DB::$throw_exception_on_error = true;
        $data = [];
        try {
            $data["error"] = false;
            $data["msj"] = "Operacion Exitosa";
            $data["datos"] = DB::query("SELECT
                                            lu.first_name,
                                            lu.last_name,
                                            lu.identification,
                                            lh.headquarter,
                                            lu.image,
                                            lcsv.*
                                        FROM
                                            ludus_conect_socket_vct lcsv
                                        INNER JOIN ludus_users lu ON
                                            lu.user_id = lcsv.user_id
                                        INNER JOIN ludus_headquarters lh ON
                                            lh.headquarter_id = lu.headquarter_id
                                        WHERE
                                            lcsv.shedule_id = $schedule AND lcsv.fecha_desconectado IS NULL
                                        GROUP BY
                                            lcsv.user_id");
        } catch (MeekroDBException $e) {
            $data["error"] = true;
            $data["msj"] = $e->getQuery();
            $data["datos"] = [];
        }

        DB::$error_handler = 'meekrodb_error_handler';
        DB::$throw_exception_on_error = false;
        return $data;
    }
}
