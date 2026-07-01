<?php
Class ReportePwa {
	public static function getReporte($p){
		extract($p);
		include_once('../config/init_db.php');
		$query = "SELECT
                        CONCAT(u.first_name, ' ', u.last_name) AS nombre_completo,
                        u.identification,
                        DATE(l.date_creation) AS fecha_creacion,
                        l.ip_address,
                        l.origen,
                        l.device_type,
                        l.message
                    FROM
                        ludus_log l
                    INNER JOIN ludus_users u ON
                        l.user_id = u.user_id
                       WHERE l.date_creation BETWEEN '$start_date1' AND DATE_ADD('$end_date1', INTERVAL 1 DAY)
                       AND (
                        u.first_name LIKE '%$search_query%'
                        OR u.last_name LIKE '%$search_query%'
                        OR u.identification = '$search_query'
                    )
                    -- WHERE l.date_creation BETWEEN '$start_date1' AND '$end_date1'
                    ORDER BY
                        l.date_creation";
		$Rows_config = DB::query($query);
		return $Rows_config;
        // comentario
	}

        
}
