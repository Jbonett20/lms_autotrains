<?php
if(isset($_POST['opcn']) && $_POST['opcn']=="cargar"){
	include('models/usuarios.php');
	include_once('models/Email.php');
	include('src/funciones_globales.php');
	$usuario_Class = new Usuarios();
	$contador = 0;
	//$titulos = array('NOMBRES','APELLIDOS','IDENTIFICACIÓN','EMAIL','TELÉFONO','NACIMIENTO (YYYY-MM-DD)','INGRESO A LA EMPRESA (YYYY-MM-DD)','CARGO CONCESIONARIO','CONTRATACIÓN','GENERO','TIPO USUARIO','TRAYECTORIA', 'NIVEL ACADEMICO');
	$errores = [];
	$archivo_csv = Funciones::guardarCSV('archivo_csv','csv_','../assets/filescsv/');
	if(strpos($archivo_csv, "default") !== false){
		echo("No se pudo cargar el archivo ".$archivo_csv);
	}else{ //fin if -- validacion de que se halla cargado bien el archivo
		$archivo = fopen('../assets/filescsv/'.$archivo_csv, "r");
		while (($data = fgetcsv($archivo, 1000, ";")) == true) {
			// Convertir cada campo del CSV de ISO-8859-1 a UTF-8
			$data = array_map(function($item) {
				return mb_convert_encoding($item, 'UTF-8', 'ISO-8859-1');
			}, $data);
			
			$contador++;
			$yaRegistrado = [];
			if($contador == 1) continue;
			if($contador > 1){ // omitira los titulos
				@session_start();
				/*
				recorre y valida que todos los campos tengan datos
				*/
				$vacíos = array_filter($data, function ($value) {
					return empty($value);
				});
				if (!empty($vacíos)) {
					$errores[] = Array("error"=>"No pueden haber campos en blanco","linea"=>"Linea ".$contador." Columna: ". implode(', ', array_keys($vacíos)) + 1);
					continue;
				}
				$documento = is_numeric( $data[0] ) ? $data[0] : '' ;
				$n_correo = trim( $data[6] );
				$n_correo = str_replace(' ', '', $n_correo);
				/*
				consulta si el usuario ingresado ya existe
				*/
				if( $documento != "" && $documento > 100000 ){
					$yaRegistrado = $usuario_Class->consultaUsuario($documento);
					//print_r($yaRegistrado);
				}else{
					/*
					Valida que el numero de documento sea valido
					*/
					$errores[] = Array("error"=>"No es un numero de documento valido","linea"=>$contador);
					continue;
				}
				/*
				Si el correo no esta en blanco, valida que no este registrado con otro usuario
				*/
				if( $n_correo != "" ){

					$conf_correo = $usuario_Class->getCorreo( $n_correo );
					if( isset( $conf_correo['error'] ) && $conf_correo['error'] == true ){
						$errores[] = Array( "error"=> $conf_correo['mensaje']." <strong>$n_correo</strong>" ,"linea"=>$contador);
						continue;
					}else if( isset( $conf_correo['email'] ) && isset( $conf_correo['identification'] ) && $conf_correo['identification'] != $data[0] ){
						$errores[] = Array( "error"=> "El correo ya esta registrado con otro usuario" ,"linea"=>$contador);
						continue;
					}
				}else{
					$n_correo="No tiene";
				}
				$concesionario = $usuario_Class->consultarSede($data[4]);
				if( is_null($concesionario) ){ $errores[] = Array( "error"=> "La sede no existe" ,"linea"=>$contador); continue;  }
				// $data[9] = ucfirst(strtolower($data[9]));
				$data[9] = ucwords(strtolower($data[9]));
				$data[9] = ($data[9] == 'Primaria/secundaria') ? 'Primaria/Secundaria' : $data[9];
				if(!in_array($data[9], ['Primaria/Secundaria', 'Tecnico', 'Tecnologo', 'Profesional','Posgrado'])) {
					$errores[] = Array( "error"=> "Nivel educativo no existe" ,"linea"=>"Linea: ".$contador.", Opciones validada (Primaria/Secundaria, Tecnico, Tecnologo, Profesional,Posgrado"); 
					continue;
				}
				if($concesionario['dealer_id'] == $_SESSION['dealer_id'] || $_SESSION['max_rol'] >= 5 ){
					// $date_ary = explode('-',$data[11]);
					// if( count( $date_ary ) > 2 && checkdate($date_ary[1], $date_ary[2], $date_ary[0]) ){
					// 	$datenew = date_create($data[11]);
					// 	$fechaNacimiento = date_format($datenew,"Y-m-d");
					// }else{
					// 	$errores[] = Array("error"=>"la fecha debe ser <strong>aaaa-mm-dd</strong> $data[11]","linea"=>$contador);
					// 	continue;
					// }
					// $daten_ary2 = explode('-',$data[12]);
					// if( count( $daten_ary2 ) > 2 && checkdate($daten_ary2[1], $daten_ary2[2], $daten_ary2[0]) ){
					// 	$datenew2 = date_create($data[12]);
					// 	$fechaGM = date_format($datenew2 , "Y-m-d");
					// }else{
					// 	$errores[] = Array("error"=>"la fecha debe ser <strong>aaaa-mm-dd</strong> $data[12]","linea"=>$contador);
					// 	continue;
					// }
					$fecha = date("Y-m-d")." ".(date("H")).":".date("i:s");
					$fechaGM = date("Y-m-d")." ".(date("H")).":".date("i:s");
					$data[8] = ucfirst(strtolower($data[8]));
					switch($data[8]){
						case "Masculino": $genero = 1; break;
						case "Femenino": $genero = 2; break;
						default: $genero = 0; break;
					}
					if( count($errores) == 0 && isset($yaRegistrado['user_id']) ){ //actualiza los datos si el usuario ya existe
						$nombre = trim( $data[2] );
						$apellido = trim( $data[1] );

						Usuarios::updateHeadquarterHistory( $concesionario['headquarter_id'], $documento );

						$query = "UPDATE ludus_users SET last_name ='$apellido', first_name = '$nombre', email = '$n_correo', phone = '{$data[7]}', headquarter_id = {$concesionario['headquarter_id']}, status_id = 1, ";
						$query .= "gender = $genero, education = '{$data[9]}' WHERE identification = '$documento'; ";
						$utf_query = mb_convert_encoding($query, 'UTF-8');
						$id = $usuario_Class->actualizarRegistro($utf_query);
						$consulta = $usuario_Class->consultaTipoUsuario($data[5]);
						if( is_null($consulta) ){ $errores[] = Array( "error"=> "La trayectoria no existe" ,"linea"=>$contador); continue;  }
						$cargo = $consulta['charge_id'];
						$user_id = $yaRegistrado['user_id'];
						$delete_query = "DELETE FROM ludus_charges_users WHERE user_id = $user_id";
						$resultado = $usuario_Class->actualizarRegistro($delete_query);
						$NOW_data 	= date("Y-m-d")." ".date("H").":".date("i:s");
						$query_charges = "INSERT INTO ludus_charges_users (charge_id,user_id,date_creation,status_id) VALUES ($cargo,$user_id,'$NOW_data',1)";
						$resultado = $usuario_Class->cargarRegistro($query_charges);

					}elseif( count($errores) == 0 && !isset($yaRegistrado['user_id']) ){ //inserta un nuevo usuario
						$password = password_hash($data[0], PASSWORD_DEFAULT);
						$nombre = trim( $data[2] );
						$apellido = trim( $data[1] );
						$correo = trim( $data[6] );
						// Validar que la trayectoria exista ANTES de crear el usuario
						$consulta = $usuario_Class->consultaTipoUsuario($data[5]);
						if( empty($consulta) ){ 
							$errores[] = Array( "error"=> "La trayectoria no existe" ,"linea" => $contador); 
							continue;  
						}
						$cargo = $consulta['charge_id'];

						$pais = $usuario_Class::obtenerPaisPorSede($concesionario['headquarter_id']);

						// $pais =empty(trim($data[10])) ? '1': trim($data[10]);
						$query = "INSERT INTO ludus_users (last_name, first_name, image, identification, password, email, phone, date_birthday, headquarter_id, status_id, date_startgm, local_charge, gender, education,pais)";
					  $query .= " VALUES ('$apellido','$nombre', 'default.png', '{$data[0]}','$password','$correo','{$data[7]}',NULL,{$concesionario['headquarter_id']},1,'$fechaGM','{$data[5]}',$genero,'{$data[9]}','{$pais}')";
						/* array_push($envioCorreo,$correo); */
						$utf_query = mb_convert_encoding($query, 'UTF-8');
						$id = $usuario_Class->cargarRegistro($utf_query);
						Usuarios::insertHeadquarterHistory( $concesionario['headquarter_id'], $id );

						$query_charges = "INSERT INTO ludus_charges_users (charge_id,user_id,date_creation,status_id) VALUES ($cargo,$id,'$fecha',1)";
						$resultado = $usuario_Class->cargarRegistro($query_charges);
						$query_rol = "INSERT INTO ludus_roles_users (rol_id,user_id,date_creation,status_id) VALUES (6,$id,'$fecha',1)";
						$resultadoRol = $usuario_Class->cargarRegistro($query_rol);
						/* inicio envio correo */
						$asunto = "CREACION DE USUARIO";
						$identificacion = $documento;
						$nombreCompleto = $nombre .' ' .$apellido;
						$correo = $n_correo;
						$variable_email = [];
						$variable_email[] = ['nombre' => '%nombre%', 'valor' =>  $nombreCompleto];
						$variable_email[] = ['nombre' => '%usuario%', 'valor' => $identificacion];
						$variable_email[] = ['nombre' => '%clave%', 'valor' =>   $identificacion];
						Email::enviar($correo, $asunto, $variable_email, "./templates_email/Email_registro.php"); 
						/*  fin envio de correo*/							/* envio correo verificacion de cuenta */
							if ($id) {
								$usuario_Class->sendValidationEmail($id);
							}
							/* fin envio correo verificacion */					}

				}else{ //si el documento del registro se hara para un documento de otra sede no se puede actualizar
					$errores[] = Array("error"=>"Documento del usuario registrado en otra sede","linea"=>$contador);
					continue;
				}
				//unset($yaRegistrado);
			} //fin if(contador > 1)
		} //fin while
		fclose($archivo);
		$resultado = "cantidad de registros: ".($contador-1)."<br>";
		$resultado .= "cantidad de registros <span class='text-primary'>correctos</span>: ".($contador-1-count($errores))."<br>";
		$resultado .= "cantidad de registros <span class='text-danger'>incorrectos</span>: ".count($errores)."<br><br>";
		if(count($errores)>0){
			$resultado .= "<table class='table table-striped'>";
			$resultado .= "<tr><th>error</th><th>linea:campo</th></tr>";
			foreach ($errores as $keyE => $keyEDato) {
				$resultado .= "<tr><td>".$keyEDato['error']."</td><td>".$keyEDato['linea']."</td></tr>";
			}
			$resultado .= "</table>";
		}
		echo($resultado);
	}
	unset($usuario_Class);
}
if(isset($_GET['opcion']) && $_GET['opcion']=="plantilla"){
	//header("Content-disposition: attachment; filename=plantilla.xlsx");
	header("Content-disposition: attachment; filename=plantilla.csv");
	header("Content-type: application/vnd.ms-excel");
	readfile("../assets/filescsv/plantilla.csv");
	//readfile("../assets/filescsv/plantilla.xlsx");
}
?>