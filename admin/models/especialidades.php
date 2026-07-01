<?php
Class Especialidades {
	function consultaDatosespecialidades($sWhere,$sOrder,$sLimit){
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT c.specialty_id, c.specialty, c.status_id, c.date_creation, c.date_edition,
		u.first_name, u.last_name, s.first_name as nom_edita, s.last_name as ape_edita
			FROM ludus_specialties c, ludus_users u, ludus_users s, ludus_status e
			WHERE c.creator = u.user_id AND c.editor = s.user_id AND c.status_id = e.status_id";
			if($sWhere!=''){
				$query_sql .= " AND (c.specialty LIKE '%$sWhere%' OR e.status LIKE '%$sWhere%' OR c.date_creation LIKE '%$sWhere%' OR c.date_edition LIKE '%$sWhere%' OR u.first_name LIKE '%$sWhere%' OR u.last_name LIKE '%$sWhere%' OR s.first_name LIKE '%$sWhere%' OR s.last_name LIKE '%$sWhere%' )";
			}
			$query_sql .= $sOrder;
			$query_sql .= ' '.$sLimit;
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCantidadFull($sWhere,$sOrder,$sLimit){
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT c.specialty_id, c.specialty, c.status_id, c.date_creation, c.date_edition,
		u.first_name, u.last_name, s.first_name as nom_edita, s.last_name as ape_edita
			FROM ludus_specialties c, ludus_users u, ludus_users s, ludus_status e
			WHERE c.creator = u.user_id AND c.editor = s.user_id AND c.status_id = e.status_id";
			if($sWhere!=''){
				$query_sql .= " AND (c.specialty LIKE '%$sWhere%' OR e.status LIKE '%$sWhere%' OR c.date_creation LIKE '%$sWhere%' OR c.date_edition LIKE '%$sWhere%' OR u.first_name LIKE '%$sWhere%' OR u.last_name LIKE '%$sWhere%' OR s.first_name LIKE '%$sWhere%' OR s.last_name LIKE '%$sWhere%' )";
			}
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectCantidad($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCantidad(){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT c.specialty_id, c.specialty, c.status_id, c.date_creation, c.date_edition,
		u.first_name, u.last_name, s.first_name as nom_edita, s.last_name as ape_edita
			FROM ludus_specialties c, ludus_users u, ludus_users s
			WHERE c.creator = u.user_id AND c.editor = s.user_id
			ORDER BY specialty ";//LIMIT 0,20
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectCantidad($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}

	function Crearespecialidades($nombre){
		session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
	
		// Verificar si la especialidad ya existe sin importar mayúsculas o minúsculas
		$checkSQL = "SELECT COUNT(*) as count FROM `ludus_specialties` WHERE LOWER(specialty) = LOWER('$nombre')";
		$resultado_check = $DataBase_Log->SQL_SelectRows($checkSQL);  
		
		if ($resultado_check['count'] > 0) { 
			return "EXISTE"; 
		} else {
			$insertSQL_EE = "INSERT INTO `ludus_specialties` (specialty, status_id, creator, editor, date_creation, date_edition) 
							 VALUES ('$nombre', '1', '$idQuien', '$idQuien', '$NOW_data', '$NOW_data')";
			$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
			unset($DataBase_Log);
			return $resultado ? "CREADO" : "ERROR";
		}
	}
	
	function Actualizarespecialidades($id, $nombre, $status){
		session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
	
		// Verificar si el nombre ya existe en otra especialidad (excluyendo la actual)
		$checkSQL = "SELECT COUNT(*) as count FROM `ludus_specialties` WHERE LOWER(specialty) = LOWER('$nombre') AND specialty_id != '$id'";
		$resultado_check = $DataBase_Log->SQL_SelectRows($checkSQL);  
	
		if ($resultado_check['count'] > 0) { 
			return "EXISTE"; 
		} else {
			$updateSQL_ER = "UPDATE `ludus_specialties` 
							 SET specialty = '$nombre', status_id = '$status', editor = '$idQuien', date_edition = '$NOW_data' 
							 WHERE specialty_id = '$id'";
			$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
			unset($DataBase_Log);
			return $resultado ? "ACTUALIZADO" : "ERROR";
		}
	}
	
	function consultaRegistro($idRegistro){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT *
			FROM ludus_specialties c
			WHERE c.specialty_id = '$idRegistro' ";//LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
}
