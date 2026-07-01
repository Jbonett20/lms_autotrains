<?php

use Notas as GlobalNotas;

class Notas
{

	public function corregirNotas()
	{
		include_once('../../config/init_db.php');
		@session_start();

		$query_usr = "SELECT actus.*, sch.schedule_id from ludus_activities_user actus
							inner join ludus_activities_schedule sch
								on actus.activity_schedule_id = sch.activity_schedule_id
								group by actus.module_result_usr_id;";
		$A_usuarios = DB::query($query_usr);
		
		$contador = 0;
		foreach ($A_usuarios as $key => $value) {

			$user_id 		= $value['user_id'];
			$schedule_id	= $value['schedule_id'];

			$query_res = "SELECT sum( ROUND( (moac.porcentaje * actus.resultado / 100), 0 ) ) score_final, actus.module_result_usr_id, moac.module_id
										from ludus_activities_schedule act
											inner join ludus_activities_user actus
												on act.activity_schedule_id = actus.activity_schedule_id
													and actus.user_id = $user_id
											inner join ludus_modules_activities moac
												on act.activity_id = moac.activity_id
										where act.schedule_id = $schedule_id";
			$datos = DB::queryFirstRow($query_res);
			$score_final = $datos['score_final'];
			$module_result_usr_id = $datos['module_result_usr_id'];
			$module_id = $datos['module_id'];
			
			echo $update_nota = "UPDATE ludus_modules_results_usr set score = $score_final, module_id = $module_id where module_result_usr_id = $module_result_usr_id;";
			$update = DB::query($update_nota );

			if( $update ){
				$contador = $contador +1;
			}

			echo ' -- user_id = '.$user_id."<br>";
		}

		echo $contador." Notas actualiadas";

	}
}

$objNOtas = new Notas();
$objNOtas->corregirNotas();