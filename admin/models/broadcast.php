<?php
class Broadcast
{

	function get_diapositivas( $conference_id )
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Class = new Database();
		$query_sql = "SELECT * FROM ludus_conferences_files where conference_id = $conference_id order by conference_file_id asc";
		$archivos = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		foreach ($archivos as $key => $value) {
			$info = new SplFileInfo($value['imagen']);
			$tipoArchivo = $info->getExtension();

			if (($tipoArchivo == 'png') or ($tipoArchivo == 'jpg') or ($tipoArchivo == 'jpeg')) {
				$archivos[$key]['imagen'] = "../assets/FilesForos/" . $value['imagen'];
			} elseif (($tipoArchivo == 'pdf') or ($tipoArchivo == 'mp4')) {
				$archivos[$key]['imagen'] = "../assets/FilesForos/" . $value['imagen'];
			} else {
				$archivos[$key]['imagen'] = "../assets/FilesForos/" . $value['imagen'];
				$archivos[$key]['preg'] = 'rep_vct_respuestas.php?token=' . md5(time()) . '&question_id=' . $value['question_id'];
			}
		}
		unset($DataBase_Class);

		return $archivos;
	} //fin funcion consultaRegistros

	function cambiardiapositiva($conference_file_id, $conference_id)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Class = new Database();

		$query_sql = "UPDATE ludus_conferences_files set status_id = 2 where conference_id = $conference_id;";
		$DataBase_Class->SQL_Update($query_sql);

		$query_sql_2 = "UPDATE ludus_conferences_files set status_id = 1 WHERE conference_file_id = '$conference_file_id';";
		$Rows_config = $DataBase_Class->SQL_Update($query_sql_2);

		if ($Rows_config > 0) {
			$datos = ["resultado" => "SI", 'id' => $conference_file_id];
		} else {
			$datos = ["resultado" => "NO", 'error' => $conference_file_id];
		}
		unset($DataBase_Class);
		return $datos;
	} //fin funcion set_diapositiva_actual()

	function getBroadcast($conference_id)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT c.*, u.user_id as teacher_id, u.first_name, u.last_name FROM ludus_conferences c
		inner join ludus_users u
			on u.user_id = c.creator 
		where c.conference_id = $conference_id;"; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	} //fin funcion consultaRegistroDetail

	function DetProgramacion($schedule_id, $prof = "")
	{
		include_once($prof . '../config/init_db.php');
		@session_start();
		$query_sql = "SELECT s.*, u.first_name, u.last_name, u.identification, u.image
					FROM ludus_schedule s, ludus_users u
					WHERE s.teacher_id = u.user_id AND s.schedule_id = $schedule_id "; //LIMIT 0,20
		$Rows_config = DB::queryFirstRow($query_sql);

		$query_validacion = "SELECT * from ludus_invitation WHERE schedule_id = $schedule_id and status_id <> 1;";
		$validacion = DB::query($query_validacion);
		$Rows_config['curso_cerrado'] = isset($validacion) && count($validacion) > 0 ? "si" : "no";

		return $Rows_config;
	}


	public function consultaComentarios($conference_id)
	{
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		include_once('../config/database.php');
		include_once('../config/config.php');

		$query_sql = "SELECT c.*, u.user_id, u.first_name, u.last_name, u.image,
		CASE
			WHEN u.user_id = $idQuien THEN 'right'
			ELSE 'left' 
			END as chat,
		CASE
			WHEN u.user_id != $idQuien THEN 'right' 
			ELSE 'left'
			END as tiempo
			FROM ludus_users u, ludus_conferences_reply c
			WHERE u.user_id = c.user_id AND c.conference_id = $conference_id order by c.conference_reply_id asc";
		$dataBase_Class = new Database();
		$Rows_config = $dataBase_Class->SQL_SelectMultipleRows($query_sql);
		foreach ($Rows_config as $key => $value) {
			$Rows_config[$key]['fecha'] = substr($value['date_creation'], 0, 10);
			$Rows_config[$key]['hora'] = date("g:i a", strtotime(substr($value['date_creation'], -8, 8)));
		}
		unset($dataBase_Class);
		return $Rows_config;
	}

	public function nuevomsj($conference_id, $conference_reply, $idmsj)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$user_id = $_SESSION['idUsuario'];
		$date_creation = date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
		$query_sql = "INSERT INTO ludus_conferences_reply
							(
							conference_id,
							user_id,
							date_creation,
							conference_reply,
							status_id,
							conference_fk,
							likes,
							pais)
							VALUES
							(
							$conference_id,
							$user_id,
							'$date_creation',
							'$conference_reply',
							1,
							0,
							0,
							1);";
		$dataBase_Class = new Database();
		$resultado = $dataBase_Class->SQL_Insert($query_sql);

		$res = array();
		if ($resultado > 0) {
			$res['error'] = false;
			$res['time'] = substr($date_creation, 0, 10) . ' ' . date("g:i a", strtotime(substr($date_creation, -8, 8)));
			$res['idmsj'] = $idmsj;
		} else {
			$res['error'] = true;
			$res['idmsj'] = $idmsj;
		}

		unset($dataBase_Class);
		return $res;
	}

	public function msjNuevos($conference_id, $msj_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$query_sql = "SELECT co.*, u.image, u.first_name, u.last_name
				FROM ludus_conferences_reply co
						INNER JOIN ludus_users u
							on co.user_id = u.user_id
							and co.conference_id = $conference_id
							and co.conference_reply_id  > $msj_id
							and co.user_id <> $idQuien
							order by conference_reply_id asc";
		$dataBase_Class = new Database();
		$resultado = $dataBase_Class->SQL_SelectMultipleRows($query_sql);
		$res = array();
		foreach ($resultado as $key => $value) {
			$resultado[$key]['time'] = substr($value['date_creation'], 0, 10) . ' ' . date("g:i a", strtotime(substr($value['date_creation'], -8, 8)));
		}

		$res['msj'] = $resultado;
		$res['msj_id'] =  count($resultado) > 0 ? $resultado[(count($resultado) - 1)]['conference_reply_id'] : $msj_id;
		unset($dataBase_Class);
		return $res;
	}

	public function diapositivaActual($conference_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');

		$query_sql = "SELECT * from ludus_conferences_files where conference_id = $conference_id and status_id = 1";
		$dataBase_Class = new Database();
		$resultado = $dataBase_Class->SQL_SelectRows($query_sql);

		if (is_null($resultado)) {
			$resultado = array();
		} else {
			$resultado['imagen'] = '../assets/FilesForos/' . $resultado['imagen'];
		}

		unset($dataBase_Class);
		return $resultado;
	}

	public function inscribirseCurso($module_id, $idCourse, $schedule_id, $prof = "")
	{
		@session_start();
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		if (!isset($_SESSION['idUsuario'])) {
			$idQuien = 0;
		} else {
			$idQuien = $_SESSION['idUsuario'];
		}
		$insertSQL_EE = "INSERT INTO ludus_inscriptions (user_id,course_id,status_id,date_creation,schedule_id, module_id) VALUES ('$idQuien','$idCourse',1,NOW(),$schedule_id, $module_id) "; //LIMIT 0,20
		$dataBase_Class = new Database();
		$resultado = $dataBase_Class->SQL_Insert($insertSQL_EE);
		unset($dataBase_Acciones);
		return $resultado;
	}

	public function yaInscrito($user, $schedule_id, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		$query_sql = "SELECT COUNT(user_id) as cantidad FROM ludus_inscriptions
			WHERE schedule_id = $schedule_id AND user_id = $user AND status_id = 1"; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config['cantidad'];
	}

	public function invitado($user, $schedule_id, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		$query_sql = "SELECT COUNT(user_id) as cantidad FROM ludus_invitation
			WHERE schedule_id = $schedule_id AND user_id = $user"; //status_id = 1 LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config['cantidad'];
	}


	// levantar la mano
	public function levantarMano($p)
	{
		extract($p);
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$date_creation = date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
		$dataBase_Class = new Database();

		$query_valida = "SELECT * FROM ludus_hand_up where schedule_id = $schedule_id and status_id = 2 and user_id = $idQuien;";
		$resultado = $dataBase_Class->SQL_SelectMultipleRows($query_valida);
		count($resultado);

		$res = array();
		if (count($resultado) > 0) {
			unset($dataBase_Class);
			$res['error'] = true;
			$res['msj'] = 'Se encuentra en espera';
			return $res;
		}

		$query_sql = "INSERT INTO ludus_hand_up
						(
						user_id,
						schedule_id,
						status_id,
						date_creation)
						VALUES
						(
						'$idQuien',
						'$schedule_id',
						2,
						'$date_creation')";
		$resultado = $dataBase_Class->SQL_Insert($query_sql);

		if ($resultado > 0) {
			$res['error'] = false;
		} else {
			$res['error'] = true;
		}

		unset($dataBase_Class);
		return $res;
	}

	public function quienLevanto($schedule_id)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT us.user_id, us.first_name, us.last_name
						from ludus_hand_up hu
								INNER JOIN ludus_users us
									on hu.user_id = us.user_id
									and hu.schedule_id = $schedule_id and hu.status_id = 2;"; //status_id = 1 LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}

	public function autorizarAlumno($p)
	{
		extract($p);
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "UPDATE ludus_hand_up set status_id = 1 where schedule_id = $schedule_id and user_id = $user_id"; //status_id = 1 LIMIT 0,20
		$DataBase_Class = new Database();
		$resultado = $DataBase_Class->SQL_Update($query_sql);
		unset($DataBase_Class);

		if ($resultado > 0) {
			$res['error'] = false;
		} else {
			$res['error'] = true;
		}

		return $res;
	}

	public function quitarNotificaciones($schedule_id)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "UPDATE ludus_hand_up set status_id = 3 where schedule_id = $schedule_id"; //status_id = 1 LIMIT 0,20
		$DataBase_Class = new Database();
		$resultado = $DataBase_Class->SQL_Update($query_sql);
		unset($DataBase_Class);

		if ($resultado > 0) {
			$res['error'] = false;
		} else {
			$res['error'] = true;
		}

		return $res;
	}

	public function validarAutorizacion($schedule_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$dataBase_Class = new Database();

		$query_valida = "SELECT * FROM ludus_hand_up where schedule_id = $schedule_id and status_id = 1 and user_id = $idQuien;";
		$resultado = $dataBase_Class->SQL_SelectMultipleRows($query_valida);
		if (count($resultado) > 0) {
			$res['error'] = false;
			$res['autotirazado'] = 'si';
		} else {
			$res['error'] = true;
			$res['autotirazado'] = 'no';
		}
		return $res;
	}

	public function cargarPregunta($question_id)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$dataBase_Class = new Database();

		$query_pre = "SELECT * FROM ludus_courses_files where question_id = $question_id;";
		$pregunta = $dataBase_Class->SQL_SelectRows($query_pre);

		$query_res = "SELECT * from  ludus_respuestas_preguntas_cursos where question_id = $question_id;";
		$respuestas = $dataBase_Class->SQL_SelectMultipleRows($query_res);

		$res = '';
		foreach ($respuestas as $key => $value) {
			$res .= '<div class="radio">
						<label>
							<input type="radio" name="answer_id" value="' . $value['id'] . '" required><span class="circle"></span><span class="check"></span>
								' . $value['answer'] . '
							</label>
					</div>';
		}

		$formulario = '<div style="padding: 7%;">
							<div class="box-header with-border">
							<h3 class="box-title">' . $pregunta['name'] . '</h3>
							</div>
							<form id="frm-responder">
							' . $res . '
							 <input type="hidden" name="question_id" value="' . $pregunta['question_id'] . '">
							<div class="box-footer">
								<button style="background-color: #4caf50 !important;" id="responder" type="submit" class="btn bg-green">Responder</button>
							</div>
							</form>
					<div>';

		return $formulario;
	}

	public function inscribirUsuario($conference_id)
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		$date_creation = date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
		include_once('../config/database.php');
		include_once('../config/config.php');
		$DataBase_Class = new Database();
		$query_valida = "SELECT * FROM ludus_conference_assitants where conference_id = $conference_id and user_id = $user_id";
		$valida = $DataBase_Class->SQL_SelectMultipleRows($query_valida);
		$res = array();
		if (count($valida) > 0) {
			$res['error'] = true;
			$res['msj'] = 'Ya está inscrito';
			$res['type'] = 'error';
			return $res;
		}

		$query_sql = "INSERT INTO ludus_conference_assitants
							(conference_id,
							user_id,
							date_creation,
							headquarter_id)
							VALUES
							($conference_id,
							$user_id,
							'$date_creation',
							0);";

		$resultado = $DataBase_Class->SQL_Update($query_sql);
		unset($DataBase_Class);

		if ($resultado > 0) {
			$res['error'] = false;
			$res['msj'] = 'Inscrito correctamente';
		} else {
			$res['error'] = true;
			$res['msj'] = 'No se pudo inscribir';
		}

		return $res;
	}

	function getConectados($conference_id, $ajax = '')
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		include_once($ajax.'../config/database.php');
		include_once($ajax.'../config/config.php');
		$DataBase_Class = new Database();
		$query_sql = "SELECT u.user_id, u.first_name, u.last_name, u.image, d.dealer FROM ludus_conference_assitants co
		INNER JOIN ludus_users u
			on co.user_id = u.user_id
        INNER JOIN ludus_headquarters h
        	on h.headquarter_id = u.headquarter_id
        INNER JOIN ludus_dealers d
        	on d.dealer_id = h.dealer_id
				where conference_id = $conference_id";
		$inscritos = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $inscritos;
	}
}
