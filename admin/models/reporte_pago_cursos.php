<?php
Class Reporte_pagos {
	
	function getCoursesTeacher($p){
		extract($p);
		include_once('../../config/init_db.php');
		@session_start();
        
		$query = "SELECT mo.module_id, mo.module, co.course_id, co.course, sch.schedule_id, sch.start_date, sch.end_date, sch.status_id, sch.teacher_id
									from ludus_modules mo
									INNER join ludus_schedule sch
										on mo.module_id = sch.module_id
									INNER join ludus_courses co
										on mo.course_id = co.course_id
									WHERE 
									sch.start_date BETWEEN '$fecha_inicial 00:00:00' and '$fecha_final 23:59:59'";
									
		$Rows_config = DB::query($query);
		return $Rows_config;
	}// fin CrearCalificacion

	function getAcitivitieUser($p){
		extract($p);
		include_once('../../config/init_db.php');
		@session_start();
		$query_ModulesCourse = "SELECT inv.invitation_id, u.user_id, u.first_name, u.last_name, u.identification, co.course, mo.module, inv.pago FROM ludus_schedule s
									INNER JOIN ludus_courses co
										on s.course_id = co.course_id
									INNER JOIN ludus_modules mo
										on s.module_id = mo.module_id
									INNER JOIN ludus_invitation inv
										on s.schedule_id = inv.schedule_id
									INNER JOIN ludus_users u
										on inv.user_id = u.user_id
									where s.schedule_id = $schedule_id;";
		$Rows_config = DB::query($query_ModulesCourse);
		return $Rows_config;
	}// fin CrearCalificacion


	function calificar($p){
		include_once('../../config/init_db.php');
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$NOW_data 	= date("Y-m-d")." ".date("H").":".date("i:s");
		$registros = 0;
		$Rows_config = false;
		foreach ($p as $key => $value) {
			$query_ModulesCourse = "UPDATE ludus_invitation SET pago = '{$value['pago']}' WHERE invitation_id = {$value['invitation_id']};";
			$Rows_config = DB::query($query_ModulesCourse);
		}

		$res = array();
		if( $Rows_config ){
			$res['error'] = false;
			$res['msj'] = "Pagos guardados correctamente";
		}else{
			$res['error'] = true;
			$res['msj'] = "No se realizaron cambios";
		}
		return $res;
	}// fin CrearCalificacion
}
