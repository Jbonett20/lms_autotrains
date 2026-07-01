<?php
Class ReporteNotas {

	public function getCursos(){
		include_once('../config/init_db.php');
		$query = "SELECT * FROM ludus_courses;";
		$Rows_config = DB::query($query);
		return $Rows_config;
	}

	public static function getReporte( $p ){
		extract($p);
		include_once('../config/init_db.php');
		$query = "SELECT co.course, co.course_id, mo.* from ludus_modules mo
					inner join ludus_courses co
						on mo.course_id = co.course_id
						and co.course_id = $course_id;";
		$Rows_config = DB::query($query);

		// echo '<pre>';
		// print_r($Rows_config);
		// echo '</pre>';
		// die();
		$in = "0";
		foreach ($Rows_config as $key => $value) {
			$in .= ', '.$value['module_id'];
		}

		$query = "SELECT sch.schedule_id, max(more.score) score, u.user_id, u.first_name, u.last_name, u.identification, mo.module_id, mo.module
					FROM ludus_modules_results_usr more
							inner join ludus_invitation inv
								on more.invitation_id = inv.invitation_id
							inner join ludus_schedule sch
								on inv.schedule_id = sch.schedule_id
							inner join ludus_users u
								on more.user_id = u.user_id
							inner join ludus_modules mo
								on more.module_id = mo.module_id
							inner join ludus_courses co on mo.course_id = co.course_id
					where more.module_id in( $in )
					group by u.identification, more.module_id
					order by sch.schedule_id, u.identification, mo.module_id;";
		$Rows = DB::query($query);
		
		$usr_in = 0;
		foreach ($Rows as $key => $value) {
			$usr_in .= ', '.$value['user_id'];
		}

		$query = "SELECT identification, first_name, last_name, user_id from ludus_users where user_id in ($usr_in)";
		$Rows_u = DB::query($query);

		$datos = array();
		$datos['mod'] = $Rows_config;
		$datos['usr_notas'] = $Rows;
		$datos['usr'] = $Rows_u;

		return $datos;
	}

        
}
